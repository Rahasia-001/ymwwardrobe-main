<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\MidtransService;
use App\Services\PaymentProofService;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /** @var array<int, string> */
    private const MALANG_RAYA_CITY_IDS = ['256', '255', '254'];

    public function __construct(
        protected MidtransService $midtransService,
        protected RajaOngkirService $rajaOngkirService,
        protected PaymentProofService $paymentProofService
    ) {}

    /**
     * Menampilkan Halaman Formulir Checkout.
     */
    public function index()
    {
        $user = auth()->user();
        $provinces = $this->rajaOngkirService->getProvinces();
        $isLiveRajaOngkir = $this->rajaOngkirService->isConfigured();

        return view('checkout.index', compact('user', 'provinces', 'isLiveRajaOngkir'));
    }

    /**
     * Memproses pesanan dari formulir checkout.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'phone' => 'required|string|max:50',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'province' => 'nullable|string|max:100',
            'city_id' => 'nullable|string|max:20',
            'postal_code' => 'nullable|string|max:20',
            'courier' => 'required|string|max:100',
            'courier_service' => 'nullable|string|max:100',
            'shipping_cost' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:50',
            'cart_data' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $cartItems = json_decode($validated['cart_data'], true);

        if (empty($cartItems) || ! is_array($cartItems)) {
            return back()->with('error', 'Keranjang belanja kosong! Silakan masukkan produk terlebih dahulu sebelum checkout.');
        }

        // Validasi wilayah COD (hanya Malang Raya: Kota Malang 256, Kab. Malang 255, Kota Batu 254)
        $cityId = trim((string) ($validated['city_id'] ?? ''));
        if ($validated['payment_method'] === 'cod' && ! in_array($cityId, self::MALANG_RAYA_CITY_IDS, true)) {
            $codError = 'Metode pembayaran COD hanya tersedia untuk wilayah Malang Raya.';

            return back()->withInput()->withErrors(['payment_method' => $codError])->with('error', $codError);
        }

        // Agregasi kuantitas per product_id agar item duplikat (beda ukuran/warna) tetap dihitung total stoknya
        $normalizedCartItems = [];
        $requestedQtyByProduct = [];

        foreach ($cartItems as $item) {
            if (! is_array($item)) {
                continue;
            }

            $productId = isset($item['id']) ? (int) $item['id'] : 0;
            $variantId = isset($item['variant_id']) && is_numeric($item['variant_id']) ? (int) $item['variant_id'] : null;
            $size = isset($item['size']) ? trim((string) $item['size']) : null;
            $color = isset($item['color']) ? trim((string) $item['color']) : null;
            $qty = max(1, (int) ($item['qty'] ?? 1));

            if ($productId <= 0) {
                continue;
            }

            $normalizedCartItems[] = [
                'product_id' => $productId,
                'variant_id' => $variantId,
                'size' => $size !== '' ? $size : null,
                'color' => $color !== '' ? $color : null,
                'quantity' => $qty,
            ];
            $requestedQtyByProduct[$productId] = ($requestedQtyByProduct[$productId] ?? 0) + $qty;
        }

        if (empty($requestedQtyByProduct)) {
            return back()->with('error', 'Produk pada keranjang tidak valid atau sudah tidak tersedia.');
        }

        // Hitung ulang tarif ongkos kirim di server menggunakan RajaOngkirService
        $totalQty = array_sum($requestedQtyByProduct);
        $weight = max(1000, $totalQty * 250);
        $destinationCity = $cityId !== '' ? $cityId : (string) $validated['city'];

        $matchedShipping = $this->resolveVerifiedShipping(
            $destinationCity,
            $weight,
            (string) $validated['courier'],
            $validated['courier_service'] ?? null
        );

        if ($matchedShipping === null) {
            $shippingError = 'Layanan pengiriman tidak valid untuk kota tujuan yang dipilih.';

            return back()->withInput()->withErrors(['courier' => $shippingError])->with('error', $shippingError);
        }

        $shippingCost = (float) $matchedShipping['cost'];

        $addressParts = [$validated['shipping_address']];
        if (! empty($validated['city'])) {
            $addressParts[] = $validated['city'];
        }
        if (! empty($validated['province']) && ! str_contains(strtolower($validated['city'] ?? ''), strtolower($validated['province']))) {
            $addressParts[] = $validated['province'];
        }
        $fullAddress = implode(', ', $addressParts);
        if (! empty($validated['postal_code'])) {
            $fullAddress .= ' ('.$validated['postal_code'].')';
        }

        $courierName = strtoupper((string) ($matchedShipping['courier'] ?? $validated['courier']));
        $resolvedService = $matchedShipping['service'] ?? $validated['courier_service'] ?? null;
        if (! empty($resolvedService)) {
            $courierName .= ' - '.strtoupper((string) $resolvedService);
        }
        $fullAddress .= ' [Kurir: '.$courierName.']';

        // Buat kode pesanan resmi YMW
        $orderNumber = 'YMW-'.date('Ymd').'-'.strtoupper(Str::random(5));

        // Kunci baris produk, validasi stok agregat, buat pesanan & potong stok dalam satu transaksi database aman
        try {
            $order = DB::transaction(function () use (
                $user,
                $orderNumber,
                $validated,
                $shippingCost,
                $fullAddress,
                $normalizedCartItems,
                $requestedQtyByProduct
            ) {
                $productIds = array_keys($requestedQtyByProduct);
                sort($productIds);

                $products = Product::whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $variantsByProduct = ProductVariant::whereIn('product_id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->groupBy('product_id');

                foreach ($requestedQtyByProduct as $productId => $totalRequestedQty) {
                    $product = $products->get($productId);
                    if (! $product) {
                        throw new \RuntimeException('Produk pada keranjang tidak valid atau sudah tidak tersedia.');
                    }

                    if ($product->stock < $totalRequestedQty) {
                        throw new \RuntimeException("Maaf, stok produk '{$product->name}' tidak mencukupi (tersedia: {$product->stock}, diminta: {$totalRequestedQty}).");
                    }
                }

                $subtotal = 0;
                $processedItems = [];
                $requestedQtyByVariant = [];
                $lockedVariants = collect();

                foreach ($normalizedCartItems as $item) {
                    $product = $products->get($item['product_id']);
                    $productVariants = $variantsByProduct->get($product->id, collect());
                    $matchedVariant = null;
                    $resolvedSize = $item['size'];
                    $resolvedColor = $item['color'];

                    if ($productVariants->isNotEmpty()) {
                        if ($item['variant_id'] !== null) {
                            $matchedVariant = $productVariants->firstWhere('id', $item['variant_id']);
                            if (! $matchedVariant) {
                                throw new \RuntimeException("Varian untuk produk '{$product->name}' tidak ditemukan atau sudah tidak tersedia.");
                            }
                            $resolvedSize = $matchedVariant->size;
                            $resolvedColor = $matchedVariant->color;
                        } elseif ($resolvedColor !== null && $resolvedSize !== null) {
                            $matchedVariant = $productVariants->first(
                                fn (ProductVariant $variant) => strcasecmp($variant->color, $resolvedColor) === 0
                                    && strcasecmp($variant->size, $resolvedSize) === 0
                            );
                        } elseif ($resolvedSize !== null) {
                            $matchedVariant = $productVariants->first(
                                fn (ProductVariant $variant) => strcasecmp($variant->size, $resolvedSize) === 0
                            );
                        }
                    }

                    if ($matchedVariant) {
                        $lockedVariants->put($matchedVariant->id, $matchedVariant);
                        $requestedQtyByVariant[$matchedVariant->id] = ($requestedQtyByVariant[$matchedVariant->id] ?? 0) + $item['quantity'];
                    }

                    $price = (float) $product->price;
                    $itemSubtotal = $price * $item['quantity'];
                    $subtotal += $itemSubtotal;

                    $processedItems[] = [
                        'product_id' => $product->id,
                        'product_variant_id' => $matchedVariant?->id,
                        'size' => $resolvedSize,
                        'color' => $resolvedColor,
                        'quantity' => $item['quantity'],
                        'price' => $price,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                foreach ($requestedQtyByVariant as $variantId => $totalVariantQty) {
                    /** @var ProductVariant $variant */
                    $variant = $lockedVariants->get($variantId);
                    $product = $products->get($variant->product_id);
                    if ($variant->stock < $totalVariantQty) {
                        throw new \RuntimeException("Maaf, stok varian {$variant->color} ({$variant->size}) untuk '{$product->name}' tidak mencukupi (tersedia: {$variant->stock}, diminta: {$totalVariantQty}).");
                    }
                }

                $grandTotal = $subtotal + $shippingCost;

                $newOrder = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => $user->id,
                    'shipping_address' => $fullAddress,
                    'total_amount' => $grandTotal,
                    'status' => 'pending',
                    'payment_method' => $validated['payment_method'],
                    'payment_status' => 'unpaid',
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($processedItems as $itemData) {
                    $newOrder->items()->create($itemData);
                }

                foreach ($requestedQtyByVariant as $variantId => $totalVariantQty) {
                    $lockedVariants->get($variantId)->decrement('stock', $totalVariantQty);
                }

                foreach ($requestedQtyByProduct as $productId => $totalRequestedQty) {
                    $products->get($productId)->decrement('stock', $totalRequestedQty);
                }

                return $newOrder;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Buat Snap Token jika metode pembayaran adalah Midtrans
        if ($validated['payment_method'] === 'midtrans') {
            try {
                $this->midtransService->createSnapToken($order);
            } catch (\Throwable $e) {
                Log::warning('Midtrans createSnapToken in CheckoutController failed: '.$e->getMessage());
            }
        }

        // Sinkronisasi data identitas pemesanan ke profil pengguna jika belum terisi
        $profileUpdates = [];
        if (empty($user->phone)) {
            $profileUpdates['phone'] = $validated['phone'];
        }
        if (empty($user->address)) {
            $profileUpdates['address'] = $validated['shipping_address'];
        }
        if (empty($user->city)) {
            $profileUpdates['city'] = $validated['city'];
        }
        if (empty($user->postal_code) && ! empty($validated['postal_code'])) {
            $profileUpdates['postal_code'] = $validated['postal_code'];
        }
        if (! empty($profileUpdates)) {
            $user->update($profileUpdates);
        }

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');
    }

    /**
     * Halaman Konfirmasi Pesanan & Invoice Sukses.
     */
    public function success(string $order_number)
    {
        $order = Order::where('order_number', $order_number)
            ->with(['items.product.category', 'user'])
            ->firstOrFail();

        // Jika metode pembayaran Midtrans tapi belum ada token, coba buat ulang
        if ($order->payment_method === 'midtrans' && empty($order->snap_token) && $order->status === 'pending') {
            try {
                $this->midtransService->createSnapToken($order);
                $order->refresh();
            } catch (\Throwable $e) {
                Log::warning('Midtrans createSnapToken on success page failed: '.$e->getMessage());
            }
        }

        // Otomatis sinkronisasi status dari Midtrans jika pesanan masih pending
        if ($order->payment_method === 'midtrans' && $order->status === 'pending') {
            try {
                $statusData = $this->midtransService->checkStatus($order->order_number);
                if ($statusData) {
                    $this->midtransService->handleNotification($statusData, verifySignature: false);
                    $order->refresh();
                }
            } catch (\Throwable $e) {
                Log::warning('Midtrans checkStatus auto-sync on success page failed: '.$e->getMessage());
            }
        }

        return view('checkout.success', compact('order'));
    }

    /**
     * Unggah bukti pembayaran pelanggan untuk transfer manual / QRIS statis.
     */
    public function uploadPaymentProof(Request $request, string $order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        if ((int) $order->user_id !== (int) $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki izin untuk mengunggah bukti pembayaran pesanan ini.');
        }

        if (! $order->canUploadPaymentProof()) {
            return back()->with('error', 'Pesanan ini tidak dapat menerima unggahan bukti pembayaran.');
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'payment_proof.required' => 'Silakan pilih foto bukti transfer terlebih dahulu.',
            'payment_proof.image' => 'File bukti pembayaran harus berupa gambar yang valid.',
            'payment_proof.mimes' => 'Format bukti pembayaran yang didukung: JPG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran file bukti pembayaran maksimal 2MB.',
        ]);

        $this->paymentProofService->storeForOrder($order, $request->file('payment_proof'));

        return redirect()
            ->route('checkout.success', $order->order_number)
            ->with('success', 'Bukti pembayaran berhasil diunggah! Admin kami akan segera memverifikasi transfer Anda.');
    }

    /**
     * Pratinjau bukti pembayaran milik pelanggan yang sudah diunggah.
     */
    public function previewPaymentProof(Request $request, string $order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        if ((int) $order->user_id !== (int) $request->user()->id && ! $request->user()->isAdmin()) {
            abort(403);
        }

        return $this->paymentProofService->inlineResponse($order);
    }

    /**
     * Menghitung ulang dan mencocokkan layanan pengiriman yang dipilih terhadap tarif resmi server.
     *
     * @return array<string, mixed>|null
     */
    protected function resolveVerifiedShipping(
        string $destinationCity,
        int $weight,
        string $courierInput,
        ?string $courierService = null
    ): ?array {
        $courierLower = strtolower(trim($courierInput));
        if ($courierLower === '') {
            return null;
        }

        $couriersParam = $courierLower === 'instan_malang'
            ? null
            : [explode('_', $courierLower)[0]];

        $calculation = $this->rajaOngkirService->calculateCost($destinationCity, $weight, $couriersParam);
        $services = $calculation['services'] ?? [];

        foreach ($services as $service) {
            if (strtolower((string) ($service['code'] ?? '')) === $courierLower) {
                return $service;
            }
        }

        $serviceLower = strtolower(trim((string) $courierService));
        if ($serviceLower !== '') {
            foreach ($services as $service) {
                if (
                    strtolower((string) ($service['courier'] ?? '')) === $courierLower
                    && strtolower((string) ($service['service'] ?? '')) === $serviceLower
                ) {
                    return $service;
                }
            }
        }

        foreach ($services as $service) {
            if (strtolower((string) ($service['courier'] ?? '')) === $courierLower) {
                return $service;
            }
        }

        return null;
    }
}

<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected OrderStockService $orderStockService;

    protected string $serverKey;

    protected string $clientKey;

    protected bool $isProduction;

    protected string $snapApiUrl;

    protected string $apiUrl;

    protected mixed $curlVerify;

    public function __construct(?OrderStockService $orderStockService = null)
    {
        $this->orderStockService = $orderStockService ?? app(OrderStockService::class);
        $this->serverKey = (string) config('services.midtrans.server_key', '');
        $this->clientKey = (string) config('services.midtrans.client_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
        $this->snapApiUrl = (string) config(
            'services.midtrans.snap_api_url',
            $this->isProduction
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions'
        );
        $this->apiUrl = (string) config(
            'services.midtrans.api_url',
            $this->isProduction
                ? 'https://api.midtrans.com'
                : 'https://api.sandbox.midtrans.com'
        );
        $this->curlVerify = config('services.midtrans.curl_verify', true);
    }

    /**
     * Cek apakah konfigurasi Midtrans siap digunakan.
     */
    public function isConfigured(): bool
    {
        return ! empty($this->serverKey) && ! empty($this->clientKey);
    }

    /**
     * Mendapatkan Client Key Midtrans untuk JavaScript frontend.
     */
    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    /**
     * Buat Snap Token untuk transaksi pesanan.
     */
    public function createSnapToken(Order $order): ?string
    {
        if (! $this->isConfigured()) {
            Log::warning('MidtransService: Server Key atau Client Key belum diisi di konfigurasi .env');

            return null;
        }

        // Jika order sudah memiliki snap_token valid, gunakan yang sudah ada
        if (! empty($order->snap_token)) {
            return $order->snap_token;
        }

        $items = [];
        $itemsTotal = 0;

        foreach ($order->items as $item) {
            $price = (int) round((float) $item->price);
            $qty = (int) $item->quantity;
            $itemsTotal += ($price * $qty);

            $productName = $item->product?->name ?? 'Produk YMW';
            // Midtrans membatasi panjang nama item maksimal 50 karakter
            if (mb_strlen($productName) > 50) {
                $productName = mb_substr($productName, 0, 47).'...';
            }

            $items[] = [
                'id' => (string) ($item->product_id ?? $item->id),
                'price' => $price,
                'quantity' => $qty,
                'name' => $productName,
            ];
        }

        $grandTotal = (int) round((float) $order->total_amount);

        // Selisih antara grand total dan item total (misal ongkos kirim)
        $diff = $grandTotal - $itemsTotal;
        if ($diff > 0) {
            $items[] = [
                'id' => 'SHIPPING_FEE',
                'price' => $diff,
                'quantity' => 1,
                'name' => 'Biaya Pengiriman (Ongkir)',
            ];
        } elseif ($diff < 0) {
            $items[] = [
                'id' => 'DISCOUNT',
                'price' => $diff,
                'quantity' => 1,
                'name' => 'Potongan Harga / Diskon',
            ];
        }

        $order->loadMissing('user');

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $grandTotal,
            ],
            'customer_details' => [
                'first_name' => $order->user?->name ?? 'Pelanggan',
                'email' => $order->user?->email ?? '',
                'phone' => $order->user?->phone ?? '',
                'shipping_address' => [
                    'first_name' => $order->user?->name ?? 'Pelanggan',
                    'phone' => $order->user?->phone ?? '',
                    'address' => $order->shipping_address,
                ],
            ],
            'item_details' => $items,
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withOptions(['verify' => $this->curlVerify])
                ->acceptJson()
                ->asJson()
                ->post($this->snapApiUrl, $payload);

            if ($response->successful()) {
                $token = $response->json('token');
                if ($token) {
                    $order->update(['snap_token' => $token]);

                    return $token;
                }
            }

            Log::error('MidtransService createSnapToken Error: HTTP '.$response->status().' - '.$response->body());

            return null;
        } catch (\Throwable $e) {
            Log::error('MidtransService createSnapToken Exception: '.$e->getMessage(), [
                'order_number' => $order->order_number,
            ]);

            return null;
        }
    }

    /**
     * Validasi Signature Key dari webhook notifikasi Midtrans.
     * Rumus: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function isValidSignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $input = $orderId.$statusCode.$grossAmount.$this->serverKey;
        $expectedSignature = hash('sha512', $input);

        return hash_equals($expectedSignature, $signatureKey);
    }

    /**
     * Memeriksa status transaksi terkini langsung dari Midtrans Core API.
     *
     * @return array<string, mixed>|null
     */
    public function checkStatus(string $orderId): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->withOptions(['verify' => $this->curlVerify])
                ->acceptJson()
                ->get("{$this->apiUrl}/v2/{$orderId}/status");

            if ($response->successful()) {
                return (array) $response->json();
            }

            Log::warning("MidtransService checkStatus failed for {$orderId}: ".$response->body());

            return null;
        } catch (\Throwable $e) {
            Log::error("MidtransService checkStatus Exception for {$orderId}: ".$e->getMessage());

            return null;
        }
    }

    /**
     * Memproses notifikasi webhook atau respons status dari Midtrans.
     *
     * @param  array<string, mixed>  $payload
     * @param  bool  $verifySignature  Set false jika payload berasal dari panggilan API langsung (bukan webhook publik)
     */
    public function handleNotification(array $payload, bool $verifySignature = true): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if (empty($orderId)) {
            Log::warning('MidtransService handleNotification: order_id kosong.', $payload);

            return false;
        }

        // Verifikasi keaslian signature jika diminta (misal dari webhook publik)
        if ($verifySignature) {
            if (empty($statusCode) || empty($grossAmount) || empty($signatureKey)) {
                Log::warning('MidtransService handleNotification: Payload tidak lengkap untuk verifikasi signature.', $payload);

                return false;
            }

            if (! $this->isValidSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
                Log::warning("MidtransService handleNotification: Invalid signature untuk pesanan {$orderId}");

                return false;
            }
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? '');
        $transactionId = (string) ($payload['transaction_id'] ?? '');

        return DB::transaction(function () use (
            $orderId,
            $transactionStatus,
            $fraudStatus,
            $paymentType,
            $transactionId
        ): bool {
            $order = Order::with('items')
                ->where('order_number', $orderId)
                ->lockForUpdate()
                ->first();

            if (! $order) {
                Log::warning("MidtransService handleNotification: Pesanan {$orderId} tidak ditemukan di database.");

                return false;
            }

            $previousStatus = $order->status;
            $orderStatus = $order->status;
            $paymentStatus = $order->payment_status;

            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'challenge') {
                    $orderStatus = 'pending';
                    $paymentStatus = 'unpaid';
                } elseif ($fraudStatus === 'accept') {
                    $orderStatus = 'processing';
                    $paymentStatus = 'paid';
                }
            } elseif ($transactionStatus === 'settlement') {
                $orderStatus = 'processing';
                $paymentStatus = 'paid';
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'], true)) {
                $orderStatus = 'cancelled';
                $paymentStatus = 'unpaid';
            } elseif ($transactionStatus === 'pending') {
                $orderStatus = 'pending';
                $paymentStatus = 'unpaid';
            }

            $isCancelling = $orderStatus === 'cancelled' && $previousStatus !== 'cancelled';
            $isReactivating = $previousStatus === 'cancelled' && $orderStatus !== 'cancelled';

            if ($isCancelling) {
                $this->orderStockService->restoreOrderStock($order);
                Log::info("MidtransService: Stok produk untuk pesanan {$orderId} telah dikembalikan karena status {$transactionStatus}.");
            } elseif ($isReactivating) {
                try {
                    $this->orderStockService->deductOrderStock($order);
                    Log::info("MidtransService: Stok produk untuk pesanan {$orderId} telah dipotong ulang karena status {$transactionStatus}.");
                } catch (\RuntimeException $e) {
                    Log::warning("MidtransService: Pesanan {$orderId} menerima {$transactionStatus} setelah dibatalkan, tetapi ".$e->getMessage());

                    return false;
                }
            }

            $order->update([
                'status' => $orderStatus,
                'payment_status' => $paymentStatus,
                'midtrans_transaction_id' => $transactionId ?: $order->midtrans_transaction_id,
                'midtrans_payment_type' => $paymentType ?: $order->midtrans_payment_type,
            ]);

            Log::info("MidtransService: Pesanan {$orderId} diperbarui ke status: {$orderStatus}, payment_status: {$paymentStatus}");

            return true;
        });
    }
}

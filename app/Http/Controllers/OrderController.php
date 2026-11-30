<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStockService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /** @var array<int, string> */
    private const ALLOWED_STATUSES = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];

    public function __construct(
        protected OrderStockService $orderStockService
    ) {}

    /**
     * Tampilkan halaman Pesanan Saya dengan filter status, pencarian, dan ringkasan item.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $rawCounts = $user->orders()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'all' => (int) $rawCounts->sum(),
            'pending' => (int) ($rawCounts['pending'] ?? 0),
            'processing' => (int) ($rawCounts['processing'] ?? 0),
            'shipped' => (int) ($rawCounts['shipped'] ?? 0),
            'completed' => (int) ($rawCounts['completed'] ?? 0),
            'cancelled' => (int) ($rawCounts['cancelled'] ?? 0),
        ];

        $currentStatus = (string) $request->query('status', 'all');
        if (! in_array($currentStatus, array_merge(['all'], self::ALLOWED_STATUSES), true)) {
            $currentStatus = 'all';
        }

        $query = $user->orders()
            ->with(['items.product.category', 'reviews'])
            ->latest();

        if ($currentStatus !== 'all') {
            $query->where('status', $currentStatus);
        }

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('items.product', function ($productQuery) use ($search): void {
                        $productQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->paginate(8)->withQueryString();

        return view('orders.index', compact('orders', 'statusCounts', 'currentStatus', 'search'));
    }

    /**
     * Batalkan pesanan pending oleh pelanggan sebelum bukti pembayaran diunggah.
     */
    public function cancel(Request $request, string $order_number): RedirectResponse
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk membatalkan pesanan ini.');
        }

        try {
            DB::transaction(function () use ($order): void {
                $lockedOrder = Order::with('items')
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $lockedOrder->canBeCancelledByCustomer()) {
                    throw new \RuntimeException('Pesanan ini tidak dapat dibatalkan karena sudah diproses atau bukti pembayaran telah diunggah.');
                }

                $this->orderStockService->restoreOrderStock($lockedOrder);

                $cancelNote = '[Pelanggan] Pesanan dibatalkan oleh pelanggan.';
                $notes = $lockedOrder->notes
                    ? trim((string) $lockedOrder->notes)."\n".$cancelNote
                    : $cancelNote;

                $lockedOrder->update([
                    'status' => 'cancelled',
                    'payment_status' => Order::derivePaymentStatus('cancelled'),
                    'notes' => $notes,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pesanan {$order->order_number} berhasil dibatalkan dan stok telah dikembalikan.");
    }

    /**
     * Konfirmasi pesanan telah diterima oleh pelanggan agar berstatus selesai.
     */
    public function complete(Request $request, string $order_number): RedirectResponse
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk memperbarui pesanan ini.');
        }

        try {
            DB::transaction(function () use ($order): void {
                $lockedOrder = Order::whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $lockedOrder->canBeCompletedByCustomer()) {
                    throw new \RuntimeException('Hanya pesanan dalam pengiriman yang dapat dikonfirmasi selesai.');
                }

                $lockedOrder->update([
                    'status' => 'completed',
                    'payment_status' => Order::derivePaymentStatus('completed'),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Terima kasih! Pesanan {$order->order_number} telah selesai. Anda kini dapat memberikan ulasan produk.");
    }
}

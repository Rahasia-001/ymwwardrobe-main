<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStockService;
use App\Services\PaymentProofService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(
        protected OrderStockService $orderStockService,
        protected PaymentProofService $paymentProofService
    ) {}

    /**
     * Tampilkan Daftar Pesanan Pelanggan.
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($queryBuilder) use ($q) {
                $queryBuilder->where('order_number', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($userQuery) use ($q) {
                        $userQuery->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('phone', 'like', "%{$q}%");
                    });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    /**
     * Tampilkan Detail Pesanan & Faktur.
     */
    public function show(Order $order)
    {
        $order->load(['items.product.category', 'user']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Perbarui Status Pemrosesan & Pembayaran Pesanan.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        $validated['payment_status'] = Order::derivePaymentStatus($validated['status']);

        try {
            DB::transaction(function () use ($order, $validated) {
                $lockedOrder = Order::with('items')
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $previousStatus = $lockedOrder->status;
                $newStatus = $validated['status'];

                $isCancelling = $newStatus === 'cancelled' && $previousStatus !== 'cancelled';
                $isReactivating = $previousStatus === 'cancelled' && $newStatus !== 'cancelled';

                if ($isCancelling) {
                    $this->orderStockService->restoreOrderStock($lockedOrder);
                } elseif ($isReactivating) {
                    $this->orderStockService->deductOrderStock($lockedOrder);
                }

                $lockedOrder->update($validated);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Status pesanan {$order->order_number} berhasil diperbarui!");
    }

    /**
     * Pratinjau inline bukti pembayaran untuk admin dari disk penyimpanan konsisten.
     */
    public function previewProof(Order $order)
    {
        return $this->paymentProofService->inlineResponse($order);
    }

    /**
     * Download Bukti Pembayaran
     */
    public function downloadProof(Order $order)
    {
        return $this->paymentProofService->downloadResponse($order);
    }
}

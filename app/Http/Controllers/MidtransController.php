<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MidtransController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService
    ) {}

    /**
     * Webhook notifikasi pembayaran otomatis dari Midtrans.
     */
    public function notification(Request $request): JsonResponse
    {
        $payload = $request->all();

        $success = $this->midtransService->handleNotification($payload);

        if ($success) {
            return response()->json([
                'status' => 'success',
                'message' => 'Notification processed successfully',
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Notification handling failed or signature invalid',
        ], 400);
    }

    /**
     * Sinkronisasi status pembayaran langsung dari Midtrans API.
     * Dapat dipanggil dari tombol di halaman konfirmasi invoice atau secara AJAX.
     */
    public function checkStatus(string $order_number, Request $request): JsonResponse|RedirectResponse
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        $statusData = $this->midtransService->checkStatus($order->order_number);

        if ($statusData) {
            $this->midtransService->handleNotification($statusData, verifySignature: false);
            $order->refresh();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'order_status' => $order->status,
                'payment_status' => $order->payment_status,
                'status_label' => $order->status_label,
            ]);
        }

        $message = $order->payment_status === 'paid'
            ? 'Pembayaran berhasil dikonfirmasi! Pesanan kamu sedang disiapkan.'
            : 'Status pembayaran saat ini: '.$order->status_label;

        return redirect()->route('checkout.success', $order->order_number)
            ->with($order->payment_status === 'paid' ? 'success' : 'info', $message);
    }

    /**
     * Simulasi pembayaran sukses instan untuk kebutuhan testing / demo sandbox.
     */
    public function simulateSuccess(string $order_number): RedirectResponse
    {
        if (config('services.midtrans.is_production', false)) {
            abort(403, 'Fitur simulasi hanya tersedia pada mode Sandbox / Demo.');
        }

        $order = Order::where('order_number', $order_number)->firstOrFail();

        $order->update([
            'status' => 'processing',
            'payment_status' => 'paid',
            'midtrans_payment_type' => 'sandbox_simulation',
            'midtrans_transaction_id' => 'SIM-'.strtoupper(Str::random(12)),
        ]);

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Simulasi pembayaran sukses! Status pesanan kini telah lunas.');
    }
}

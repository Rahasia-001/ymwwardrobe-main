<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\OrderStockService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CancelExpiredPendingOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-expired {--hours=24 : Batas waktu pesanan pending dalam jam sebelum dibatalkan otomatis}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membatalkan otomatis pesanan pending yang melewati batas waktu pembayaran 24 jam tanpa bukti bayar dan mengembalikan stok.';

    /**
     * Execute the console command.
     */
    public function handle(OrderStockService $orderStockService): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $cutoff = now()->subHours($hours);
        $cancelledCount = 0;

        Order::query()
            ->where('status', 'pending')
            ->whereNull('payment_proof')
            ->where('payment_method', '!=', 'cod')
            ->where('created_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(100, function ($orders) use ($orderStockService, $hours, &$cancelledCount): void {
                foreach ($orders as $order) {
                    DB::transaction(function () use ($order, $orderStockService, $hours, &$cancelledCount): void {
                        $lockedOrder = Order::with('items')
                            ->whereKey($order->id)
                            ->lockForUpdate()
                            ->first();

                        if (! $lockedOrder || $lockedOrder->status !== 'pending' || ! empty($lockedOrder->payment_proof)) {
                            return;
                        }

                        $orderStockService->restoreOrderStock($lockedOrder);

                        $autoNote = "[Sistem] Dibatalkan otomatis karena melewati batas waktu pembayaran {$hours} jam.";
                        $notes = $lockedOrder->notes
                            ? trim((string) $lockedOrder->notes)."\n".$autoNote
                            : $autoNote;

                        $lockedOrder->update([
                            'status' => 'cancelled',
                            'payment_status' => Order::derivePaymentStatus('cancelled'),
                            'notes' => $notes,
                        ]);

                        $cancelledCount++;
                    });
                }
            });

        $this->info("Berhasil membatalkan {$cancelledCount} pesanan pending yang kedaluwarsa (> {$hours} jam).");

        return self::SUCCESS;
    }
}

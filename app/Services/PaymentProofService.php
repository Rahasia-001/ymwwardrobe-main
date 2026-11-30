<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PaymentProofService
{
    /**
     * Simpan file bukti pembayaran ke disk default aplikasi secara konsisten.
     */
    public function storeForOrder(Order $order, UploadedFile $file): string
    {
        $diskName = $this->diskName();
        $disk = Storage::disk($diskName);

        if ($order->payment_proof && ! $this->isRemoteUrl($order->payment_proof) && $disk->exists($order->payment_proof)) {
            $disk->delete($order->payment_proof);
        }

        $path = $file->store('payment-proofs', $diskName);
        $order->update(['payment_proof' => $path]);

        return $path;
    }

    /**
     * Tampilkan bukti pembayaran secara inline untuk pratinjau aman.
     */
    public function inlineResponse(Order $order): Response|RedirectResponse
    {
        if (! $order->payment_proof) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        if ($this->isRemoteUrl($order->payment_proof)) {
            return redirect()->away($order->payment_proof);
        }

        $diskName = $this->diskName();
        $disk = Storage::disk($diskName);

        if (! $disk->exists($order->payment_proof)) {
            abort(404, 'File bukti pembayaran tidak ditemukan di server.');
        }

        if ($this->isCloudDriver($diskName)) {
            return redirect()->away($disk->temporaryUrl($order->payment_proof, now()->addHours(24)));
        }

        return $disk->response($order->payment_proof);
    }

    /**
     * Unduh file bukti pembayaran sebagai lampiran.
     */
    public function downloadResponse(Order $order): Response|RedirectResponse
    {
        if (! $order->payment_proof) {
            return back()->with('error', 'Bukti pembayaran tidak ditemukan.');
        }

        if ($this->isRemoteUrl($order->payment_proof)) {
            return redirect()->away($order->payment_proof);
        }

        $diskName = $this->diskName();
        $disk = Storage::disk($diskName);

        if (! $disk->exists($order->payment_proof)) {
            return back()->with('error', 'File bukti pembayaran tidak ditemukan di server.');
        }

        $extension = pathinfo($order->payment_proof, PATHINFO_EXTENSION) ?: 'jpg';
        $filename = "bukti-pesanan-{$order->order_number}.{$extension}";

        if ($this->isCloudDriver($diskName)) {
            $url = $disk->temporaryUrl($order->payment_proof, now()->addHours(24), [
                'ResponseContentDisposition' => "attachment; filename=\"{$filename}\"",
            ]);

            return redirect()->away($url);
        }

        return $disk->download($order->payment_proof, $filename);
    }

    private function diskName(): string
    {
        return (string) config('filesystems.default', 'local');
    }

    private function isRemoteUrl(string $path): bool
    {
        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://');
    }

    private function isCloudDriver(string $diskName): bool
    {
        $driver = config("filesystems.disks.{$diskName}.driver");

        return in_array($driver, ['s3', 'gcs'], true);
    }
}

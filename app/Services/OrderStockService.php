<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;

class OrderStockService
{
    /**
     * Kembalikan stok produk dan varian dari pesanan yang dibatalkan.
     * Pemanggil harus membungkus operasi ini di dalam DB::transaction().
     */
    public function restoreOrderStock(Order $lockedOrder): void
    {
        $lockedOrder->loadMissing('items');

        $qtyByProduct = [];
        $qtyByVariant = [];

        foreach ($lockedOrder->items as $item) {
            $qty = (int) $item->quantity;
            if ($qty <= 0) {
                continue;
            }

            if ($item->product_id) {
                $qtyByProduct[$item->product_id] = ($qtyByProduct[$item->product_id] ?? 0) + $qty;
            }

            if ($item->product_variant_id) {
                $qtyByVariant[$item->product_variant_id] = ($qtyByVariant[$item->product_variant_id] ?? 0) + $qty;
            }
        }

        if (empty($qtyByProduct) && empty($qtyByVariant)) {
            return;
        }

        ksort($qtyByProduct);
        ksort($qtyByVariant);

        $products = ! empty($qtyByProduct)
            ? Product::whereIn('id', array_keys($qtyByProduct))->lockForUpdate()->get()->keyBy('id')
            : collect();

        $variants = ! empty($qtyByVariant)
            ? ProductVariant::whereIn('id', array_keys($qtyByVariant))->lockForUpdate()->get()->keyBy('id')
            : collect();

        foreach ($qtyByVariant as $variantId => $qty) {
            $variant = $variants->get($variantId);
            if ($variant) {
                $variant->increment('stock', $qty);
            }
        }

        foreach ($qtyByProduct as $productId => $qty) {
            $product = $products->get($productId);
            if ($product) {
                $product->increment('stock', $qty);
            }
        }
    }

    /**
     * Kurangi kembali stok produk dan varian saat pesanan yang dibatalkan diaktifkan kembali.
     * Pemanggil harus membungkus operasi ini di dalam DB::transaction().
     *
     * @throws \RuntimeException
     */
    public function deductOrderStock(Order $lockedOrder): void
    {
        $lockedOrder->loadMissing('items');

        $qtyByProduct = [];
        $qtyByVariant = [];

        foreach ($lockedOrder->items as $item) {
            $qty = (int) $item->quantity;
            if ($qty <= 0) {
                continue;
            }

            if ($item->product_id) {
                $qtyByProduct[$item->product_id] = ($qtyByProduct[$item->product_id] ?? 0) + $qty;
            }

            if ($item->product_variant_id) {
                $qtyByVariant[$item->product_variant_id] = ($qtyByVariant[$item->product_variant_id] ?? 0) + $qty;
            }
        }

        if (empty($qtyByProduct) && empty($qtyByVariant)) {
            return;
        }

        ksort($qtyByProduct);
        ksort($qtyByVariant);

        $products = ! empty($qtyByProduct)
            ? Product::whereIn('id', array_keys($qtyByProduct))->lockForUpdate()->get()->keyBy('id')
            : collect();

        $variants = ! empty($qtyByVariant)
            ? ProductVariant::whereIn('id', array_keys($qtyByVariant))->lockForUpdate()->get()->keyBy('id')
            : collect();

        foreach ($qtyByProduct as $productId => $qty) {
            $product = $products->get($productId);
            if (! $product) {
                throw new \RuntimeException('Produk pada pesanan tidak lagi tersedia.');
            }

            if ($product->stock < $qty) {
                throw new \RuntimeException("Stok produk '{$product->name}' tidak mencukupi untuk mengaktifkan kembali pesanan ini (tersedia: {$product->stock}, dibutuhkan: {$qty}).");
            }
        }

        foreach ($qtyByVariant as $variantId => $qty) {
            $variant = $variants->get($variantId);
            if (! $variant) {
                throw new \RuntimeException('Varian produk pada pesanan tidak lagi tersedia.');
            }

            if ($variant->stock < $qty) {
                throw new \RuntimeException("Stok varian {$variant->color} ({$variant->size}) tidak mencukupi untuk mengaktifkan kembali pesanan ini (tersedia: {$variant->stock}, dibutuhkan: {$qty}).");
            }
        }

        foreach ($qtyByVariant as $variantId => $qty) {
            $variants->get($variantId)->decrement('stock', $qty);
        }

        foreach ($qtyByProduct as $productId => $qty) {
            $products->get($productId)->decrement('stock', $qty);
        }
    }
}

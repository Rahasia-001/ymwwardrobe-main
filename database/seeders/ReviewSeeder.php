<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ReviewSeeder extends Seeder
{
    /**
     * Isi tabel ulasan untuk setiap produk yang tersedia secara idempoten.
     */
    public function run(): void
    {
        $products = Product::with(['category', 'variants'])
            ->orderBy('id')
            ->get();

        if ($products->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($products): void {
            $customers = $this->resolveEligibleCustomers();

            if ($customers->isEmpty()) {
                return;
            }

            $existingReviews = Review::query()
                ->select(['user_id', 'product_id', 'order_id'])
                ->get();

            $reviewCountsByProduct = [];
            $reviewedUsersByProduct = [];
            $existingReviewTriples = [];

            foreach ($existingReviews as $existingReview) {
                $reviewCountsByProduct[$existingReview->product_id] = ($reviewCountsByProduct[$existingReview->product_id] ?? 0) + 1;
                $reviewedUsersByProduct[$existingReview->product_id][$existingReview->user_id] = true;
                $existingReviewTriples[$this->tripleKey($existingReview->user_id, $existingReview->product_id, $existingReview->order_id)] = true;
            }

            $reusableOrdersMap = $this->buildReusableCompletedOrdersMap($existingReviewTriples);
            $usedOrderNumbers = Order::query()->pluck('order_number')->flip()->all();
            $orderSequence = 1;

            /** @var array<int, array<int, array<string, mixed>>> $pendingEntriesByUser */
            $pendingEntriesByUser = [];

            $now = Carbon::now();
            $globalReviewIndex = 0;

            foreach ($products as $productIndex => $product) {
                $existingCount = $reviewCountsByProduct[$product->id] ?? 0;
                $targetCount = min(2 + ($productIndex % 3), $customers->count());

                if ($existingCount >= $targetCount) {
                    continue;
                }

                $neededCount = $targetCount - $existingCount;
                $alreadyReviewedUsers = $reviewedUsersByProduct[$product->id] ?? [];

                $availableCustomers = $this->pickCustomersForProduct(
                    $customers,
                    $alreadyReviewedUsers,
                    $productIndex,
                    $neededCount
                );

                foreach ($availableCustomers as $slotIndex => $customer) {
                    $rating = $this->resolveRating($productIndex, $slotIndex);
                    $comment = $this->resolveComment($product, $rating, $productIndex + $slotIndex);

                    $reviewCreatedAt = $now->copy()
                        ->subDays(1 + (($productIndex * 2 + $slotIndex) % 21))
                        ->subHours(($productIndex + $slotIndex * 3) % 18)
                        ->subMinutes(($productIndex * 7 + $slotIndex * 11) % 55);

                    $adminReply = null;
                    $repliedAt = null;
                    if ($globalReviewIndex % 3 === 0) {
                        $adminReply = $this->resolveAdminReply($customer->name, $rating, $globalReviewIndex);
                        $candidateReplyAt = $reviewCreatedAt->copy()->addHours(4 + ($globalReviewIndex % 20));
                        $repliedAt = $candidateReplyAt->greaterThan($now) ? $now->copy()->subMinutes(5) : $candidateReplyAt;
                    }

                    $reusableOrder = $reusableOrdersMap[$customer->id][$product->id] ?? null;

                    if ($reusableOrder !== null) {
                        $orderCreatedAt = $reusableOrder->created_at ?? $reviewCreatedAt->copy()->subDays(3);
                        if ($reviewCreatedAt->lessThanOrEqualTo($orderCreatedAt)) {
                            $candidateReviewAt = $orderCreatedAt->copy()->addHours(12);
                            $reviewCreatedAt = $candidateReviewAt->greaterThan($now) ? $now->copy() : $candidateReviewAt;

                            if ($adminReply !== null) {
                                $candidateReplyAt = $reviewCreatedAt->copy()->addHours(2);
                                $repliedAt = $candidateReplyAt->greaterThan($now) ? $now->copy() : $candidateReplyAt;
                            }
                        }

                        $review = new Review;
                        $review->forceFill([
                            'user_id' => $customer->id,
                            'product_id' => $product->id,
                            'order_id' => $reusableOrder->id,
                            'rating' => $rating,
                            'comment' => $comment,
                            'is_visible' => true,
                            'admin_reply' => $adminReply,
                            'replied_at' => $repliedAt,
                            'created_at' => $reviewCreatedAt,
                            'updated_at' => $repliedAt ?? $reviewCreatedAt,
                        ])->save();

                        unset($reusableOrdersMap[$customer->id][$product->id]);
                        $existingReviewTriples[$this->tripleKey($customer->id, $product->id, $reusableOrder->id)] = true;
                    } else {
                        $pendingEntriesByUser[$customer->id][] = [
                            'customer' => $customer,
                            'product' => $product,
                            'rating' => $rating,
                            'comment' => $comment,
                            'admin_reply' => $adminReply,
                            'replied_at' => $repliedAt,
                            'review_created_at' => $reviewCreatedAt,
                            'variant_offset' => $slotIndex,
                        ];
                    }

                    $reviewedUsersByProduct[$product->id][$customer->id] = true;
                    $globalReviewIndex++;
                }
            }

            foreach ($pendingEntriesByUser as $userEntries) {
                foreach (array_chunk($userEntries, 4) as $batchIndex => $entriesBatch) {
                    /** @var User $customer */
                    $customer = $entriesBatch[0]['customer'];

                    /** @var Carbon $earliestReviewAt */
                    $earliestReviewAt = collect($entriesBatch)
                        ->pluck('review_created_at')
                        ->sortBy(fn (Carbon $date): int => $date->getTimestamp())
                        ->first();

                    $orderCreatedAt = $earliestReviewAt->copy()->subDays(4 + ($batchIndex % 5));
                    $orderNumber = $this->nextOrderNumber($usedOrderNumbers, $orderSequence);
                    $paymentMethods = ['transfer_bca', 'transfer_mandiri', 'qris', 'midtrans'];
                    $couriers = ['J&T Express', 'JNE Regular', 'SiCepat Ekspres', 'Kurir Instan Malang'];

                    $totalAmount = 0.0;
                    $itemPayloads = [];

                    foreach ($entriesBatch as $entryIndex => $entry) {
                        /** @var Product $product */
                        $product = $entry['product'];
                        $variant = $product->variants->isNotEmpty()
                            ? $product->variants->get(($entry['variant_offset'] + $entryIndex) % $product->variants->count())
                            : null;

                        $quantity = 1;
                        $unitPrice = (float) $product->price;
                        $subtotal = $quantity * $unitPrice;
                        $totalAmount += $subtotal;

                        $itemPayloads[] = [
                            'product_id' => $product->id,
                            'product_variant_id' => $variant?->id,
                            'size' => $variant?->size,
                            'color' => $variant?->color,
                            'quantity' => $quantity,
                            'price' => $unitPrice,
                            'subtotal' => $subtotal,
                            'created_at' => $orderCreatedAt,
                            'updated_at' => $orderCreatedAt,
                        ];
                    }

                    $order = new Order;
                    $order->forceFill([
                        'order_number' => $orderNumber,
                        'user_id' => $customer->id,
                        'shipping_address' => $this->formatShippingAddress(
                            $customer,
                            $couriers[($customer->id + $batchIndex) % count($couriers)]
                        ),
                        'total_amount' => $totalAmount,
                        'status' => 'completed',
                        'payment_method' => $paymentMethods[($customer->id + $batchIndex) % count($paymentMethods)],
                        'payment_status' => 'paid',
                        'notes' => 'Pesanan telah diterima pelanggan dalam kondisi baik.',
                        'created_at' => $orderCreatedAt,
                        'updated_at' => $orderCreatedAt->copy()->addDays(2),
                    ])->save();

                    foreach ($itemPayloads as $idx => $itemPayload) {
                        $orderItem = new OrderItem;
                        $orderItem->forceFill(array_merge($itemPayload, [
                            'order_id' => $order->id,
                        ]))->save();

                        $entry = $entriesBatch[$idx];
                        $review = new Review;
                        $review->forceFill([
                            'user_id' => $customer->id,
                            'product_id' => $itemPayload['product_id'],
                            'order_id' => $order->id,
                            'rating' => $entry['rating'],
                            'comment' => $entry['comment'],
                            'is_visible' => true,
                            'admin_reply' => $entry['admin_reply'],
                            'replied_at' => $entry['replied_at'],
                            'created_at' => $entry['review_created_at'],
                            'updated_at' => $entry['replied_at'] ?? $entry['review_created_at'],
                        ])->save();
                    }
                }
            }
        });
    }

    /**
     * Ambil daftar pelanggan aktif dan lengkapi fallback apabila jumlah pelanggan masih minim.
     *
     * @return Collection<int, User>
     */
    private function resolveEligibleCustomers(): Collection
    {
        $customers = User::query()
            ->where('role', 'user')
            ->where('is_blocked', false)
            ->orderBy('id')
            ->get();

        if ($customers->count() >= 4) {
            return $customers;
        }

        $fallbackCustomers = [
            [
                'email' => 'nadia.sari@ymwwardrobe.id',
                'name' => 'Nadia Sari',
                'phone' => '081244556677',
                'address' => 'Jl. Semeru No. 18, Klojen, Kota Malang',
                'city' => 'Kota Malang',
                'postal_code' => '65112',
            ],
            [
                'email' => 'farah.auliani@ymwwardrobe.id',
                'name' => 'Farah Auliani',
                'phone' => '081355667788',
                'address' => 'Jl. Diponegoro No. 29, Tegalsari, Kota Surabaya',
                'city' => 'Kota Surabaya',
                'postal_code' => '60264',
            ],
            [
                'email' => 'galih.permadi@ymwwardrobe.id',
                'name' => 'Galih Permadi',
                'phone' => '085644332211',
                'address' => 'Jl. Riau No. 61, Bandung Wetan, Kota Bandung',
                'city' => 'Kota Bandung',
                'postal_code' => '40115',
            ],
            [
                'email' => 'tari.puspita@ymwwardrobe.id',
                'name' => 'Tari Puspita',
                'phone' => '087788990011',
                'address' => 'Jl. Kaliurang Km. 5, Depok, Kabupaten Sleman',
                'city' => 'Kabupaten Sleman',
                'postal_code' => '55281',
            ],
        ];

        foreach ($fallbackCustomers as $customerData) {
            if ($customers->count() >= 4) {
                break;
            }

            $user = User::firstOrCreate(
                ['email' => $customerData['email']],
                [
                    'name' => $customerData['name'],
                    'password' => Hash::make('password'),
                    'phone' => $customerData['phone'],
                    'address' => $customerData['address'],
                    'city' => $customerData['city'],
                    'postal_code' => $customerData['postal_code'],
                    'role' => 'user',
                    'is_blocked' => false,
                ]
            );

            if (! $user->is_blocked && $user->role === 'user' && ! $customers->contains('id', $user->id)) {
                $customers->push($user);
            }
        }

        return $customers->values();
    }

    /**
     * Kumpulkan pesanan berstatus completed yang sudah memiliki item produk dan belum diulas.
     *
     * @param  array<string, bool>  $existingReviewTriples
     * @return array<int, array<int, Order>>
     */
    private function buildReusableCompletedOrdersMap(array $existingReviewTriples): array
    {
        $completedItems = OrderItem::query()
            ->whereHas('order', function ($query): void {
                $query->where('status', 'completed')
                    ->whereHas('user', function ($userQuery): void {
                        $userQuery->where('role', 'user')
                            ->where('is_blocked', false);
                    });
            })
            ->with('order:id,user_id,order_number,status,created_at')
            ->get();

        $map = [];
        foreach ($completedItems as $item) {
            $order = $item->order;
            if (! $order) {
                continue;
            }

            $triple = $this->tripleKey($order->user_id, $item->product_id, $order->id);
            if (isset($existingReviewTriples[$triple])) {
                continue;
            }

            if (! isset($map[$order->user_id][$item->product_id])) {
                $map[$order->user_id][$item->product_id] = $order;
            }
        }

        return $map;
    }

    /**
     * Pilih pelanggan yang belum pernah mengulas produk tertentu dengan rotasi merata.
     *
     * @param  Collection<int, User>  $customers
     * @param  array<int, bool>  $alreadyReviewedUsers
     * @return array<int, User>
     */
    private function pickCustomersForProduct(
        Collection $customers,
        array $alreadyReviewedUsers,
        int $productIndex,
        int $neededCount
    ): array {
        $totalCustomers = $customers->count();
        $selected = [];

        for ($offset = 0; $offset < $totalCustomers && count($selected) < $neededCount; $offset++) {
            $candidate = $customers->get(($productIndex * 3 + $offset) % $totalCustomers);

            if (! $candidate || isset($alreadyReviewedUsers[$candidate->id])) {
                continue;
            }

            $selected[] = $candidate;
        }

        return $selected;
    }

    /**
     * Tentukan rating bintang (3-5) yang realistis namun tetap natural per produk.
     */
    private function resolveRating(int $productIndex, int $slotIndex): int
    {
        $pattern = match ($productIndex % 5) {
            0 => [5, 5, 4, 5],
            1 => [5, 4, 5, 4],
            2 => [5, 5, 5, 4],
            3 => [4, 5, 3, 5],
            default => [5, 4, 4, 5],
        };

        return $pattern[$slotIndex % count($pattern)];
    }

    /**
     * Hasilkan teks ulasan bahasa Indonesia yang sesuai kategori produk dan rating.
     */
    private function resolveComment(Product $product, int $rating, int $variantSeed): string
    {
        $productName = (string) ($product->getRawOriginal('name') ?: $product->name);
        $categorySlug = strtolower((string) ($product->category?->slug ?? ''));
        $categoryName = strtolower((string) ($product->category?->getRawOriginal('name') ?? $product->category?->name ?? ''));
        $haystack = $categorySlug.' '.$categoryName;

        $categoryGroup = match (true) {
            str_contains($haystack, 'celana') || str_contains($haystack, 'pants') => 'celana',
            str_contains($haystack, 'dress') || str_contains($haystack, 'gaun') => 'dress',
            str_contains($haystack, 'outer') || str_contains($haystack, 'jaket') || str_contains($haystack, 'blazer') => 'outerwear',
            default => 'baju',
        };

        $fiveStarTemplates = [
            'baju' => [
                "Bahan {$productName} ini adem banget dan jatuh rapi saat dipakai. Jahitannya halus, ukuran sesuai deskripsi LD.",
                "Suka sekali sama potongannya! {$productName} nyaman dipakai seharian untuk kerja maupun hangout.",
                'Kualitas kainnya premium, tidak menerawang dan warnanya persis seperti di foto katalog.',
                'Packing rapi dan wangi, pas dicoba langsung pas di badan. Pasti repeat order koleksi atasan YMW!',
            ],
            'outerwear' => [
                "{$productName} potongannya rapi dan bikin tampilan langsung terlihat sleek. Nyaman dipakai di ruangan ber-AC.",
                'Materialnya bagus, tidak kaku dan tetap ringan saat dipakai layering. Detail jahitannya memuaskan.',
                "Sudah lama cari outer seperti {$productName} ini, akhirnya ketemu yang pas di bahu dan lengannya.",
                'Kualitas butik banget! Dipakai untuk meeting maupun acara santai sama-sama masuk.',
            ],
            'dress' => [
                "Siluet {$productName} anggun banget saat dipakai, kainnya jatuh lembut dan tidak mudah kusut.",
                'Nyaman dan adem di kulit, panjangnya juga pas. Cocok untuk acara semi-formal maupun weekend brunch.',
                'Detail jahitan dan bahan dress-nya juara, terlihat elegan tanpa terasa gerah.',
                "Warnanya kalem dan mewah, ukuran sesuai panduan di halaman produk. Puas belanja {$productName}!",
            ],
            'celana' => [
                "{$productName} nyaman dipakai bergerak seharian, bahannya ringan dan tidak kaku di pinggang.",
                'Potongan celananya pas dan bikin siluet kaki terlihat jenjang. Kantongnya juga fungsional dan rapi.',
                'Ukuran pinggang sesuai deskripsi, bahan breathable jadi tetap adem dipakai aktivitas di luar ruangan.',
                "Suka banget sama cutting {$productName} ini, gampang dipadukan dengan atasan kasual apa saja.",
            ],
        ];

        $fourStarTemplates = [
            "Model {$productName} sesuai foto dan bahannya nyaman. Pengiriman cepat, hanya sedikit perlu disetrika sebelum dipakai.",
            'Kualitas jahitan rapi dan bahan cukup sejuk. Warna aslinya sedikit lebih lembut dari foto, tapi tetap cantik.',
            'Potongannya pas di badan dan enak dipakai seharian. Packaging aman sampai tujuan dengan kondisi baik.',
            'Secara keseluruhan sangat puas dengan kualitas bahannya, sepadan dengan harga butiknya.',
        ];

        $threeStarTemplates = [
            "Desain {$productName} manis dan jahitan cukup rapi, hanya saja di saya ukurannya terasa sedikit lebih pas dari perkiraan.",
            'Bahan cukup nyaman dipakai dan pengiriman sesuai estimasi, semoga ke depannya tersedia lebih banyak pilihan warna.',
        ];

        if ($rating >= 5) {
            $pool = $fiveStarTemplates[$categoryGroup];

            return $pool[$variantSeed % count($pool)];
        }

        if ($rating === 4) {
            return $fourStarTemplates[$variantSeed % count($fourStarTemplates)];
        }

        return $threeStarTemplates[$variantSeed % count($threeStarTemplates)];
    }

    /**
     * Hasilkan balasan admin resmi yang hangat untuk sebagian ulasan.
     */
    private function resolveAdminReply(string $customerName, int $rating, int $seed): string
    {
        $firstName = trim(explode(' ', trim($customerName))[0] ?: 'Kak');

        if ($rating <= 3) {
            $replies = [
                "Terima kasih atas masukannya, Kak {$firstName}. Masukan kakak sangat berharga untuk pengembangan koleksi dan panduan ukuran kami ke depannya.",
                "Halo Kak {$firstName}, terima kasih sudah meluangkan waktu memberikan ulasan. Masukan kakak sudah kami catat untuk peningkatan kualitas layanan YMW Wardrobe.",
            ];

            return $replies[$seed % count($replies)];
        }

        $replies = [
            "Terima kasih banyak atas ulasannya, Kak {$firstName}! Senang sekali koleksi YMW Wardrobe bisa menemani aktivitas kakak dengan nyaman.",
            "Halo Kak {$firstName}, terima kasih sudah berbelanja di YMW Wardrobe. Semoga selalu puas dengan kualitas busana kami ya!",
            "Terima kasih atas apresiasi dan bintangnya, Kak {$firstName}! Kami nantikan pesanan kakak berikutnya di YMW Wardrobe.",
            "Senang mendengarnya, Kak {$firstName}! Terima kasih telah mempercayakan gaya harian kakak bersama YMW Wardrobe.",
        ];

        return $replies[$seed % count($replies)];
    }

    /**
     * Bentuk alamat pengiriman lengkap untuk order selesai milik pengulas.
     */
    private function formatShippingAddress(User $customer, string $courier): string
    {
        $parts = array_filter([
            $customer->address ?: 'Jl. Ijen No. 15',
            $customer->city ?: 'Kota Malang',
            $customer->postal_code ?: '65115',
        ]);

        return implode(', ', $parts).' [Kurir: '.$courier.']';
    }

    /**
     * Hasilkan nomor pesanan unik yang tidak bertabrakan dengan data existing.
     *
     * @param  array<string, int>  $usedOrderNumbers
     */
    private function nextOrderNumber(array &$usedOrderNumbers, int &$sequence): string
    {
        do {
            $candidate = 'YMW-202611-R'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
            $sequence++;
        } while (isset($usedOrderNumbers[$candidate]));

        $usedOrderNumbers[$candidate] = 1;

        return $candidate;
    }

    private function tripleKey(int $userId, int $productId, int $orderId): string
    {
        return "{$userId}:{$productId}:{$orderId}";
    }
}

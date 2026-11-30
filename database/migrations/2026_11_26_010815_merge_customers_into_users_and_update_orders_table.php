<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        // 1. Migrasikan seluruh data customers yang belum ada di tabel users
        if (Schema::hasTable('customers')) {
            $customers = DB::table('customers')->get();

            foreach ($customers as $customer) {
                $existingUser = DB::table('users')
                    ->where('email', $customer->email)
                    ->first();

                if (! $existingUser) {
                    DB::table('users')->insert([
                        'name' => $customer->name,
                        'email' => $customer->email,
                        'password' => Hash::make(Str::random(32)),
                        'phone' => $customer->phone,
                        'address' => $customer->address,
                        'role' => 'user',
                        'is_blocked' => false,
                        'created_at' => $customer->created_at ?? $now,
                        'updated_at' => $customer->updated_at ?? $now,
                    ]);
                }
            }
        }

        // 2. Pastikan seluruh order memiliki user_id sebelum kolom dibuat NOT NULL
        if (Schema::hasTable('orders')) {
            $ordersWithoutUser = DB::table('orders')
                ->whereNull('user_id')
                ->get();

            foreach ($ordersWithoutUser as $order) {
                $resolvedUserId = null;

                if (Schema::hasTable('customers') && ! empty($order->customer_id)) {
                    $customer = DB::table('customers')
                        ->where('id', $order->customer_id)
                        ->first();

                    if ($customer) {
                        $resolvedUserId = DB::table('users')
                            ->where('email', $customer->email)
                            ->value('id');
                    }
                }

                if (! $resolvedUserId && ! empty($order->customer_email)) {
                    $resolvedUserId = DB::table('users')
                        ->where('email', $order->customer_email)
                        ->value('id');
                }

                if (! $resolvedUserId && ! empty($order->customer_email)) {
                    $resolvedUserId = DB::table('users')->insertGetId([
                        'name' => $order->customer_name ?: 'Pelanggan YMW',
                        'email' => $order->customer_email,
                        'password' => Hash::make(Str::random(32)),
                        'phone' => $order->customer_phone ?? null,
                        'role' => 'user',
                        'is_blocked' => false,
                        'created_at' => $order->created_at ?? $now,
                        'updated_at' => $order->updated_at ?? $now,
                    ]);
                }

                if ($resolvedUserId) {
                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update(['user_id' => $resolvedUserId]);
                }
            }

            // 3. Hapus foreign key customer_id dan user_id lama, lalu hapus kolom redundan
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'customer_id')) {
                    $table->dropForeign(['customer_id']);
                    $table->dropColumn('customer_id');
                }

                $columnsToDrop = array_values(array_filter(
                    ['customer_name', 'customer_email', 'customer_phone'],
                    fn (string $column): bool => Schema::hasColumn('orders', $column)
                ));

                if ($columnsToDrop !== []) {
                    $table->dropColumn($columnsToDrop);
                }

                $table->dropForeign(['user_id']);
            });

            // 4. Ubah user_id menjadi wajib (NOT NULL) dengan foreign key ke users
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable(false)->change();
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->cascadeOnDelete();
            });
        }

        // 5. Hapus tabel customers karena sudah digabung ke users
        Schema::dropIfExists('customers');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->text('address')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });

            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->change();
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->nullOnDelete();

                $table->foreignId('customer_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('customers')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->string('customer_name')->default('')->after('customer_id');
                $table->string('customer_email')->default('')->after('customer_name');
                $table->string('customer_phone')->default('')->after('customer_email');
            });

            $orders = DB::table('orders')->get();
            foreach ($orders as $order) {
                $user = DB::table('users')->where('id', $order->user_id)->first();
                if ($user) {
                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update([
                            'customer_name' => $user->name,
                            'customer_email' => $user->email,
                            'customer_phone' => $user->phone ?? '',
                        ]);
                }
            }
        }
    }
};

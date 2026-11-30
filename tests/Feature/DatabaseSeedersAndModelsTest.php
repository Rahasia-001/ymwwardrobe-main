<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Position;
use App\Models\Product;
use App\Models\PurchaseTransaction;
use App\Models\PurchaseTransactionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
});

test('database seeder successfully populates all boutique tables', function () {
    expect(User::count())->toBeGreaterThanOrEqual(10)
        ->and(Position::count())->toBeGreaterThanOrEqual(4)
        ->and(Category::count())->toBeGreaterThanOrEqual(4)
        ->and(Product::count())->toBeGreaterThanOrEqual(10)
        ->and(Order::count())->toBeGreaterThanOrEqual(5)
        ->and(OrderItem::count())->toBeGreaterThanOrEqual(5)
        ->and(PurchaseTransaction::count())->toBeGreaterThanOrEqual(3)
        ->and(PurchaseTransactionItem::count())->toBeGreaterThanOrEqual(3);
});

test('order relations and calculations work correctly', function () {
    $order = Order::with(['items.product', 'user'])->first();

    expect($order)->not->toBeNull()
        ->and($order->items)->not->toBeEmpty();

    foreach ($order->items as $item) {
        expect($item->product)->toBeInstanceOf(Product::class)
            ->and((float) $item->subtotal)->toBe((float) ($item->quantity * $item->price));
    }
});

test('purchase transaction relations with user and products work correctly', function () {
    $pt = PurchaseTransaction::with(['user', 'items.product'])->first();

    expect($pt)->not->toBeNull()
        ->and($pt->user)->toBeInstanceOf(User::class)
        ->and($pt->items)->not->toBeEmpty();

    foreach ($pt->items as $item) {
        expect($item->product)->toBeInstanceOf(Product::class)
            ->and((float) $item->subtotal)->toBe((float) ($item->quantity * $item->price));
    }
});

test('user and position relations work bidirectionally with alias', function () {
    $admin = User::where('email', 'admin@ymwwardrobe.id')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->position)->toBeInstanceOf(Position::class)
        ->and($admin->jabatan)->toBeInstanceOf(Position::class)
        ->and($admin->position->id)->toBe($admin->jabatan->id);

    $position = $admin->position;
    expect($position->users)->not->toBeEmpty()
        ->and($position->pengguna)->not->toBeEmpty()
        ->and($position->users->pluck('id'))->toContain($admin->id)
        ->and($position->pengguna->pluck('id'))->toContain($admin->id);
});

test('order and user relations work bidirectionally', function () {
    $order = Order::with('user')->first();

    expect($order)->not->toBeNull()
        ->and($order->user)->toBeInstanceOf(User::class);

    $user = $order->user;
    expect($user->orders)->not->toBeEmpty()
        ->and($user->orders->pluck('id'))->toContain($order->id);
});

test('deleting position sets user position_id to null instead of deleting user', function () {
    $user = User::whereNotNull('position_id')->first();
    $positionId = $user->position_id;

    $position = Position::find($positionId);
    $position->delete();

    $user->refresh();
    expect($user->position_id)->toBeNull()
        ->and(User::find($user->id))->not->toBeNull();
});

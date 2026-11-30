<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseTransaction extends Model
{
    protected $table = 'purchase_transactions';

    protected $fillable = [
        'transaction_number',
        'user_id',
        'supplier_name',
        'supplier_invoice',
        'due_date',
        'total_amount',
        'warehouse_address',
        'payment_status',
        'payment_method',
        'notes',
        'transaction_date',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
        'transaction_date' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseTransactionItem::class);
    }
}

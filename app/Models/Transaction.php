<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'wallet_id',
        'kind',
        'amount',
        'balance_after',
        'ref_type',
        'ref_id',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    // Связь: транзакция относится к кошельку
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}

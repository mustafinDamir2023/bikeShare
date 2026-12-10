<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    const CREATED_AT = null;

    protected $fillable = [
        'user_id',
        'balance',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
        ];
    }

    // Связь: кошелёк принадлежит пользователю
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Связь: кошелёк имеет много транзакций
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}

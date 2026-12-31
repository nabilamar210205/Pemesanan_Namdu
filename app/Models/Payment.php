<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'metode_bayar',
        'status_bayar',
        'nominal_diterima',
        'uang_kembalian',
        'waktu_transaksi',
        'kasir_id'
    ];

    protected function casts(): array
    {
        return [
            'nominal_diterima' => 'decimal:2',
            'uang_kembalian' => 'decimal:2',
            'waktu_transaksi' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }
}

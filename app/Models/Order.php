<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'kode_order',
        'user_id',
        'table_id',
        'nama_pemesan',
        'tipe_pesanan',
        'status_order',
        'total_harga',
        'catatan'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the aggregated status for a specific station ('kitchen' or 'bar'),
     * or null if the order has no items for that station.
     */
    public function stationStatus(string $station): ?string
    {
        $items = $this->orderItems->filter(function ($item) use ($station) {
            return optional(optional($item->menu)->category)->station === $station;
        });

        if ($items->isEmpty()) {
            return null;
        }

        if ($this->status_order === 'menunggu_konfirmasi') {
            return 'menunggu_konfirmasi';
        }

        if ($items->every(fn ($item) => $item->status_item === 'selesai')) {
            return 'selesai';
        }

        if ($items->every(fn ($item) => in_array($item->status_item, ['siap_diambil', 'selesai']))) {
            return 'siap_diambil';
        }

        return 'diproses';
    }

    /**
     * Sync parent order status based on all order items' station progress.
     */
    public function syncStatusFromItems(): void
    {
        $this->load('orderItems');
        $items = $this->orderItems;

        if ($items->isEmpty() || $this->status_order === 'menunggu_konfirmasi') {
            return;
        }

        if ($items->every(fn ($item) => $item->status_item === 'selesai')) {
            $newStatus = 'selesai';
        } elseif ($items->every(fn ($item) => in_array($item->status_item, ['siap_diambil', 'selesai']))) {
            $newStatus = 'siap_diambil';
        } else {
            $newStatus = 'diproses';
        }

        if ($this->status_order !== $newStatus) {
            $this->update(['status_order' => $newStatus]);
        } else {
            $this->touch();
        }
    }
}

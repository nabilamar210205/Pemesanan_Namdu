<?php

namespace App\Models;

use App\Events\TableStatusUpdated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Table extends Model
{
    protected $fillable = [
        'nomor_meja',
        'table_token',
        'qr_code',
        'status_meja'
    ];

    protected static function booted(): void
    {
        static::creating(function ($table) {
            if (empty($table->table_token)) {
                $table->table_token = 'tbl_' . Str::random(24);
            }
        });

        static::updated(function ($table) {
            if ($table->wasChanged('status_meja')) {
                try {
                    event(new TableStatusUpdated($table));
                } catch (\Throwable $e) {
                    Log::warning('Gagal broadcast TableStatusUpdated: ' . $e->getMessage());
                }
            }
        });
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getScanUrlAttribute(): string
    {
        $token = $this->table_token ?: $this->id;
        return url('/dine-in/table/' . $token);
    }
}

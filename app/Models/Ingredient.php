<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingredient extends Model
{
    protected $fillable = [
        'kode_bahan',
        'nama_bahan',
        'satuan',
        'stok',
        'stok_minimal',
        'harga_satuan',
        'deskripsi',
    ];

    protected $casts = [
        'stok' => 'float',
        'stok_minimal' => 'float',
        'harga_satuan' => 'float',
    ];

    public function menuIngredients(): HasMany
    {
        return $this->hasMany(MenuIngredient::class);
    }

    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'menu_ingredients')
                    ->withPivot('jumlah_dibutuhkan', 'catatan')
                    ->withTimestamps();
    }

    public function logs(): HasMany
    {
        return $this->hasMany(IngredientLog::class)->orderBy('created_at', 'desc');
    }

    // Helper status property
    public function getStatusAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'habis';
        }
        if ($this->stok <= $this->stok_minimal) {
            return 'menipis';
        }
        return 'aman';
    }

    // Formatted stock label
    public function getFormattedStokAttribute(): string
    {
        $stokVal = (float)$this->stok;
        // Format integer if zero decimals
        $formatted = (floor($stokVal) == $stokVal) ? number_format($stokVal, 0, ',', '.') : number_format($stokVal, 2, ',', '.');
        return $formatted . ' ' . $this->satuan;
    }
}

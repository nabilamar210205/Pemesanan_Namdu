<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'category_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'gambar',
        'stok',
        'status'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function recipeItems(): HasMany
    {
        return $this->hasMany(MenuIngredient::class);
    }

    public function ingredients(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'menu_ingredients')
                    ->withPivot('id', 'jumlah_dibutuhkan', 'catatan')
                    ->withTimestamps();
    }

    public function hasRecipe(): bool
    {
        return $this->recipeItems()->count() > 0;
    }

    /**
     * Calculate maximum portions available based on raw material stock
     */
    public function getMaxPortionsAttribute(): ?int
    {
        $recipes = $this->recipeItems()->with('ingredient')->get();

        if ($recipes->isEmpty()) {
            return $this->stok; // Fallback to standard menu stock if no recipe
        }

        $possiblePortions = [];
        foreach ($recipes as $item) {
            if (!$item->ingredient || $item->jumlah_dibutuhkan <= 0) {
                continue;
            }
            $maxForThisIngredient = (int) floor($item->ingredient->stok / $item->jumlah_dibutuhkan);
            $possiblePortions[] = max(0, $maxForThisIngredient);
        }

        if (empty($possiblePortions)) {
            return $this->stok;
        }

        return min($possiblePortions);
    }

    /**
     * Calculate Cost of Goods Sold (HPP) per portion based on ingredient recipe
     */
    public function getHppAttribute(): float
    {
        $hpp = 0;
        foreach ($this->recipeItems as $item) {
            if ($item->ingredient) {
                $hpp += ((float) $item->jumlah_dibutuhkan * (float) $item->ingredient->harga_satuan);
            }
        }
        return (float) $hpp;
    }

    /**
     * Calculate Profit and Profit Margin (%) with F&B industry standards
     */
    public function getProfitMarginAttribute(): array
    {
        $hpp = $this->hpp;
        $harga = (float) $this->harga;
        $profit = max(0, $harga - $hpp);
        $marginPercent = $harga > 0 ? round(($profit / $harga) * 100, 1) : 0;
        $markupPercent = $hpp > 0 ? round(($profit / $hpp) * 100, 1) : 0;

        // F&B Coffee Shop Standards:
        // Ideal coffee shop food cost: 20-35% -> Gross Profit Margin: 65-80%
        if ($marginPercent >= 70) {
            $status = 'optimal';
            $statusLabel = 'Sangat Sehat (Ideal >70%)';
            $badgeColor = 'bg-emerald-100 text-emerald-800 border-emerald-200';
        } elseif ($marginPercent >= 50) {
            $status = 'cukup';
            $statusLabel = 'Cukup Sehat (Standar F&B 50-70%)';
            $badgeColor = 'bg-blue-100 text-blue-800 border-blue-200';
        } else {
            $status = 'rendah';
            $statusLabel = 'Margin Rendah (<50%)';
            $badgeColor = 'bg-rose-100 text-rose-800 border-rose-200';
        }

        return [
            'hpp' => $hpp,
            'profit' => $profit,
            'margin_percent' => $marginPercent,
            'markup_percent' => $markupPercent,
            'food_cost_percent' => $harga > 0 ? round(($hpp / $harga) * 100, 1) : 0,
            'status' => $status,
            'status_label' => $statusLabel,
            'badge_color' => $badgeColor,
        ];
    }
}

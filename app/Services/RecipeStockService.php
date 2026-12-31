<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Ingredient;
use App\Models\IngredientLog;
use Illuminate\Support\Facades\DB;

class RecipeStockService
{
    /**
     * Validate that raw material stocks are sufficient for the given cart items.
     * $cartItems is an array of items with 'id' (menu_id) and 'qty' (order quantity).
     *
     * @param array $cartItems
     * @return array ['valid' => bool, 'errors' => array]
     */
    public function validateStockForCart(array $cartItems): array
    {
        // First sync stock & status for all menus from BOM raw materials
        $this->syncMenuStockAndStatus();

        $requiredIngredients = [];
        $errors = [];

        foreach ($cartItems as $item) {
            $menu = Menu::with('recipeItems.ingredient')->find($item['id']);
            if (!$menu) {
                continue;
            }

            $orderQty = (int) $item['qty'];

            // Check menu stock & status
            if ($menu->stok < $orderQty || $menu->status === 'habis') {
                $errors[] = "Stok menu '{$menu->nama_menu}' tidak mencukupi (tersedia: {$menu->stok} porsi).";
            }

            // Aggregate raw material requirements
            foreach ($menu->recipeItems as $recipe) {
                $ingredient = $recipe->ingredient;
                if (!$ingredient) {
                    continue;
                }

                $ingId = $ingredient->id;
                $neededTotal = (float)$recipe->jumlah_dibutuhkan * $orderQty;

                if (!isset($requiredIngredients[$ingId])) {
                    $requiredIngredients[$ingId] = [
                        'ingredient' => $ingredient,
                        'total_needed' => 0,
                    ];
                }
                $requiredIngredients[$ingId]['total_needed'] += $neededTotal;
            }
        }

        // Validate each required ingredient against current stock
        foreach ($requiredIngredients as $ingId => $data) {
            /** @var Ingredient $ingredient */
            $ingredient = $data['ingredient'];
            $needed = $data['total_needed'];
            $currentStock = (float) $ingredient->stok;

            if ($currentStock < $needed) {
                $formattedNeeded = (floor($needed) == $needed) ? number_format($needed, 0) : number_format($needed, 2);
                $formattedAvailable = (floor($currentStock) == $currentStock) ? number_format($currentStock, 0) : number_format($currentStock, 2);

                $errors[] = "Stok bahan baku '{$ingredient->nama_bahan}' tidak mencukupi. Dibutuhkan: {$formattedNeeded} {$ingredient->satuan}, Tersisa: {$formattedAvailable} {$ingredient->satuan}.";
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Deduct raw material stock for a placed order and log the changes.
     *
     * @param Order $order
     * @return void
     */
    public function deductStockForOrder(Order $order): void
    {
        $order->load(['orderItems.menu.recipeItems.ingredient']);

        foreach ($order->orderItems as $orderItem) {
            $menu = $orderItem->menu;
            if (!$menu) {
                continue;
            }

            // Deduct recipe ingredients
            foreach ($menu->recipeItems as $recipe) {
                $ingredient = $recipe->ingredient;
                if (!$ingredient) {
                    continue;
                }

                $qtyNeeded = (float) $recipe->jumlah_dibutuhkan * $orderItem->qty;
                $stokSebelum = (float) $ingredient->stok;
                $stokSesudah = max(0, $stokSebelum - $qtyNeeded);

                // Update ingredient stock
                $ingredient->update(['stok' => $stokSesudah]);

                // Record audit log
                IngredientLog::create([
                    'ingredient_id' => $ingredient->id,
                    'order_id' => $order->id,
                    'user_id' => auth()->check() ? auth()->id() : null,
                    'tipe' => 'keluar',
                    'jumlah' => $qtyNeeded,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => "Pengurangan otomatis pesanan #{$order->kode_order} ({$orderItem->qty}x {$menu->nama_menu})",
                ]);
            }
        }

        // Auto-sync menu stock and status for all menus after ingredient deduction
        $this->syncMenuStockAndStatus();
    }

    /**
     * Restore raw material stock when an order is cancelled or deleted.
     *
     * @param Order $order
     * @return void
     */
    public function restoreStockForOrder(Order $order): void
    {
        $order->load(['orderItems.menu.recipeItems.ingredient']);

        foreach ($order->orderItems as $orderItem) {
            $menu = $orderItem->menu;
            if (!$menu) {
                continue;
            }

            // Restore ingredient stock
            foreach ($menu->recipeItems as $recipe) {
                $ingredient = $recipe->ingredient;
                if (!$ingredient) {
                    continue;
                }

                $qtyNeeded = (float) $recipe->jumlah_dibutuhkan * $orderItem->qty;
                $stokSebelum = (float) $ingredient->stok;
                $stokSesudah = $stokSebelum + $qtyNeeded;

                $ingredient->update(['stok' => $stokSesudah]);

                IngredientLog::create([
                    'ingredient_id' => $ingredient->id,
                    'order_id' => $order->id,
                    'user_id' => auth()->check() ? auth()->id() : null,
                    'tipe' => 'masuk',
                    'jumlah' => $qtyNeeded,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => "Pengembalian stok dari pembatalan/penghapusan pesanan #{$order->kode_order}",
                ]);
            }
        }

        // Auto-sync menu stock and status for all menus after ingredient restoration
        $this->syncMenuStockAndStatus();
    }

    /**
     * Synchronize stok & status of one menu (or all menus) based on raw material stocks (BOM).
     *
     * @param Menu|int|null $targetMenu
     * @return void
     */
    public function syncMenuStockAndStatus($targetMenu = null): void
    {
        if ($targetMenu === null) {
            $menus = Menu::with('recipeItems.ingredient')->get();
            foreach ($menus as $m) {
                $this->syncSingleMenu($m);
            }
            return;
        }

        if (is_numeric($targetMenu)) {
            $targetMenu = Menu::with('recipeItems.ingredient')->find($targetMenu);
        }

        if ($targetMenu instanceof Menu) {
            $this->syncSingleMenu($targetMenu);
        }
    }

    private function syncSingleMenu(Menu $menu): void
    {
        $recipes = $menu->recipeItems;

        if ($recipes->isEmpty()) {
            // No BOM recipe: calculate status based on manual stok
            $status = 'tersedia';
            if ($menu->stok <= 0) {
                $status = 'habis';
            } elseif ($menu->stok <= 5) {
                $status = 'menipis';
            }
            $menu->update(['status' => $status]);
            return;
        }

        // Has BOM recipe: calculate max possible portions from raw materials
        $possiblePortions = [];
        foreach ($recipes as $item) {
            if (!$item->ingredient || $item->jumlah_dibutuhkan <= 0) {
                continue;
            }
            $maxForThisIngredient = (int) floor($item->ingredient->stok / $item->jumlah_dibutuhkan);
            $possiblePortions[] = max(0, $maxForThisIngredient);
        }

        $calculatedStock = empty($possiblePortions) ? 0 : min($possiblePortions);

        // Determine status: habis if 0, menipis if <= 5, tersedia if > 5
        $status = 'tersedia';
        if ($calculatedStock <= 0) {
            $status = 'habis';
        } elseif ($calculatedStock <= 5) {
            $status = 'menipis';
        }

        $menu->update([
            'stok' => $calculatedStock,
            'status' => $status,
        ]);
    }
}

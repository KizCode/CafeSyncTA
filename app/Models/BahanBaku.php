<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'category', 'supplier', 'unit', 'current_stock', 'minimum_stock', 'purchase_price'])]
class BahanBaku extends Model
{
    public function productRecipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }

    /**
     * Format stok saat ini otomatis (contoh: 10000 gram -> 10 kg)
     */
    public function getFormattedCurrentStockAttribute(): string
    {
        return $this->formatStock((float) $this->current_stock, $this->unit);
    }

    /**
     * Format stok minimum otomatis (contoh: 10000 gram -> 10 kg)
     */
    public function getFormattedMinimumStockAttribute(): string
    {
        return $this->formatStock((float) $this->minimum_stock, $this->unit);
    }

    /**
     * Logika konversi gram -> kg dan ml -> liter jika >= 1000
     */
    private function formatStock(float $amount, string $unit): string
    {
        $unitLower = strtolower(trim($unit));

        if ($unitLower === 'gram' && $amount >= 1000) {
            return $this->cleanNumber($amount / 1000) . ' kg';
        }

        if ($unitLower === 'ml' && $amount >= 1000) {
            return $this->cleanNumber($amount / 1000) . ' liter';
        }

        return $this->cleanNumber($amount) . ' ' . $unit;
    }

    /**
     * Merapikan angka desimal agar tidak muncul ,00 jika bulat (10,00 -> 10 | 10,50 -> 10,5)
     */
    private function cleanNumber(float $number): string
    {
        $formatted = number_format($number, 2, ',', '.');
        return rtrim(rtrim($formatted, '0'), ',');
    }
}
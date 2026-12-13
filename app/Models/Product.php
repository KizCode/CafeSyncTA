<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'sku', 'category', 'selling_price', 'hpp', 'is_active'])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'hpp' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function productRecipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }

    public function bahanBakus(): BelongsToMany
    {
        return $this->belongsToMany(BahanBaku::class, 'product_recipes')
            ->withPivot(['quantity', 'unit'])
            ->withTimestamps();
    }

    public function getProfitAttribute(): float
    {
        return (float) $this->selling_price - (float) $this->hpp;
    }

    public function getMarginPercentageAttribute(): float
    {
        if ((float) $this->selling_price <= 0) {
            return 0;
        }

        return round(($this->profit / (float) $this->selling_price) * 100, 2);
    }
}

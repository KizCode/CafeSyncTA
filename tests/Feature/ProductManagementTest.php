<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_recipe_calculates_hpp_with_kg_to_gram_conversion_and_updates_atomically(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.products.create'))->assertOk();

        $coffee = BahanBaku::create([
            'name' => 'Kopi',
            'category' => 'Bahan',
            'supplier' => 'Supplier',
            'unit' => 'kg',
            'current_stock' => 10,
            'minimum_stock' => 1,
            'purchase_price' => 80000,
        ]);

        $this->post(route('admin.products.store'), [
            'name' => 'Kopi Susu',
            'sku' => 'DR-001',
            'category' => 'Minuman',
            'selling_price' => 25000,
            'is_active' => 1,
            'recipes' => [
                ['bahan_baku_id' => $coffee->id, 'quantity' => 18, 'unit' => 'gram'],
            ],
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('sku', 'DR-001')->firstOrFail();

        $this->assertSame('1440.00', $product->hpp);
        $this->assertSame(23560.0, $product->profit);
        $this->assertSame(94.24, $product->margin_percentage);
        $this->assertDatabaseHas('product_recipes', [
            'product_id' => $product->id,
            'bahan_baku_id' => $coffee->id,
            'quantity' => 18,
            'unit' => 'gram',
        ]);

        $this->put(route('admin.products.update', $product), [
            'name' => 'Kopi Susu Besar',
            'sku' => 'DR-001',
            'category' => 'Minuman',
            'selling_price' => 30000,
            'is_active' => 1,
            'recipes' => [
                ['bahan_baku_id' => $coffee->id, 'quantity' => 10, 'unit' => 'gram'],
            ],
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('800.00', $product->hpp);
        $this->assertDatabaseCount('product_recipes', 1);
        $this->assertDatabaseHas('product_recipes', [
            'product_id' => $product->id,
            'quantity' => 10,
            'unit' => 'gram',
        ]);

        $this->get(route('admin.products.index'))->assertOk();
        $this->get(route('admin.products.edit', $product))->assertOk();
        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseCount('product_recipes', 0);
    }

    public function test_cashier_displays_active_products_and_hides_inactive_products(): void
    {
        $this->actingAs(User::factory()->create());

        Product::create([
            'name' => 'Kopi Susu',
            'sku' => 'DR-001',
            'category' => 'Minuman',
            'selling_price' => 25000,
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Menu Nonaktif',
            'sku' => 'DR-002',
            'category' => 'Minuman',
            'selling_price' => 20000,
            'is_active' => false,
        ]);

        $this->get(route('cashier.index'))
            ->assertOk()
            ->assertSee('Kasir')
            ->assertSee('Kopi Susu')
            ->assertDontSee('Menu Nonaktif')
            ->assertSee('Proses Pembayaran');
    }
}

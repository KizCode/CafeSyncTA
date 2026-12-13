<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $bahanBakus = BahanBaku::query()->orderBy('name')->get();

        return view('admin.products.create', [
            'bahanBakus' => $bahanBakus,
            'product' => null,
            'recipeRows' => [],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        DB::transaction(function () use ($validated): void {
            $product = Product::create([
                'name' => $validated['name'],
                'sku' => $validated['sku'],
                'category' => $validated['category'],
                'selling_price' => $validated['selling_price'],
                'is_active' => $validated['is_active'] ?? true,
            ]);

            $this->saveRecipesAndUpdateHpp($product, $validated['recipes'] ?? []);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $product->load('productRecipes');

        return view('admin.products.edit', [
            'bahanBakus' => BahanBaku::query()->orderBy('name')->get(),
            'product' => $product,
            'recipeRows' => $product->productRecipes->map(fn ($recipe) => [
                'bahan_baku_id' => $recipe->bahan_baku_id,
                'quantity' => $recipe->quantity,
                'unit' => $recipe->unit,
            ])->all(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product);

        DB::transaction(function () use ($validated, $product): void {
            $product->update([
                'name' => $validated['name'],
                'sku' => $validated['sku'],
                'category' => $validated['category'],
                'selling_price' => $validated['selling_price'],
                'is_active' => $validated['is_active'] ?? true,
            ]);

            $this->saveRecipesAndUpdateHpp($product, $validated['recipes'] ?? []);
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($product?->id),
            ],
            'category' => ['required', 'string', 'max:100'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'recipes' => ['nullable', 'array', 'max:100'],
            'recipes.*.bahan_baku_id' => ['required', 'integer', 'distinct', 'exists:bahan_bakus,id'],
            'recipes.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999999.999'],
            'recipes.*.unit' => ['required', Rule::in(['gram', 'ml', 'pcs'])],
        ]);
    }

    private function saveRecipesAndUpdateHpp(Product $product, array $recipes): void
    {
        $product->productRecipes()->delete();

        $ingredientIds = collect($recipes)->pluck('bahan_baku_id')->unique();
        $ingredients = BahanBaku::query()
            ->whereIn('id', $ingredientIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $hpp = 0.0;

        foreach ($recipes as $index => $recipe) {
            $ingredient = $ingredients->get((int) $recipe['bahan_baku_id']);
            if (! $ingredient) {
                throw ValidationException::withMessages([
                    "recipes.{$index}.bahan_baku_id" => 'Bahan baku yang dipilih sudah tidak tersedia.',
                ]);
            }

            $recipeUnit = $recipe['unit'];
            $purchaseUnit = strtolower(trim($ingredient->unit));

            if (! $this->unitsAreCompatible($purchaseUnit, $recipeUnit)) {
                throw ValidationException::withMessages([
                    "recipes.{$index}.unit" => "Satuan resep tidak sesuai dengan satuan pembelian {$ingredient->name}.",
                ]);
            }

            $quantity = (float) $recipe['quantity'];
            $unitPrice = (float) $ingredient->purchase_price;

            if (($purchaseUnit === 'kg' && $recipeUnit === 'gram')
                || ($purchaseUnit === 'liter' && $recipeUnit === 'ml')) {
                $unitPrice /= 1000;
            }

            $hpp += $quantity * $unitPrice;

            $product->productRecipes()->create([
                'bahan_baku_id' => $ingredient->id,
                'quantity' => $quantity,
                'unit' => $recipeUnit,
            ]);
        }

        $product->update(['hpp' => round($hpp, 2)]);
    }

    private function unitsAreCompatible(string $purchaseUnit, string $recipeUnit): bool
    {
        return $purchaseUnit === $recipeUnit
            || ($purchaseUnit === 'kg' && $recipeUnit === 'gram')
            || ($purchaseUnit === 'liter' && $recipeUnit === 'ml');
    }
}

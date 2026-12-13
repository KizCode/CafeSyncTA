<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('sku')->unique();
                $table->string('category');
                $table->decimal('selling_price', 12, 2);
                $table->decimal('hpp', 12, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        } else {
            if (! Schema::hasColumn('products', 'selling_price')) {
                if (Schema::hasColumn('products', 'price')) {
                    Schema::table('products', function (Blueprint $table) {
                        $table->renameColumn('price', 'selling_price');
                    });
                } else {
                    Schema::table('products', function (Blueprint $table) {
                        $table->decimal('selling_price', 12, 2)->default(0);
                    });
                }
            }

            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'name')) {
                    $table->string('name')->default('');
                }
                if (! Schema::hasColumn('products', 'sku')) {
                    $table->string('sku')->unique();
                }
                if (! Schema::hasColumn('products', 'category')) {
                    $table->string('category')->default('');
                }
                if (! Schema::hasColumn('products', 'hpp')) {
                    $table->decimal('hpp', 12, 2)->default(0);
                }
                if (! Schema::hasColumn('products', 'is_active')) {
                    $table->boolean('is_active')->default(true);
                }
            });

            $legacyColumns = array_values(array_filter(
                ['price', 'stock', 'sold'],
                fn (string $column) => Schema::hasColumn('products', $column)
            ));

            if ($legacyColumns !== []) {
                Schema::table('products', function (Blueprint $table) use ($legacyColumns) {
                    $table->dropColumn($legacyColumns);
                });
            }
        }

        if (! Schema::hasTable('product_recipes')) {
            Schema::create('product_recipes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->cascadeOnDelete();
                $table->decimal('quantity', 12, 3);
                $table->enum('unit', ['gram', 'ml', 'pcs']);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_recipes');

        if (Schema::hasTable('products')) {
            if (Schema::hasColumn('products', 'selling_price') && ! Schema::hasColumn('products', 'price')) {
                Schema::table('products', function (Blueprint $table) {
                    $table->renameColumn('selling_price', 'price');
                });
            }

            $columnsToDrop = array_values(array_filter(
                ['hpp', 'is_active'],
                fn (string $column) => Schema::hasColumn('products', $column)
            ));

            if ($columnsToDrop !== []) {
                Schema::table('products', function (Blueprint $table) use ($columnsToDrop) {
                    $table->dropColumn($columnsToDrop);
                });
            }

            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'stock')) {
                    $table->unsignedInteger('stock')->default(0);
                }
                if (! Schema::hasColumn('products', 'sold')) {
                    $table->unsignedInteger('sold')->default(0);
                }
            });
        }
    }
};

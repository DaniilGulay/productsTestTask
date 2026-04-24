<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductCatalogSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            'Electronics',
            'Books',
            'Home & Kitchen',
            'Sports',
            'Fashion',
            'Beauty',
            'Automotive',
            'Toys',
            'Pet Supplies',
            'Office',
        ])->map(fn (string $name) => Category::query()->firstOrCreate(['name' => $name]));

        Product::factory(300)->create([
            'category_id' => fn () => $categories->random()->id,
        ]);
    }
}

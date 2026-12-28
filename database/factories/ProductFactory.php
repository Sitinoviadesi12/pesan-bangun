<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'store_id' => Store::factory(),
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(15000, 450000),
            'unit' => fake()->randomElement(['sak', 'kg', 'm3', 'kaleng', 'dus', 'batang', 'pcs']),
            'stock_status' => Product::STOCK_AVAILABLE,
            'stock_quantity' => fake()->numberBetween(10, 100),
            'image_path' => null,
            'is_featured' => false,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_status' => Product::STOCK_OUT_OF_STOCK,
        ]);
    }
}

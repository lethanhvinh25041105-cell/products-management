<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 100000, 50000000);
        $hasSale = fake()->boolean(60); // 60% sản phẩm có sale
        $salePrice = $hasSale ? $price * fake()->randomFloat(2, 0.6, 0.9) : null;


        return [
            'name' => fake()->words(3, true) . ' ' . fake()->randomElement(['Pro', 'Max', 'Plus', 'Ultra', 'Premium']),
            'category_id' => Category::factory(),
            'price' => $price,
            'sale_price' => $salePrice,
            'images' => 'https://via.placeholder.com/400x400/4299e1/ffffff?text=' . urlencode('Product'),
            'status' => fake()->boolean(85), // 85% hiển thị
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
        return [
          'name'=>fake()->words(4,true),
          'content'=>fake()->text(),
          'image'=>fake()->imageUrl(),
          'price'=>fake()->numberBetween(10,100),
          'sale_price'=>fake()->numberBetween(0,50),
         'quantity' => fake()->randomNumber(),
          'user_id'=>fake()->numberBetween(1,10),
          'category_id'=>fake()->numberBetween(1,50),
          
        ];
    }
}

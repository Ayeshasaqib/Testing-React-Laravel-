<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'img' => $this->faker->imageUrl(),
            'brand' => $this->faker->company(),
            'title' => $this->faker->words(3, true),
            'rating' => $this->faker->randomFloat(1, 1, 5),
            'reviews' => $this->faker->numberBetween(0, 1000),
            'sellPrice' => $this->faker->randomFloat(2, 100, 5000),
            'orders' => $this->faker->numberBetween(0, 500),
            'mrp' => $this->faker->numberBetween(200, 6000),
            'discount' => $this->faker->numberBetween(0, 70),
            'category' => $this->faker->word(),
        ];
    }
}

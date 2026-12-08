<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        return ['user_id' => User::factory(), 'type' => 'Product', 'name' => fake()->words(3, true), 'detail' => fake()->sentence(), 'category' => 'Electronics', 'subcategory' => 'Cameras', 'country' => 'India', 'state' => 'Karnataka', 'city' => 'Bengaluru', 'area' => 'Indiranagar', 'price' => fake()->numberBetween(100, 50000)];
    }
}

<?php

namespace Database\Factories;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return ['name'=>fake()->words(3,true),'description'=>fake()->sentence(),'price'=>fake()->randomFloat(2,10,1000),'image'=>null,'category_id'=>Category::query()->inRandomOrder()->value('id') ?? Category::factory()];
    }
}

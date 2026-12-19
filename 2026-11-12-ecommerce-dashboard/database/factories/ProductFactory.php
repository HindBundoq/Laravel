<?php
namespace Database\Factories;
use App\Models\Product;
use App\Models\Category;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\Factory;
class ProductFactory extends Factory
{
    protected $model=Product::class;
    public function definition(): array
    {
        return [
            'name'=>fake()->words(3,true),
            'description'=>fake()->sentence(),
            'category_id'=>Category::query()->inRandomOrder()->value('id'),
            'seller_id'=>Seller::query()->inRandomOrder()->value('id'),
            'price'=>fake()->randomFloat(2,5,200),
            'stock'=>fake()->numberBetween(1,100),
        ];
    }
}

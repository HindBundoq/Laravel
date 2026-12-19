<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $hind = User::firstOrCreate(
            ['email' => 'hind@example.test'],
            ['name' => 'Hind Bundoq', 'password' => 'password123']
        );

        $hind->seller()->firstOrCreate(
            ['user_id' => $hind->id],
            ['shop_name' => 'Hind Shop']
        );

        $toys = Category::firstOrCreate(['name' => 'Toys']);
        $books = Category::firstOrCreate(['name' => 'Books']);

        $puzzle = Product::firstOrCreate(
            ['name' => 'Puzzle Set', 'category_id' => $toys->id],
            ['price' => 18.50]
        );
        $novel = Product::firstOrCreate(
            ['name' => 'Story Book', 'category_id' => $books->id],
            ['price' => 9.00]
        );

        $order = Order::firstOrCreate(
            ['user_id' => $hind->id, 'status' => 'pending']
        );
        $order->products()->syncWithoutDetaching([
            $puzzle->id => ['quantity' => 2, 'unit_price' => $puzzle->price],
            $novel->id => ['quantity' => 1, 'unit_price' => $novel->price],
        ]);
    }
}

<?php
namespace Database\Seeders;
use App\Models\{User,Seller,Category,Product,Order};
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $hind=User::firstOrCreate(
            ['email'=>'hind@example.test'],
            ['name'=>'Hind Bundoq','password'=>'password123']
        );
        $users=collect([$hind]);
        for ($i=0;$i<12;$i++) {
            $users->push(User::factory()->create());
        }
        foreach ($users->take(5) as $user) {
            Seller::firstOrCreate(['user_id'=>$user->id],['shop_name'=>fake()->company()]);
        }
        foreach (['Toys','Books','Electronics','Accessories','Home'] as $name) {
            Category::firstOrCreate(['name'=>$name]);
        }
        Product::factory()->count(30)->create();
        $products=Product::all();
        for ($i=0;$i<18;$i++) {
            $order=Order::create([
                'user_id'=>$users->random()->id,
                'status'=>fake()->randomElement(['pending','processing','completed','cancelled']),
            ]);
            $orderItems=[];
            foreach ($products->random(fake()->numberBetween(1,4)) as $product) {
                $orderItems[$product->id]=[
                    'quantity'=>fake()->numberBetween(1,4),
                    'unit_price'=>$product->price,
                ];
            }
            $order->products()->attach($orderItems);
        }
    }
}

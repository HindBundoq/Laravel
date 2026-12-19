<?php
namespace App\Http\Controllers;
use App\Models\{User,Seller,Category,Product,Order};
class DashboardController extends Controller
{
    public function index()
    {
        $stats=[
            'Users'=>User::count(),'Sellers'=>Seller::count(),
            'Categories'=>Category::count(),'Products'=>Product::count(),
            'Orders'=>Order::count(),
        ];
        $recentOrders=Order::with(['user','products'])->latest()->take(8)->get();
        $revenue=Order::where('status','completed')->with('products')->get()->sum(fn($order)=>$order->total);
        return view('dashboard', compact('stats','recentOrders','revenue'));
    }
}

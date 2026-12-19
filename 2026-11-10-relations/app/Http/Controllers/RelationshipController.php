<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class RelationshipController extends Controller
{
    public function index()
    {
        $users = User::with('seller')->get();
        $categories = Category::with('products')->get();
        $orders = Order::with('products')->get();

        return view('relationships.index', compact('users', 'categories', 'orders'));
    }
}

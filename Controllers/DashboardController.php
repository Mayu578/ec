<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class DashboardController extends Controller
{
    public function orders()
    {
        $userId = Auth::user()->id;
        $orders = Order::with('orderItems.product')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }


   
    public function dashboard()
    {
        // All products（最新3件）
        $allProducts = Product::latest()->take(7)->get();

        // Furniture
        $furnitureProducts = Product::whereHas('section', function ($q) {
            $q->where('category', 'furniture');
        })->latest()->take(7)->get();

        // Lifestyle
        $lifestyleProducts = Product::whereHas('section', function ($q) {
            $q->where('category', 'lifestyle');
        })->latest()->take(7)->get();

        return view('dashboard', compact(
            'allProducts',
            'furnitureProducts',
            'lifestyleProducts'
        ));
    }
}



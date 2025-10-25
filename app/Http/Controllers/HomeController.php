<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->limit(6)->get();
        $productCount = Product::count();
        $categoryCount = Category::count();
        $totalStock = Product::sum('stock');

        return view('welcome', compact('products', 'productCount', 'categoryCount', 'totalStock'));
    }
}

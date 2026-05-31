<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $featured   = Product::active()->with('category')->latest()->take(8)->get();
        $sale       = Product::active()->whereNotNull('sale_price')->with('category')->take(8)->get();

        return view('home', compact('categories', 'featured', 'sale'));
    }
}

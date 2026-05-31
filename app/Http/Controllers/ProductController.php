<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query      = Product::active()->with('category');
        $categories = Category::where('is_active', true)->get();

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        $brands   = Product::active()->distinct()->orderBy('brand')->pluck('brand')->filter();

        return view('products.index', compact('products', 'categories', 'brands'));
    }

    public function show(string $slug)
    {
        $product = Product::active()->where('slug', $slug)->with('category')->firstOrFail();
        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();

        return view('products.show', compact('product', 'related'));
    }

    /**
     * PostgreSQL Full Text Search.
     * Dùng tsvector (GIN index) với to_tsquery('simple', ...) để hỗ trợ tiếng Việt không dấu.
     */
    public function search(Request $request)
    {
        $term = $request->input('q', '');

        if (blank($term)) {
            return redirect()->route('products.index');
        }

        $products = Product::active()
            ->search($term)
            ->with('category')
            ->paginate(12)
            ->withQueryString();

        return view('products.search', compact('products', 'term'));
    }
}

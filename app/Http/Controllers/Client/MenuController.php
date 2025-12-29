<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('active', true)
            ->withCount('products')
            ->get();

        $query = Product::with('category')->where('available', true);

        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);

        return view('client.menu', compact('categories', 'products'));
    }

    public function show(Product $product)
    {
        return view('client.product-detail', compact('product'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Welcome / landing page
    public function welcome()
    {
        return view('welcome');
    }

    // Main shop page (products and categories)
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $products = Product::with('category')->where('stock', '>', 0)->limit(8)->get();
        $newProducts = Product::latest()->take(4)->get();

        return view('home', compact('categories', 'products', 'newProducts'));
    }
}
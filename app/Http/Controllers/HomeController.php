<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $query = Product::latest();
        if (request('category')) {
            $query->where('category_id', request('category'));
        }
        $products = $query->take(12)->get();
        $categories = Category::all();
        return view('home', compact('products', 'categories'));
    }
}

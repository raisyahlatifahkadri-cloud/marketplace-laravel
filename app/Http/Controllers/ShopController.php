<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $category_id = $request->category_id;

        $products = Product::query();

        if ($keyword) {

            $products->where(
                'nama_produk',
                'like',
                '%'.$keyword.'%'
            );

        }

        if ($category_id) {

            $products->where(
                'category_id',
                $category_id
            );

        }

        $products = $products->get();

        $categories = Category::all();

        return view(
            'shop.index',
            compact(
                'products',
                'categories',
                'keyword',
                'category_id'
            )
        );
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view(
            'shop.show',
            compact('product')
        );
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $path = null;

        if ($request->hasFile('gambar')) {

            $path = $request->file('gambar')
                            ->store('products', 'public');

        }

        Product::create([

            'user_id' => auth()->id(),

            'category_id' => $request->category_id,

            'nama_produk' => $request->nama_produk,

            'harga' => $request->harga,

            'stok' => $request->stok,

            'deskripsi' => $request->deskripsi,

            'gambar' => $path

        ]);

        return redirect()
        ->route('products.index')
        ->with('success','Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        // jika user memilih gambar baru
        if ($request->hasFile('image')) {

            // hapus gambar lama
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // upload gambar baru
            $image = $request->file('image')
                            ->store('products', 'public');

        } else {

            // gunakan gambar lama
            $image = $product->image;
        }


        $product->update([

            'category_id' => $request->category_id,

            'nama_produk' => $request->nama_produk,

            'harga' => $request->harga,

            'stok' => $request->stok,

            'deskripsi' => $request->deskripsi,

            'image' => $image

        ]);

        return redirect()
                ->route('products.index')
                ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->route('products.index');
    }
}


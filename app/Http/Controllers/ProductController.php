<?php

namespace App\Http\Controllers;

use App\Models\Product;
// use GuzzleHttp\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show'])
        ];
    }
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
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Product::create([
            'title' => $request->title,
            'content' => $request->content,
            'price' => $request->price,
            'img' => $request->file('img') ? $request->file('img')->store('images', 'public') : 'media/mountain.jpg',
            'user_id' => Auth::user()->id
        ]);
        return redirect(route('products_index'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('products.detail', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $product->update([
            'title' => $request->title,
            'content' => $request->content,
            'price' => $request->price,
            'img' => $request->file('img') ? $request->file('img')->store('images', 'public') : 'media/mountain.jpg'
        ]);
        return redirect(route('products_index', compact('product')));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect(route('products_index'));
    }
}

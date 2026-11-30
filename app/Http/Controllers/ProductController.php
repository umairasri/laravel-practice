<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        return view('products.index', [
            'products' => Product::where('user_id', $request->user()->id)->get(),
        ]);
    }
    public function create()
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        Product::create($data);

        return redirect('/products')->with('success', 'Product saved.');
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        return view('products.edit', ['product' => $product]);
    }

    public function update(StoreProductRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $product->update($request->validated());

        return redirect('/products')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();

        return redirect('/products')->with('success', 'Product deleted.');
    }
}
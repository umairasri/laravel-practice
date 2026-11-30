@extends('layouts.app')

@section('title', 'Edit product')

@section('content')
    <h1>Edit Product</h1>

    <form method="POST" action="/products/{{ $product->id }}">
        @csrf
        @method('PUT')

        <div>
            <label>Name
                <input type="text" name="name" value="{{ old('name', $product->name) }}">
            </label>
            @error('name')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Price
                <input type="text" name="price" value="{{ old('price', $product->price) }}">
            </label>
            @error('price')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Stock
                <input type="text" name="stock" value="{{ old('stock', $product->stock) }}">
            </label>
            @error('stock')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Save</button>
    </form>
@endsection
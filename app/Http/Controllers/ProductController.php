<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Products::all();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
        ]);

        Products::create($validated);

        return redirect()->route('products.index');
    }

    public function show($id)
    {
        $product = Products::find($id);

        return view('products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Products::find($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Products::find($id);

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
        ]);

        return redirect('/products');
    }

    public function destroy(Products $product)
    {
        $product->delete();

        return redirect()->route('products.index');
    }
}

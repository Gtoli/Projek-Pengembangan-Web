<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show the dashboard with all products
    public function index()
    {
        $products = Product::all(); 
        return view('dashboard', compact('books'));
    }

    // Save the new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'sku' => 'required|unique:products',
            'stock' => 'required|integer',
            'category' => 'required',
        ]);

        Product::create($validated);

        return redirect()->back()->with('success', 'Product added successfully!');
    }
}
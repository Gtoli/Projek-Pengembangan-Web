<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book; // This tells the controller to use your Book model

class InventoryController extends Controller
{
   public function index()
{
   $books = \App\Models\Book::all(); // Pakai Model lagi
    return view('dashboard', compact('books'));
}

public function store(Request $request)
{
    // Validasi data yang masuk
    $request->validate([
        'name' => 'required',
        'author' => 'required',
    ]);

    $book = new Book();
    $book->title = $request->name; // 'name' datang dari input title di form
    $book->author = $request->author; // Ambil dari input 'author', bukan hardcoded "Admin"
    $book->save();

    return redirect()->back()->with('success', 'Item added to WMS!');
}
    
}
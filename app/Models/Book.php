<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model // Gunakan Huruf Kapital B
{
    use HasFactory;

    // Tambahkan ini agar Laravel tahu tabel mana yang dipakai
    protected $table = 'books';

    // Tambahkan ini agar kolom bisa diisi datanya
    protected $fillable = ['title', 'author'];
}
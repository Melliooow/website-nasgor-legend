<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return "Halaman Products";
    }

    public function show($slug)
    {
        return "Kategori Produk: $slug";
    }
}

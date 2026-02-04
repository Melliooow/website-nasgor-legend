<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return "Halaman News";
    }

    public function show($slug)
    {
        return "Detail News: $slug";
    }
}

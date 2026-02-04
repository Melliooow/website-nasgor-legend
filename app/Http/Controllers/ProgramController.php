<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        return "Halaman Program";
    }

    public function show($slug)
    {
        return "Program: $slug";
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return "Halaman Contact Us";
    }

    public function store(Request $request)
    {
        return "Data Contact berhasil dikirim";
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::all(); // ambil data product

        return view('dashboard', compact('products'));
    }
}
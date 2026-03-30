<?php

namespace App\Http\Controllers;

use App\Models\Product;


class LandingController extends Controller
{


    public function home()
    {
        $products = Product::latest()->take(6)->get();

        return view('landing.home', compact('products'));
    }

    public function products()
    {
        $products = Product::all();
        return view('landing.products', compact('products'));
    }

    public function show(Product $product)
    {
        return view('landing.show', compact('product'));
    }

    public function about()
    {
        return view('landing.about');
    }

    public function testimonials()
    {
        return view('landing.testimonials');
    }
}
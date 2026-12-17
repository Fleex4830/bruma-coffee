<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function index(){
        $products = Product::where('is_active',true)
        ->where('stock', '>',0)
        ->with(['category','brand','region'])
        ->latest()
        ->get();

        return view('products.index', compact('products'));
    }
}

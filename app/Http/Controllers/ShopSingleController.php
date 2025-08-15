<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ShopSingleController extends Controller
{
    public function index($id)
    {
        $product = Product::findOrFail($id);
        return view('shop-single', compact('product'));
    }
}

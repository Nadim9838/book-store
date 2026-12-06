<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showProducts() {
        return "<h1>Shoe | 499</h1>";
    }

    public function showProduct(string $id = null) {
        // return "<h1>Product Id: $id</h1>";
        return view('product', compact('id'));
    }
}

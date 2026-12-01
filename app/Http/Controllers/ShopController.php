<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $products = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 10.99],
            ['id' => 2, 'name' => 'Product 2', 'price' => 19.99],
            ['id' => 3, 'name' => 'Product 3', 'price' => 5.99],
        ];

        return view('shop.index', compact('products'));
    }

    public function purchase()
    {
        return view('shop.purchase');
    }
}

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
            ['id' => 4, 'name' => 'Product 4', 'price' => 10.99],
            ['id' => 5, 'name' => 'Product 5', 'price' => 19.99],
            ['id' => 6, 'name' => 'Product 6', 'price' => 5.99],
            ['id' => 7, 'name' => 'Product 7', 'price' => 10.99],
            ['id' => 8, 'name' => 'Product 8', 'price' => 19.99],
            ['id' => 9, 'name' => 'Product 9', 'price' => 5.99]
        ];

        return view('shop.index', compact('products'));
    }

    public function purchase()
    {
        // tijdelijk: de betaalpagina is er nog niet, dus meteen door naar payment success
        return redirect()->route('payment.success');
    }
}

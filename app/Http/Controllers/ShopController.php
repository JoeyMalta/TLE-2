<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::where('type', 'dier');

        // zoeken op naam
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // sorteren, standaard goedkoopste eerst
        if ($request->sort === 'price_desc') {
            $query->orderByDesc('price');
        } elseif ($request->sort === 'name') {
            $query->orderBy('name');
        } else {
            $query->orderBy('price');
        }

        $items = $query->get();

        return view('shop.index', compact('items'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;

class ShopController extends Controller
{
    //
    public function index(Request $request)
    {
        $shops = Shop::whereNull('deleted_at')->OrderBy('prefecture_id')->get();
        return view('shop.index', compact('shops'));
    }
}

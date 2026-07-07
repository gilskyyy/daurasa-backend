<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;

class ShopController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:shops,user_id',
            'nama_toko' => 'required|string'
        ]);

        $shop = Shop::create([
            'user_id' => $request->user_id,
            'nama_toko' => $request->nama_toko
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Shop created successfully',
            'shop' => $shop
        ], 201);
    }
}

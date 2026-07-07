<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Menu;

class MenuController extends Controller
{
    // Helper: Konversi menu ke array + sertakan base64 image
    private function menuToArray($menu)
    {
        $data = $menu->toArray();
        $data['image_base64'] = null;

        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            $fileContent = Storage::disk('public')->get($menu->image);
            $mimeType = Storage::disk('public')->mimeType($menu->image);
            $data['image_base64'] = 'data:' . $mimeType . ';base64,' . base64_encode($fileContent);
        }

        return $data;
    }

    // GET: Ambil semua menu dari semua toko (untuk home screen customer)
    public function index()
    {
        $menus = Menu::with('shop')->get();

        return response()->json([
            'status' => 'success',
            'menus' => $menus->map(fn($m) => $this->menuToArray($m))
        ], 200);
    }

    // POST: Tambah menu baru
    public function create(Request $request)
    {
        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'nama_makanan' => 'required|string',
            'deskripsi' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        $menu = Menu::create([
            'shop_id' => $request->shop_id,
            'nama_makanan' => $request->nama_makanan,
            'deskripsi' => $request->deskripsi,
            'image' => $imagePath
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Menu created successfully',
            'menu' => $this->menuToArray($menu)
        ], 201);
    }

    // GET: Ambil semua menu milik toko tertentu
    public function getByShop($shopId)
    {
        $menus = Menu::where('shop_id', $shopId)->get();

        return response()->json([
            'status' => 'success',
            'menus' => $menus->map(fn($m) => $this->menuToArray($m))
        ], 200);
    }

    // PUT/POST: Update menu yang sudah ada
    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json([
                'status' => 'error',
                'message' => 'Menu not found'
            ], 404);
        }

        $request->validate([
            'nama_makanan' => 'sometimes|required|string',
            'deskripsi' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->has('nama_makanan')) {
            $menu->nama_makanan = $request->nama_makanan;
        }
        if ($request->has('deskripsi')) {
            $menu->deskripsi = $request->deskripsi;
        }

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $menu->image = $request->file('image')->store('menus', 'public');
        }

        $menu->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Menu updated successfully',
            'menu' => $this->menuToArray($menu)
        ], 200);
    }

    // DELETE: Hapus menu
    public function destroy($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json([
                'status' => 'error',
                'message' => 'Menu not found'
            ], 404);
        }

        // Hapus gambar dari storage
        if ($menu->image) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Menu deleted successfully'
        ], 200);
    }
}

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\MenuController;

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Shop
Route::post('/shops', [ShopController::class, 'create']);

Route::get('/image', function (Request $request) {
    $path = $request->query('path');
    if (!$path || !Storage::disk('public')->exists($path)) {
        return response()->json(['error' => 'Image not found'], 404);
    }
    $fullPath = Storage::disk('public')->path($path);
    $type = Storage::disk('public')->mimeType($path);
    $size = filesize($fullPath);
    
    // Bersihkan semua output buffer agar tidak ada spasi/karakter tak kasat mata yang merusak (membuat glitch) gambar
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    
    header('Content-Type: ' . $type);
    header('Content-Length: ' . $size);
    readfile($fullPath);
    exit;
});

// Menu
Route::get('/menus', [MenuController::class, 'index']);
Route::post('/menus', [MenuController::class, 'create']);
Route::get('/shops/{shopId}/menus', [MenuController::class, 'getByShop']);
Route::post('/menus/{id}', [MenuController::class, 'update']);
Route::delete('/menus/{id}', [MenuController::class, 'destroy']);

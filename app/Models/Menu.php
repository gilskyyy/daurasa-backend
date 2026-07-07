<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['shop_id', 'nama_makanan', 'deskripsi', 'image'];

    public function shop() {
        return $this->belongsTo(Shop::class);
    }
}

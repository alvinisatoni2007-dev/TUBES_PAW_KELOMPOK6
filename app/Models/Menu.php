<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';
    public const KATEGORI = [
        'Kopi - Americano Series', 'Kopi - MAT Series', 'Kopi - Klasik', 'Kopi - Khas WanMoein',
        'Bukan Kopi - Susu', 'Bukan Kopi - Milkshake', 'Bukan Kopi - Teh', 'Bukan Kopi - Mocktail',
        'Makanan - Ropang', 'Makanan - Camilan', 'Makanan - Nasi', 'Makanan - Mie',
    ];

    protected $fillable = ['nama', 'harga_jual', 'aktif', 'kategori'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function bahans()
    {
        return $this->belongsToMany(BahanBaku::class, 'menu_bahan', 'menu_id', 'bahan_baku_id')->withPivot('jumlah');
    }
}

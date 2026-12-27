<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Services\HppService;
use App\Support\Pesan;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request, HppService $hpp)
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']], Pesan::umum(), Pesan::atribut());

        $menus = Menu::with('bahans')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->input('q').'%'))
            ->orderBy('nama')->get();

        return response()->json(['data' => $menus->map(fn (Menu $m) => $this->bentuk($m, $hpp))]);
    }

    public function show(Menu $menu, HppService $hpp)
    {
        return response()->json(['data' => $this->bentuk($menu->load('bahans'), $hpp)]);
    }

    private function bentuk(Menu $m, HppService $hpp): array
    {
        return [
            'id' => $m->id,
            'nama' => $m->nama,
            'harga_jual' => (float) $m->harga_jual,
            'hpp' => $hpp->hppMenu($m),
            'aktif' => $m->aktif,
            'resep' => $m->bahans->map(fn ($b) => [
                'bahan' => $b->nama, 'jumlah' => (float) $b->pivot->jumlah, 'satuan' => $b->satuan,
            ]),
        ];
    }
}

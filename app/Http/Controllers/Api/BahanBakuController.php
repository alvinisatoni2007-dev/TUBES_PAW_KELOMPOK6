<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Support\Pesan;
use Illuminate\Http\Request;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']], Pesan::umum(), Pesan::atribut());

        $bahans = BahanBaku::query()
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->input('q').'%'))
            ->when($request->boolean('menipis'), fn ($q) => $q->menipis())
            ->orderBy('nama')->get();

        return response()->json(['data' => $bahans->map(fn (BahanBaku $b) => $this->bentuk($b, $request))]);
    }

    public function show(Request $request, BahanBaku $bahanBaku)
    {
        return response()->json(['data' => $this->bentuk($bahanBaku, $request)]);
    }

    private function bentuk(BahanBaku $b, Request $request): array
    {
        $data = [
            'id' => $b->id,
            'nama' => $b->nama,
            'satuan' => $b->satuan,
            'stok' => (float) $b->stok,
            'stok_minimum' => (float) $b->stok_minimum,
        ];

        // harga beli hanya untuk Pemilik, sama seperti di halaman web
        if ($request->user()->isOwner()) {
            $data['harga_beli'] = (float) $b->harga_beli;
        }

        return $data;
    }
}

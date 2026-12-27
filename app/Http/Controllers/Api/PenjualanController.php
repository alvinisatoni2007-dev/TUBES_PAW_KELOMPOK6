<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Support\Pesan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['status' => ['nullable', 'in:diproses,selesai,batal']], Pesan::umum(), Pesan::atribut());

        $penjualans = Penjualan::with('kasir')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderByDesc('tanggal')->orderByDesc('id')->paginate(15)->withQueryString()
            ->through(fn (Penjualan $p) => $this->bentuk($p));

        return response()->json($penjualans);
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('items.menu', 'kasir');

        return response()->json(['data' => $this->bentuk($penjualan) + [
            'items' => $penjualan->items->map(fn ($i) => [
                'menu' => $i->menu->nama, 'qty' => $i->qty, 'harga_satuan' => (float) $i->harga_satuan,
            ]),
        ]]);
    }

    private function bentuk(Penjualan $p): array
    {
        return [
            'id' => $p->id,
            'kode' => $p->kode,
            'tanggal' => $p->tanggal->toDateString(),
            'kasir' => $p->kasir->name,
            'total' => (float) $p->total,
            'status' => $p->status,
        ];
    }
}

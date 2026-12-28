<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PembelianBahan;
use App\Support\Pesan;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    /** GET /api/pembelian (opsional: ?bahan_baku_id=1) */
    public function index(Request $request)
    {
        $request->validate(
            ['bahan_baku_id' => ['nullable', 'integer', 'exists:bahan_bakus,id']],
            Pesan::umum(),
            Pesan::atribut()
        );

        $data = PembelianBahan::with('bahanBaku')
            ->when($request->filled('bahan_baku_id'), fn ($q) => $q->where('bahan_baku_id', $request->input('bahan_baku_id')))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(15)->withQueryString()
            ->through(fn (PembelianBahan $p) => $this->bentuk($p));

        return response()->json($data);
    }

    /** GET /api/pembelian/{pembelian} */
    public function show(PembelianBahan $pembelian)
    {
        return response()->json(['data' => $this->bentuk($pembelian->load('bahanBaku'))]);
    }

    /** Hanya kolom ini yang dikirim sebagai JSON. */
    private function bentuk(PembelianBahan $p): array
    {
        return [
            'id' => $p->id,
            'tanggal' => $p->tanggal->toDateString(),
            'bahan' => $p->bahanBaku->nama,
            'satuan' => $p->bahanBaku->satuan,
            'qty' => (float) $p->qty,
            'harga_satuan' => (float) $p->harga_satuan,
            'total' => round((float) $p->qty * (float) $p->harga_satuan, 2),
        ];
    }
}

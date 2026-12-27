<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\HppService;
use App\Services\LaporanService;
use App\Support\Pesan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function penjualan(Request $request, LaporanService $laporan)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ], Pesan::umum(), Pesan::atribut());

        $dari = $request->input('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: now()->toDateString();

        return response()->json(['dari' => $dari, 'sampai' => $sampai, 'data' => $laporan->ringkasan($dari, $sampai)]);
    }

    public function hpp(HppService $hpp)
    {
        return response()->json(['biaya_tetap' => $hpp->totalBiayaTetap(), 'data' => $hpp->ringkasan()]);
    }
}
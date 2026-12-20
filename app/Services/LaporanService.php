<?php

namespace App\Services;

use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;

/**
 * Ringkasan keuangan untuk dashboard dan laporan penjualan.
 * Hanya transaksi berstatus "selesai" yang dihitung.
 * Omzet dan modal diambil dari SNAPSHOT di penjualan_items (harga_satuan, hpp_satuan),
 * jadi angka lama tidak ikut berubah saat harga bahan naik.
 */
class LaporanService
{
    public function ringkasan(string $dari, string $sampai): array
    {
        $row = DB::table('penjualan_items')
            ->join('penjualans', 'penjualans.id', '=', 'penjualan_items.penjualan_id')
            ->where('penjualans.status', Penjualan::SELESAI)
            ->whereDate('penjualans.tanggal', '>=', $dari)
            ->whereDate('penjualans.tanggal', '<=', $sampai)
            ->selectRaw('COALESCE(SUM(penjualan_items.qty * penjualan_items.harga_satuan), 0) as omzet')
            ->selectRaw('COALESCE(SUM(penjualan_items.qty * penjualan_items.hpp_satuan), 0) as modal')
            ->selectRaw('COALESCE(SUM(penjualan_items.qty), 0) as item')
            ->selectRaw('COUNT(DISTINCT penjualans.id) as transaksi')
            ->first();

        $omzet = (float) $row->omzet;
        $modal = (float) $row->modal;

        return [
            'omzet' => $omzet,
            'modal' => $modal,
            'laba' => $omzet - $modal,   // laba kotor
            'item' => (int) $row->item,
            'transaksi' => (int) $row->transaksi,
        ];
    }
}
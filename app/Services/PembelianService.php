<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\HargaBahanLog;
use App\Models\PembelianBahan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembelianService
{
    /**
     * Catat belanja bahan: tambah stok, dan jika harga berubah -> update harga terbaru + simpan log.
     * Karena HPP dihitung dari harga_beli terbaru, HPP & BEP otomatis ikut berubah.
     */
    public function catat(User $user, int $bahanId, float $qty, float $hargaSatuan, string $tanggal): PembelianBahan
    {
        return DB::transaction(function () use ($user, $bahanId, $qty, $hargaSatuan, $tanggal) {
            $bahan = BahanBaku::lockForUpdate()->findOrFail($bahanId);

            $pembelian = PembelianBahan::create([
                'bahan_baku_id' => $bahan->id,
                'user_id' => $user->id,
                'tanggal' => $tanggal,
                'qty' => $qty,
                'harga_satuan' => $hargaSatuan,
            ]);

            if (round((float) $bahan->harga_beli, 2) !== round($hargaSatuan, 2)) {
                HargaBahanLog::create([
                    'bahan_baku_id' => $bahan->id,
                    'harga_lama' => $bahan->harga_beli,
                    'harga_baru' => $hargaSatuan,
                    'user_id' => $user->id,
                ]);
                $bahan->harga_beli = $hargaSatuan;
            }

            $bahan->stok = (float) $bahan->stok + $qty;
            $bahan->save();

            return $pembelian;
        });
    }

    /** Ubah catatan belanja: stok disesuaikan sebesar selisih jumlah. */
    public function ubah(User $user, PembelianBahan $pembelian, float $qty, float $hargaSatuan, string $tanggal): void
    {
        DB::transaction(function () use ($user, $pembelian, $qty, $hargaSatuan, $tanggal) {
            $bahan = BahanBaku::lockForUpdate()->findOrFail($pembelian->bahan_baku_id);
            $penentu = $this->penentuHarga($bahan, $pembelian);

            $this->sesuaikanStok($bahan, $qty - (float) $pembelian->qty);
            $pembelian->update(['tanggal' => $tanggal, 'qty' => $qty, 'harga_satuan' => $hargaSatuan]);

            if ($penentu) {
                $this->gantiHarga($user, $bahan, $hargaSatuan);
            }
            $bahan->save();
        });
    }

    /** Hapus catatan belanja: stok dikurangi, harga kembali ke harga sebelumnya bila perlu. */
    public function hapus(User $user, PembelianBahan $pembelian): void
    {
        DB::transaction(function () use ($user, $pembelian) {
            $bahan = BahanBaku::lockForUpdate()->findOrFail($pembelian->bahan_baku_id);
            $penentu = $this->penentuHarga($bahan, $pembelian);

            $this->sesuaikanStok($bahan, -(float) $pembelian->qty);
            $pembelian->delete();

            if ($penentu) {
                // harga dari belanja sebelumnya; jika tidak ada, harga sebelum belanja ini dicatat
                $harga = PembelianBahan::where('bahan_baku_id', $bahan->id)->latest('id')->value('harga_satuan')
                    ?? HargaBahanLog::where('bahan_baku_id', $bahan->id)
                        ->where('created_at', '>=', $pembelian->created_at)->oldest('id')->value('harga_lama');

                if ($harga !== null) {
                    $this->gantiHarga($user, $bahan, (float) $harga);
                }
            }
            $bahan->save();
        });
    }

    /** true jika harga bahan saat ini berasal dari catatan belanja ini (catatan terakhir). */
    private function penentuHarga(BahanBaku $bahan, PembelianBahan $pembelian): bool
    {
        return (int) PembelianBahan::where('bahan_baku_id', $bahan->id)->max('id') === (int) $pembelian->id
            && round((float) $bahan->harga_beli, 2) === round((float) $pembelian->harga_satuan, 2);
    }

    private function sesuaikanStok(BahanBaku $bahan, float $selisih): void
    {
        $baru = round((float) $bahan->stok + $selisih, 2);

        if ($baru < 0) {
            throw ValidationException::withMessages([
                'qty' => "Stok {$bahan->nama} sudah terpakai, tidak cukup untuk dikurangi.",
            ]);
        }

        $bahan->stok = $baru;
    }

    private function gantiHarga(User $user, BahanBaku $bahan, float $harga): void
    {
        if (round((float) $bahan->harga_beli, 2) === round($harga, 2)) {
            return;
        }

        HargaBahanLog::create([
            'bahan_baku_id' => $bahan->id,
            'harga_lama' => $bahan->harga_beli,
            'harga_baru' => $harga,
            'user_id' => $user->id,
        ]);
        $bahan->harga_beli = $harga;
    }
}

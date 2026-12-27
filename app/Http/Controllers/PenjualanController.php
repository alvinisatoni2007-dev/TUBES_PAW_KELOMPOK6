<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Penjualan;
use App\Services\PenjualanService;
use App\Support\Pesan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:diproses,selesai,batal'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'urut' => ['nullable', 'in:tanggal,total,kode'],
            'arah' => ['nullable', 'in:asc,desc'],
        ], Pesan::umum(), Pesan::atribut());

        $query = Penjualan::with('kasir')->withCount('items');

        if ($request->filled('q')) {
            $query->where('kode', 'like', '%'.$request->input('q').'%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->input('dari'));
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->input('sampai'));
        }

        $urut = $request->input('urut', 'tanggal');
        $arah = $request->input('arah') === 'asc' ? 'asc' : 'desc';

        return view('penjualan.index', [
            'penjualans' => $query->orderBy($urut, $arah)->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('penjualan.create', [
            'menus' => Menu::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, PenjualanService $service)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], Pesan::umum(), Pesan::atribut());

        $items = $this->susunItem($data['qty'], Menu::where('aktif', true)->pluck('id')->all());

        $penjualan = $service->buat($request->user(), $data['tanggal'], $items);

        return redirect()->route('penjualan.show', $penjualan)
            ->with('status', 'Transaksi '.$penjualan->kode.' tersimpan dengan status diproses.');
    }

    public function show(Penjualan $penjualan)
    {
        return view('penjualan.show', [
            'penjualan' => $penjualan->load('items.menu', 'kasir'),
        ]);
    }

    public function edit(Penjualan $penjualan)
    {
        if ($penjualan->status !== Penjualan::DIPROSES) {
            return redirect()->route('penjualan.show', $penjualan)
                ->with('error', 'Hanya transaksi berstatus diproses yang bisa diedit.');
        }

        $dipakai = $penjualan->items()->pluck('menu_id');

        return view('penjualan.create', [
            'penjualan' => $penjualan->load('items'),
            // menu yang sudah nonaktif tetap tampil kalau ada di transaksi ini
            'menus' => Menu::where('aktif', true)->orWhereIn('id', $dipakai)->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Penjualan $penjualan, PenjualanService $service)
    {
        $data = $request->validate([
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], Pesan::umum(), Pesan::atribut());

        $boleh = Menu::where('aktif', true)->pluck('id')->merge($penjualan->items()->pluck('menu_id'))->all();
        $service->ubah($penjualan, $this->susunItem($data['qty'], $boleh));

        return redirect()->route('penjualan.show', $penjualan)
            ->with('status', 'Transaksi '.$penjualan->kode.' diperbarui.');
    }

    public function destroy(Penjualan $penjualan)
    {
        // hanya transaksi batal yang boleh dihapus: stoknya sudah dikembalikan dan tidak masuk laporan
        if ($penjualan->status !== Penjualan::BATAL) {
            return back()->with('error', 'Hanya transaksi berstatus batal yang bisa dihapus.');
        }

        $kode = $penjualan->kode;
        $penjualan->delete(); // item ikut terhapus (cascade)

        return redirect()->route('penjualan.index')->with('status', 'Transaksi '.$kode.' dihapus.');
    }

    public function ubahStatus(Request $request, Penjualan $penjualan, PenjualanService $service)
    {
        $request->validate(['status' => ['required', 'in:selesai,batal']], Pesan::umum(), Pesan::atribut());

        if ($penjualan->status === Penjualan::SELESAI && ! $request->user()->isOwner()) {
            abort(403, 'Hanya Pemilik yang boleh membatalkan transaksi yang sudah selesai.');
        }

        $service->ubahStatus($penjualan, $request->input('status'));

        return back()->with('status', 'Status transaksi '.$penjualan->kode.' menjadi '.$request->input('status').'.');
    }

    /** Ubah input qty[menu_id] => jumlah menjadi daftar item; jumlah 0 diabaikan. */
    private function susunItem(array $qty, array $menuBoleh): array
    {
        $items = [];
        foreach ($qty as $menuId => $jumlah) {
            if ((int) $jumlah > 0 && in_array((int) $menuId, $menuBoleh, true)) {
                $items[] = ['menu_id' => (int) $menuId, 'qty' => (int) $jumlah];
            }
        }

        return $items;
    }
}

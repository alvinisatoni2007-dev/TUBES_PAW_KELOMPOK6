<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\BiayaTetap;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo (password: password)
        User::updateOrCreate(['email' => 'pemilik@wanmoein.test'], [
            'name' => 'Pemilik WanMoein', 'password' => 'password', 'role' => User::OWNER,
        ]);
        User::updateOrCreate(['email' => 'staf@wanmoein.test'], [
            'name' => 'Staf Kasir', 'password' => 'password', 'role' => User::STAFF,
        ]);

        // Bahan baku: nama => [satuan, harga beli per 1 satuan, stok, stok minimum]
        $bahanData = [
            'Biji kopi' => ['gram', 200, 6000, 1000],
            'Susu cair' => ['ml', 20, 30000, 5000],
            'Krimer kental manis' => ['ml', 30, 5000, 1000],
            'Gula aren' => ['ml', 30, 4000, 800],
            'Sirup gula' => ['ml', 25, 5000, 1000],
            'Sirup perisa' => ['ml', 60, 2500, 500],
            'Es batu' => ['gram', 5, 60000, 10000],
            'Cup plastik' => ['pcs', 700, 600, 100],
            'Cup kertas' => ['pcs', 900, 200, 40],
            'Sedotan' => ['pcs', 100, 800, 150],
            'Bubuk cokelat' => ['gram', 150, 4000, 800],
            'Bubuk matcha' => ['gram', 450, 150, 200],  // sengaja di bawah minimum, supaya dashboard menampilkan peringatan
            'Bubuk perisa' => ['gram', 120, 3000, 600],
            'Biskuit cokelat' => ['gram', 100, 2000, 400],
            'Teh hitam' => ['gram', 120, 1500, 300],
            'Sari jeruk' => ['ml', 40, 4000, 800],
            'Puree buah' => ['gram', 80, 5000, 1000],
            'Yakult' => ['pcs', 2000, 6, 10],  // sengaja di bawah minimum, supaya dashboard menampilkan peringatan
            'Soda' => ['ml', 15, 10000, 2000],
            'Keju cheddar' => ['gram', 100, 3000, 600],
            'Es krim vanila' => ['gram', 50, 4000, 800],
            'Krim garam' => ['ml', 60, 1500, 300],
            'Air kelapa' => ['ml', 25, 3000, 600],
            'Madu' => ['ml', 90, 1000, 200],
            'Roti panggang' => ['pcs', 3000, 100, 20],
            'Margarin' => ['gram', 40, 2000, 400],
            'Gula pasir' => ['gram', 15, 3000, 500],
            'Selai cokelat' => ['gram', 80, 2500, 500],
            'Sosis' => ['pcs', 3000, 120, 30],
            'Nugget' => ['pcs', 2500, 200, 40],
            'Otak-otak' => ['pcs', 2500, 120, 30],
            'Dimsum' => ['pcs', 2500, 120, 30],
            'Bakso' => ['pcs', 1500, 200, 40],
            'Ayam fillet' => ['gram', 45, 5000, 1000],
            'Kentang beku' => ['gram', 40, 8000, 1500],
            'Saus olahan' => ['gram', 50, 3000, 600],
            'Telur' => ['pcs', 2500, 120, 30],
            'Nasi putih' => ['gram', 8, 20000, 4000],
            'Mie' => ['pcs', 3000, 120, 30],
            'Bumbu racik' => ['gram', 60, 2000, 400],
            'Cabai' => ['gram', 60, 1500, 300],
            'Minyak goreng' => ['ml', 18, 10000, 2000],
            'Kemasan makanan' => ['pcs', 1000, 300, 60],
        ];

        $bahan = [];
        foreach ($bahanData as $nama => [$satuan, $harga, $stok, $minimum]) {
            $bahan[$nama] = BahanBaku::updateOrCreate(['nama' => $nama], [
                'satuan' => $satuan,
                'harga_beli' => $harga,
                'stok' => $stok,
                'stok_minimum' => $minimum,
            ]);
        }

        // Resep dasar per jenis produk (jumlah per 1 porsi). Tiap menu memakai satu resep dasar
        // ditambah bahan khasnya, supaya mudah dibaca dan diganti.
        $resepDasar = [
            'americano' => ['Biji kopi' => 18, 'Es batu' => 120, 'Cup plastik' => 1, 'Sedotan' => 1],
            'kopi_susu' => ['Biji kopi' => 18, 'Susu cair' => 120, 'Es batu' => 100, 'Cup plastik' => 1, 'Sedotan' => 1],
            'kopi_hemat' => ['Biji kopi' => 14, 'Es batu' => 120, 'Cup plastik' => 1, 'Sedotan' => 1],
            'affogato' => ['Biji kopi' => 18, 'Es krim vanila' => 80, 'Cup kertas' => 1],
            'susu_dasar' => ['Susu cair' => 150, 'Es batu' => 100, 'Cup plastik' => 1, 'Sedotan' => 1],
            'shake_dasar' => ['Susu cair' => 120, 'Es batu' => 150, 'Sirup gula' => 20, 'Cup plastik' => 1, 'Sedotan' => 1],
            'teh_dasar' => ['Teh hitam' => 5, 'Sirup gula' => 25, 'Es batu' => 120, 'Cup plastik' => 1, 'Sedotan' => 1],
            'soda_dasar' => ['Soda' => 150, 'Es batu' => 120, 'Cup plastik' => 1, 'Sedotan' => 1],
            'jus_dasar' => ['Es batu' => 120, 'Cup plastik' => 1, 'Sedotan' => 1],
            'ropang_dasar' => ['Roti panggang' => 1, 'Margarin' => 15, 'Kemasan makanan' => 1],
            'camilan_dasar' => ['Kemasan makanan' => 1, 'Minyak goreng' => 30],
            'nasi_dasar' => ['Nasi putih' => 150, 'Bumbu racik' => 15, 'Minyak goreng' => 30, 'Kemasan makanan' => 1],
            'mie_dasar' => ['Mie' => 1, 'Bumbu racik' => 15, 'Minyak goreng' => 20, 'Kemasan makanan' => 1],
        ];

        // Menu: kategori => daftar [nama, harga jual, kode resep dasar, bahan tambahan]
        $menuData = [
            'Kopi - Americano Series' => [
                ['Peach Noir', 17000, 'americano', ['Sirup perisa' => 25]],
                ['Lychee Noir', 17000, 'americano', ['Sirup perisa' => 25]],
                ['Jerukano', 20000, 'americano', ['Sari jeruk' => 40]],
                ['Summer Americano', 20000, 'americano', ['Sari jeruk' => 40, 'Sirup perisa' => 15]],
                ['Indonesiano', 25000, 'americano', ['Air kelapa' => 100, 'Madu' => 15]],
            ],
            'Kopi - MAT Series' => [
                ['Mat Kopi Susu', 12000, 'kopi_hemat', ['Susu cair' => 80, 'Krimer kental manis' => 20]],
                ['Mat Kopi Hitam', 12000, 'kopi_hemat', []],
            ],
            'Kopi - Klasik' => [
                ['Americano', 14000, 'americano', []],
                ['Latte', 25000, 'kopi_susu', ['Susu cair' => 150]],
                ['Cappuccino', 25000, 'kopi_susu', []],
                ['Moccacinno', 26000, 'kopi_susu', ['Bubuk cokelat' => 15]],
                ['Vanilla Latte', 26000, 'kopi_susu', ['Sirup perisa' => 20]],
                ['Affogato', 18000, 'affogato', []],
                ['On the Rock', 12000, 'americano', ['Es batu' => 150]],
                ['Mont Blanc', 25000, 'americano', ['Krimer kental manis' => 20, 'Sari jeruk' => 30]],
            ],
            'Kopi - Khas WanMoein' => [
                ['Wan Spesial', 20000, 'kopi_susu', ['Krimer kental manis' => 25]],
                ['Moein Spesial', 20000, 'kopi_susu', ['Krimer kental manis' => 25, 'Gula aren' => 20]],
                ['Kopi Toffe', 28000, 'kopi_susu', ['Sirup perisa' => 25, 'Krimer kental manis' => 20]],
                ['Kopi Tropis', 28000, 'kopi_susu', ['Sirup perisa' => 25, 'Krimer kental manis' => 20]],
                ['Kopi Pop Toffe', 28000, 'kopi_susu', ['Sirup perisa' => 25, 'Krimer kental manis' => 20]],
                ['Kopi Vanilla', 28000, 'kopi_susu', ['Sirup perisa' => 25, 'Krimer kental manis' => 20]],
                ['Kopi Butterscotch', 28000, 'kopi_susu', ['Sirup perisa' => 25, 'Krimer kental manis' => 20]],
                ['Kopi Hazelnut', 28000, 'kopi_susu', ['Sirup perisa' => 25, 'Krimer kental manis' => 20]],
                ['Moein Himalaya', 32000, 'kopi_susu', ['Gula aren' => 20, 'Krim garam' => 30]],
                ['Wan Himalaya', 32000, 'kopi_susu', ['Krimer kental manis' => 25, 'Krim garam' => 30]],
            ],
            'Bukan Kopi - Susu' => [
                ['Kukis Manja', 18000, 'susu_dasar', ['Biskuit cokelat' => 25, 'Sirup gula' => 20]],
                ['Matcha Cih', 18000, 'susu_dasar', ['Bubuk matcha' => 8, 'Sirup gula' => 20]],
                ['Merah Merona', 18000, 'susu_dasar', ['Bubuk perisa' => 25]],
                ['Coklat Gaul', 18000, 'susu_dasar', ['Bubuk cokelat' => 25]],
                ['Eforia Thailand', 18000, 'susu_dasar', ['Teh hitam' => 8, 'Krimer kental manis' => 20, 'Sirup gula' => 20]],
                ['Taro Idaman', 18000, 'susu_dasar', ['Bubuk perisa' => 25]],
                ['Milky Cheese', 18000, 'susu_dasar', ['Keju cheddar' => 15, 'Krimer kental manis' => 20]],
                ['Choco Supreme', 18000, 'susu_dasar', ['Bubuk cokelat' => 30, 'Krimer kental manis' => 20]],
                ['Mango Milk', 18000, 'susu_dasar', ['Puree buah' => 60]],
                ['Raja Buah', 18000, 'susu_dasar', ['Puree buah' => 60]],
                ['Alpukat Creamy', 18000, 'susu_dasar', ['Puree buah' => 80]],
            ],
            'Bukan Kopi - Milkshake' => [
                ['Milkshake Cnc', 22000, 'shake_dasar', ['Biskuit cokelat' => 30]],
                ['Milkshake Matcha', 22000, 'shake_dasar', ['Bubuk matcha' => 10]],
                ['Milkshake Red Velvet', 22000, 'shake_dasar', ['Bubuk perisa' => 30]],
                ['Milkshake Chocomalt', 22000, 'shake_dasar', ['Bubuk cokelat' => 30]],
                ['Milkshake Thaitea', 22000, 'shake_dasar', ['Teh hitam' => 8, 'Krimer kental manis' => 20]],
                ['Milkshake Taro', 22000, 'shake_dasar', ['Bubuk perisa' => 30]],
                ['Milkshake Keju', 22000, 'shake_dasar', ['Keju cheddar' => 25]],
                ['Milkshake Mangga', 22000, 'shake_dasar', ['Puree buah' => 80]],
                ['Milkshake Durian', 22000, 'shake_dasar', ['Puree buah' => 80]],
                ['Milkshake Alpukat', 22000, 'shake_dasar', ['Puree buah' => 100]],
            ],
            'Bukan Kopi - Teh' => [
                ['Teh Gula', 7000, 'teh_dasar', []],
                ['Teh Segar', 10000, 'teh_dasar', ['Sari jeruk' => 30]],
                ['Teh Cantik', 12000, 'teh_dasar', ['Sirup perisa' => 20]],
                ['Teh Momo', 12000, 'teh_dasar', ['Sirup perisa' => 20]],
                ['Teh Nyess', 10000, 'teh_dasar', ['Sirup perisa' => 15]],
            ],
            'Bukan Kopi - Mocktail' => [
                ['Sparkling Mint', 15000, 'soda_dasar', ['Sirup perisa' => 20, 'Sari jeruk' => 20]],
                ['Comfort Zone', 22000, 'soda_dasar', ['Sirup perisa' => 25, 'Yakult' => 1, 'Sari jeruk' => 20]],
                ['Morning Fresh', 22000, 'jus_dasar', ['Sari jeruk' => 80, 'Puree buah' => 40, 'Yakult' => 1]],
                ['Immune Booster', 15000, 'jus_dasar', ['Sari jeruk' => 80, 'Sirup gula' => 20]],
                ['Black Potion', 16000, 'soda_dasar', ['Sirup perisa' => 25]],
            ],
            'Makanan - Ropang' => [
                ['Ropang Original', 15000, 'ropang_dasar', ['Gula pasir' => 20]],
                ['Ropang Coklat', 15000, 'ropang_dasar', ['Selai cokelat' => 30]],
                ['Ropang Keju', 18000, 'ropang_dasar', ['Keju cheddar' => 30]],
                ['Ropang Cokju', 20000, 'ropang_dasar', ['Selai cokelat' => 25, 'Keju cheddar' => 25]],
                ['Ropang Buttermilk', 15000, 'ropang_dasar', ['Krimer kental manis' => 25, 'Gula pasir' => 20]],
                ['BrownToast', 20000, 'ropang_dasar', ['Gula aren' => 20, 'Madu' => 15]],
                ['BrownToast EsKrim', 25000, 'ropang_dasar', ['Gula aren' => 20, 'Madu' => 15, 'Es krim vanila' => 60]],
                ['Cheesy Brulee', 20000, 'ropang_dasar', ['Keju cheddar' => 30, 'Gula pasir' => 20]],
            ],
            'Makanan - Camilan' => [
                ['Platter', 30000, 'camilan_dasar', ['Kentang beku' => 100, 'Sosis' => 1, 'Otak-otak' => 1, 'Ayam fillet' => 80]],
                ['Sosis', 25000, 'camilan_dasar', ['Sosis' => 3]],
                ['Otak-otak', 20000, 'camilan_dasar', ['Otak-otak' => 4]],
                ['Kentang', 15000, 'camilan_dasar', ['Kentang beku' => 150]],
                ['Ayam Pokpok', 27000, 'camilan_dasar', ['Ayam fillet' => 150]],
                ['Dimsum', 15000, 'camilan_dasar', ['Dimsum' => 3]],
                ['Sosis Bakar', 15000, 'camilan_dasar', ['Sosis' => 2, 'Bumbu racik' => 15]],
                ['Bakso Bakar', 15000, 'camilan_dasar', ['Bakso' => 5, 'Bumbu racik' => 15]],
                ['Kentang Krimi', 30000, 'camilan_dasar', ['Kentang beku' => 150, 'Saus olahan' => 50]],
                ['Kentang Saus Jamur', 30000, 'camilan_dasar', ['Kentang beku' => 150, 'Saus olahan' => 50]],
                ['Kentang Bolognese', 30000, 'camilan_dasar', ['Kentang beku' => 150, 'Saus olahan' => 50]],
            ],
            'Makanan - Nasi' => [
                ['Nasi Ayam cabe garam', 30000, 'nasi_dasar', ['Ayam fillet' => 100]],
                ['Nasi Nugget cabe garam', 30000, 'nasi_dasar', ['Nugget' => 4]],
                ['Nasi Ayam daun jeruk', 30000, 'nasi_dasar', ['Ayam fillet' => 100]],
                ['Nasi Nugget daun jeruk', 30000, 'nasi_dasar', ['Nugget' => 4]],
                ['Nasi Sosis Telur daun jeruk', 23000, 'nasi_dasar', ['Sosis' => 2, 'Telur' => 1]],
                ['Nasi Ayam daun jeruk mercon', 30000, 'nasi_dasar', ['Ayam fillet' => 100, 'Cabai' => 20]],
                ['Nasi Nugget daun jeruk mercon', 30000, 'nasi_dasar', ['Nugget' => 4, 'Cabai' => 20]],
                ['Nasi Sosis Telur daun jeruk mercon', 23000, 'nasi_dasar', ['Sosis' => 2, 'Telur' => 1, 'Cabai' => 20]],
            ],
            'Makanan - Mie' => [
                ['Pakistan', 20000, 'mie_dasar', ['Telur' => 1]],
                ['Pakistan Kuah', 20000, 'mie_dasar', ['Telur' => 1]],
                ['Bangladesh', 25000, 'mie_dasar', ['Telur' => 1, 'Cabai' => 20]],
                ['Bangladesh Kuah', 25000, 'mie_dasar', ['Telur' => 1, 'Cabai' => 20]],
                ['Cheesy Japan', 20000, 'mie_dasar', ['Keju cheddar' => 30]],
                ['Cheesy Korean', 20000, 'mie_dasar', ['Keju cheddar' => 30, 'Cabai' => 15]],
                ['Mie Goreng Cabe Garam', 20000, 'mie_dasar', ['Cabai' => 10]],
            ],
        ];

        // Kategori
        $punyaKategori = Schema::hasColumn('menus', 'kategori');

        foreach ($menuData as $kategori => $daftar) {
            foreach ($daftar as [$nama, $hargaJual, $kodeResep, $tambahan]) {
                $resep = array_merge($resepDasar[$kodeResep], $tambahan);

                $atribut = ['harga_jual' => $hargaJual, 'aktif' => true];
                if ($punyaKategori) {
                    $atribut['kategori'] = $kategori;
                }

                $menu = Menu::updateOrCreate(['nama' => $nama], $atribut);

                $menu->bahans()->sync(
                    collect($resep)
                        ->mapWithKeys(fn ($jumlah, $namaBahan) => [$bahan[$namaBahan]->id => ['jumlah' => $jumlah]])
                        ->all()
                );
            }
        }

        // Biaya tetap per bulan
        $biayaData = [
            'Sewa tempat' => 3000000,
            'Listrik & air' => 1000000,
            'Internet' => 500000,
            'Honor staf' => 2000000,
            'Gas LPG' => 200000,
            'Promosi media sosial' => 300000,
            'Perawatan mesin & alat' => 250000,
            'Kebersihan & sampah' => 100000,
            'Penyusutan peralatan' => 400000,
        ];

        foreach ($biayaData as $nama => $nominal) {
            BiayaTetap::updateOrCreate(['nama' => $nama], ['nominal_bulanan' => $nominal]);
        }
    }
}
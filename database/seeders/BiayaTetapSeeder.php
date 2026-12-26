<?php

namespace Database\Seeders;

use App\Models\BiayaTetap;
use Illuminate\Database\Seeder;

class BiayaTetapSeeder extends Seeder
{
    public function run(): void
    {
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
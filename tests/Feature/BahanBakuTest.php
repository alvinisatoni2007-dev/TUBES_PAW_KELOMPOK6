<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BahanBakuTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::create([
            'name' => 'Pemilik Test',
            'email' => 'pemilik-test@wanmoein.test',
            'password' => bcrypt('password'),
            'role' => 'owner',
        ]);
    }

    public function test_pemilik_bisa_tambah_ubah_hapus_bahan_baku(): void
    {
        $owner = $this->owner();

        // Tambah (Create)
        $this->actingAs($owner)->post(route('bahan-baku.store'), [
            'nama' => 'Susu UHT Full Cream',
            'satuan' => 'ml',
            'harga_beli' => 18000,
            'stok' => 1000,
            'stok_minimum' => 200,
        ])->assertRedirect(route('bahan-baku.index'));

        $bahan = BahanBaku::where('nama', 'Susu UHT Full Cream')->firstOrFail();

        // Ubah (Update)
        $this->actingAs($owner)->put(route('bahan-baku.update', $bahan), [
            'nama' => 'Susu UHT Barista',
            'satuan' => 'ml',
            'harga_beli' => 21000,
            'stok' => 1500,
            'stok_minimum' => 300,
        ])->assertRedirect(route('bahan-baku.index'));

        $this->assertDatabaseHas('bahan_bakus', ['id' => $bahan->id, 'nama' => 'Susu UHT Barista']);

        // Hapus (Delete)
        $this->actingAs($owner)
            ->from(route('bahan-baku.index'))
            ->delete(route('bahan-baku.destroy', $bahan))
            ->assertRedirect(route('bahan-baku.index'));

        $this->assertDatabaseMissing('bahan_bakus', ['id' => $bahan->id]);
    }

    public function test_input_bahan_baku_salah_ditolak(): void
    {
        $owner = $this->owner();

        $this->actingAs($owner)->post(route('bahan-baku.store'), [
            'nama' => '',
            'satuan' => 'liter',
            'harga_beli' => -1000,
            'stok' => -5,
            'stok_minimum' => -1,
        ])->assertSessionHasErrors(['nama', 'satuan', 'harga_beli', 'stok', 'stok_minimum']);
    }

    public function test_api_bahan_baku_mengirim_json(): void
    {
        $owner = $this->owner();
        BahanBaku::create([
            'nama' => 'Biji Kopi Arabica',
            'satuan' => 'gram',
            'harga_beli' => 150,
            'stok' => 500,
            'stok_minimum' => 100,
        ]);

        $this->withBasicAuth($owner->email, 'password')
            ->getJson('/api/bahan-baku')
            ->assertOk()
            ->assertJsonFragment(['nama' => 'Biji Kopi Arabica']);
    }
}
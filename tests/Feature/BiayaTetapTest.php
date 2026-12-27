<?php

namespace Tests\Feature;

use App\Models\BiayaTetap;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BiayaTetapTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->pemilik = User::create(['name' => 'Pemilik', 'email' => 'p@test.local', 'password' => 'password', 'role' => 'owner']);
        BiayaTetap::create(['nama' => 'Sewa', 'nominal_bulanan' => 3000000]);
    }

    public function test_pemilik_bisa_tambah_ubah_hapus(): void
    {
        $this->actingAs($this->pemilik);

        $this->post('/biaya-tetap', ['nama' => 'Internet', 'nominal_bulanan' => 500000])->assertRedirect('/biaya-tetap');
        $id = DB::table('biaya_tetaps')->max('id');

        $this->put("/biaya-tetap/$id", ['nama' => 'Internet', 'nominal_bulanan' => 600000])->assertRedirect('/biaya-tetap');
        $this->assertDatabaseHas('biaya_tetaps', ['id' => $id, 'nominal_bulanan' => 600000]);

        $this->delete("/biaya-tetap/$id");
        $this->assertDatabaseMissing('biaya_tetaps', ['id' => $id]);
    }

    public function test_input_salah_ditolak(): void
    {
        $this->actingAs($this->pemilik)->post('/biaya-tetap', ['nama' => '', 'nominal_bulanan' => -1])
            ->assertSessionHasErrors(['nama', 'nominal_bulanan']);
    }

    public function test_api_wajib_login_dan_mengirim_json(): void
    {
        $this->getJson('/api/biaya-tetap')->assertUnauthorized();

        $this->withBasicAuth('p@test.local', 'password')->getJson('/api/biaya-tetap')
            ->assertOk()->assertJsonFragment(['nama' => 'Sewa']);
    }
}
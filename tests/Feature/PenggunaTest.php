<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->pemilik = User::create(['name' => 'Pemilik', 'email' => 'p@test.local', 'password' => 'password', 'role' => 'owner']);
    }

    public function test_pemilik_bisa_tambah_ubah_hapus(): void
    {
        $this->actingAs($this->pemilik);

        $this->post('/pengguna', [
            'name' => 'Budi', 'email' => 'budi@test.local', 'password' => 'password123', 'role' => 'staff',
        ])->assertRedirect('/pengguna');
        $id = DB::table('users')->max('id');

        $this->put("/pengguna/$id", [
            'name' => 'Budi Baru', 'email' => 'budi@test.local', 'password' => '', 'role' => 'staff',
        ])->assertRedirect('/pengguna');
        $this->assertDatabaseHas('users', ['id' => $id, 'name' => 'Budi Baru']);

        $this->delete("/pengguna/$id");
        $this->assertDatabaseMissing('users', ['id' => $id]);
    }

    public function test_input_salah_ditolak(): void
    {
        $this->actingAs($this->pemilik)->post('/pengguna', ['name' => '', 'email' => 'bukan-email', 'password' => '123'])
            ->assertSessionHasErrors(['name', 'email', 'password', 'role']);
    }

    public function test_api_wajib_login_dan_mengirim_json(): void
    {
        $this->getJson('/api/pengguna')->assertUnauthorized();

        $this->withBasicAuth('p@test.local', 'password')->getJson('/api/pengguna')
            ->assertOk()->assertJsonFragment(['email' => 'p@test.local']);
    }

    public function test_tidak_bisa_menghapus_akun_sendiri(): void
    {
        $this->actingAs($this->pemilik)->delete('/pengguna/'.$this->pemilik->id)->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->pemilik->id]);
    }
}

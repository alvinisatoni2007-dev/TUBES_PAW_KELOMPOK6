<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role), 'email' => $role.'@test.local',
            'password' => 'password', 'role' => $role,
        ]);
    }

    public function test_staf_tidak_melihat_data_keuangan(): void
    {
        $this->actingAs($this->user('staff'))->get('/dashboard')
            ->assertOk()->assertDontSee('Omzet hari ini');
        $this->get('/laporan/penjualan')->assertForbidden();
    }

    public function test_pemilik_melihat_keuangan_dan_bisa_export_csv(): void
    {
        $this->actingAs($this->user('owner'))->get('/dashboard')
            ->assertOk()->assertSee('Omzet hari ini');

        foreach (['/laporan/penjualan?export=csv', '/laporan/stok?export=csv'] as $url) {
            $this->get($url)->assertOk()->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        }
    }

    public function test_filter_tanggal_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->user('owner'))->get('/laporan/penjualan?dari=bukan-tanggal')
            ->assertSessionHasErrors('dari');
    }
}
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_halaman_daftar_bisa_dibuka(): void
    {
        $this->get('/register')->assertOk()->assertSee('Daftar akun staf');
        $this->get('/login')->assertSee(route('register'));
    }

    public function test_pendaftar_selalu_jadi_staf_dan_langsung_masuk(): void
    {
        $this->post('/register', [
            'name' => 'Sari', 'email' => 'sari@test.local',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'role' => 'owner',
        ])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', ['email' => 'sari@test.local', 'role' => 'staff']);
        $this->assertAuthenticatedAs(User::where('email', 'sari@test.local')->first());
    }

    public function test_input_salah_ditolak(): void
    {
        User::create(['name' => 'Lama', 'email' => 'lama@test.local', 'password' => 'password', 'role' => 'staff']);

        $this->post('/register', [
            'name' => '', 'email' => 'lama@test.local',
            'password' => 'password123', 'password_confirmation' => 'beda12345',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }
}

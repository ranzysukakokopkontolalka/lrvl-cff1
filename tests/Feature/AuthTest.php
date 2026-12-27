<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dirender(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_gagal_login_dengan_password_salah(): void
    {
        $user = User::factory()->create(['password' => bcrypt('benar123')]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'salah123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_berhasil_login_dan_redirect_ke_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'kasir',
            'password' => bcrypt('rahasia123'),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_register_membuat_pengguna_baru_berperan_kasir(): void
    {
        $this->post('/register', [
            'name' => 'Sari Wati',
            'email' => 'sari@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'sari@test.com',
            'role' => 'kasir',
        ]);
        $this->assertAuthenticated();
    }
}

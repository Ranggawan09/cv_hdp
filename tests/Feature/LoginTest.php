<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LoginTest extends TestCase
{
    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Sistem Percetakan');
        $response->assertSee('CV Hari Dua Putra');
        $response->assertSee('togglePasswordVisibility');
        $response->assertSee('btnTogglePassword');
        $response->assertSee('Portal Akses Petugas & Administrator');
    }

    public function test_admin_can_authenticate_via_login(): void
    {
        $admin = User::where('email', 'admin@cvhari.dua')->first();

        $response = $this->post('/login', [
            'email'    => 'admin@cvhari.dua',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/admin/dashboard');
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $response = $this->post('/login', [
            'email'    => 'admin@cvhari.dua',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }
}


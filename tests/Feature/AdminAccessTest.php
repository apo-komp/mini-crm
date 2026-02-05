<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get('/admin/companies')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_access_admin_pages(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($user);

        $this->get('/admin/companies')->assertOk();
        $this->get('/admin/employees')->assertOk();
    }
}

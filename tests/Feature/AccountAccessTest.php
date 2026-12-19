<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admins_can_manage_accounts(): void
    {
        $employee = User::forceCreate([
            'nama' => 'Pegawai',
            'email' => 'pegawai@example.test',
            'password' => 'dummy-only',
            'role' => 'karyawan',
        ]);
        $admin = User::forceCreate([
            'nama' => 'Pengelola',
            'email' => 'pengelola@example.test',
            'password' => 'dummy-only',
            'role' => 'admin',
        ]);

        $routes = [
            ['GET', '/panel/user'],
            ['GET', '/panel/user/add'],
            ['POST', '/panel/user/add'],
            ['GET', "/panel/user/edit/{$admin->id}"],
            ['POST', "/panel/user/edit/{$admin->id}"],
            ['DELETE', "/panel/user/delete/{$admin->id}"],
        ];

        foreach ($routes as [$method, $uri]) {
            $this->call($method, $uri)->assertRedirect(route('login'));
        }

        $this->actingAs($employee);
        foreach ($routes as [$method, $uri]) {
            $this->call($method, $uri)->assertForbidden();
        }
        $this->assertDatabaseCount('users', 2);
        $this->get('/panel/dashboard')->assertOk()->assertDontSee('href="'.url('panel/user').'"', false);

        $this->actingAs($admin);
        $this->get('/panel/dashboard')->assertOk()->assertSee('href="'.url('panel/user').'"', false);
        $this->get('/panel/user')->assertOk();
    }
}

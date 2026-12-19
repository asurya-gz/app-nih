<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Permission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'nama' => 'Admin', 'email' => 'admin@example.test',
            'password' => 'admin-test', 'role' => 'admin',
        ]);
    }

    public function test_login_logout_and_inactive_account(): void
    {
        $user = $this->admin();
        $credentials = ['email' => $user->email, 'password' => 'admin-test'];
        $this->post('/login', ['password' => 'wrong'] + $credentials);
        $this->assertGuest();
        $this->post('/login', $credentials)->assertRedirect('/panel/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->get('/logout');
        $this->get('/panel/dashboard')->assertRedirect('/login');
        $user->forceFill(['is_active' => false])->save();
        $this->post('/login', $credentials);
        $this->assertGuest();
        $this->actingAs($user)->get('/panel/dashboard')->assertRedirect('/login');
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.logout']);
        $this->assertDatabaseHas('activity_logs', ['action' => 'auth.login', 'result' => 'failed']);
    }

    public function test_manage_accounts_permissions_and_ownership(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->seed(PermissionSeeder::class);
        $this->assertDatabaseCount('permission', 12);
        $admin = $this->admin();
        $this->actingAs($admin)->get('/panel/user/add')->assertOk()->assertSee('Proposal');
        $data = [
            'nama' => 'Pegawai', 'email' => 'staff@example.test',
            'password' => 'staff-test', 'role' => 'karyawan', 'is_active' => 1,
        ];
        $ids = Permission::whereIn('slug', ['lpa.view', 'lpa.download', 'lpa.update'])->pluck('id')->all();
        $this->post('/panel/user/add', $data + ['permission_id' => $ids])->assertRedirect('/panel/user');
        $staff = User::whereEmail($data['email'])->firstOrFail();
        $doc = new Document;
        $doc->category = 'lpa';
        $doc->uploaded_by = $admin->id;
        $this->assertTrue($staff->can('download', $doc));
        $this->assertFalse($staff->can('update', $doc));
        $doc->uploaded_by = $staff->id;
        $this->assertTrue($staff->can('update', $doc));
        $this->assertFalse($staff->can('viewAny', [Document::class, 'bap']));
        $this->get("/panel/user/edit/$staff->id")->assertOk();
        unset($data['password']);
        $this->post("/panel/user/edit/$staff->id", $data)->assertRedirect('/panel/user');
        $this->assertFalse($staff->can('download', $doc));
        $this->assertDatabaseHas('activity_logs', ['action' => 'permissions.updated']);
        $this->delete("/panel/user/delete/$staff->id")->assertRedirect('/panel/user');
        $this->assertFalse($staff->refresh()->is_active);
        $this->delete("/panel/user/delete/$admin->id")->assertSessionHasErrors('role');
        $this->post("/panel/user/edit/$admin->id", ['email' => $admin->email] + $data)->assertSessionHasErrors('role');
        $this->assertTrue($admin->refresh()->is_active);
        $this->assertSame('admin', $admin->role);
    }
}

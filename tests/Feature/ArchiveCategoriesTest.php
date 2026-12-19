<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Permission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArchiveCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $employee;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('archives');
        $this->seed(PermissionSeeder::class);
        $this->admin = User::create(['nama' => 'Pengelola', 'email' => 'admin@example.test', 'password' => 'testing1', 'role' => 'admin']);
        $this->employee = User::create(['nama' => 'Petugas', 'email' => 'staff@example.test', 'password' => 'testing2', 'role' => 'karyawan']);
    }

    private function upload(string $key): Document
    {
        $this->post("/panel/$key", [
            'number' => '001', 'year' => 2026, 'title' => "Simulasi $key",
            'document_date' => '2026-01-01',
            'pdf' => UploadedFile::fake()->createWithContent("$key.pdf", "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF"),
        ])->assertSessionHasNoErrors()->assertRedirect();

        return Document::whereCategory($key)->sole();
    }

    public function test_categories_do_not_share_documents_or_totals(): void
    {
        $this->actingAs($this->admin);
        $lpa = $this->upload('lpa');
        $bap = $this->upload('bap');
        $this->upload('proposal');
        $this->get('/panel/dashboard')->assertOk()->assertSee('Simulasi proposal')->assertSee('Log Aktivitas');
        $this->employee->permissions()->sync(Permission::where('slug', 'like', 'lpa.%')->pluck('id'));
        $this->actingAs($this->employee);
        $this->get('/panel/dashboard')->assertOk()->assertSee('Simulasi lpa')->assertSee('data-category="lpa">1', false)
            ->assertViewHas('series', fn ($series) => count($series) === 6 && array_sum(array_column($series, 'total')) === 1)
            ->assertDontSee('Simulasi bap')->assertDontSee('Simulasi proposal')->assertDontSee('data-category="bap"', false)
            ->assertDontSee('Log Aktivitas')->assertDontSee('Semua pengguna');
        $this->get('/panel/lpa?q=Simulasi')->assertSee($lpa->title)->assertDontSee($bap->title)->assertDontSee('Simulasi proposal');
        $this->get('/panel/bap')->assertForbidden();
        $this->get("/panel/bap/$bap->id/download")->assertForbidden();
        $this->get("/panel/lpa/$bap->id/download")->assertNotFound();
        $this->get('/panel/proposal/add')->assertForbidden();
        $this->post('/panel/proposal')->assertForbidden();
        $this->get('/panel/activity')->assertForbidden();
        $this->actingAs($this->admin)->get('/panel/activity?category=bap&action=archive.download&result=denied&user_id='.$this->employee->id)
            ->assertOk()->assertSee("BAP #$bap->id")->assertSee("Petugas #".$this->employee->id)
            ->assertSee('Ditolak')->assertDontSee('testing2')->assertDontSee('staff@example.test')
            ->assertViewHas('logs', fn ($logs) => $logs->total() === 1);
    }

    public function test_employee_and_admin_workflows_in_each_new_category(): void
    {
        foreach (['bap', 'proposal'] as $key) {
            $this->employee->permissions()->sync(Permission::where('slug', 'like', "$key.%")->pluck('id'));
            $this->actingAs($this->employee)->get("/panel/$key/add")->assertOk()->assertSee('Unggah '.Document::CATEGORIES[$key]);
            $doc = $this->upload($key);
            $url = "/panel/$key/$doc->id";
            $this->assertStringStartsWith("$key/", $doc->path);
            $this->get($url)->assertOk()->assertSee("$key.pdf");
            $this->get("$url/edit")->assertOk();
            $this->put($url, ['number' => '002', 'title' => 'Revisi', 'year' => 2026, 'document_date' => '2026-01-02'])
                ->assertSessionHasNoErrors()->assertRedirect($url);
            $this->get("/panel/$key?q=002&year=2026")->assertOk()->assertSee('Revisi');
            $this->get("$url/download")->assertDownload("$key.pdf");
            $this->delete($url)->assertForbidden();
            $this->actingAs($this->admin)->delete($url)->assertRedirect();
            $this->get('/panel/dashboard')->assertSee('data-category="'.$key.'">0', false);
            $this->get("/panel/$key?trash=1")->assertSee('Revisi');
            $this->actingAs($this->employee)->post("$url/restore")->assertForbidden();
            $this->actingAs($this->admin)->post("$url/restore")->assertRedirect();
            $this->get("$url/download")->assertDownload("$key.pdf");
            foreach (['upload', 'update', 'download', 'delete', 'restore'] as $action) {
                $this->assertDatabaseHas('activity_logs', ['action' => "archive.$action", 'category' => $key, 'result' => 'success', 'object_id' => $doc->id]);
            }
        }
    }

    public function test_log_date_filters_use_jakarta_midnight(): void
    {
        foreach (['2026-01-01 16:59:59', '2026-01-01 17:00:00', '2026-01-02 16:59:59', '2026-01-02 17:00:00'] as $time) {
            DB::table('activity_logs')->insert(['action' => 'auth.login', 'created_at' => $time, 'result' => 'success']);
        }
        $this->actingAs($this->admin)->get('/panel/activity?from=2026-01-02&until=2026-01-02')
            ->assertOk()->assertSee('02/01/2026 00:00:00')->assertSee('02/01/2026 23:59:59')
            ->assertViewHas('logs', fn ($logs) => $logs->total() === 2);
        $this->get('/panel/activity?result=failed')->assertSee('Tidak ada aktivitas yang cocok.');
    }
}

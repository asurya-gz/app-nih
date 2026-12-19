<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Permission;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LpaTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = ['number' => 'LPA/001', 'year' => 2026, 'title' => 'Gedung Bekasi', 'document_date' => '2026-01-01'];
    private const PDF = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF";

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('archives');
        $this->seed(PermissionSeeder::class);
    }

    private function user(string $name, string $role = 'karyawan'): User
    {
        return User::create(['nama' => $name, 'email' => "$name@example.test", 'role' => $role, 'password' => 'testing1']);
    }

    private function upload(): Document
    {
        $this->post('/panel/lpa', self::DATA + ['pdf' => UploadedFile::fake()->createWithContent('contoh.pdf', self::PDF)])
            ->assertSessionHasNoErrors()->assertRedirect();

        return Document::sole();
    }

    public function test_archive_flow(): void
    {
        $this->get('/panel/lpa')->assertRedirect('/login');
        $this->actingAs($this->user('admin', 'admin'));
        $this->get('/panel/lpa/add')->assertOk();
        $doc = $this->upload();
        $url = "/panel/lpa/$doc->id";
        $this->get('/panel/lpa?q=Bekasi&year=2026')->assertOk()->assertSee('LPA/001');
        $this->get('/panel/lpa?q=001&year=2025')->assertDontSee('Gedung Bekasi');
        $this->get('/panel/lpa?q=001')->assertSee('Gedung Bekasi');
        $this->get($url)->assertOk()->assertSee('contoh.pdf');
        $this->get("$url/edit")->assertOk();
        $download = $this->get("$url/download")->assertDownload('contoh.pdf');
        $this->assertSame(self::PDF, $download->streamedContent());
        $this->put($url, ['title' => 'Revisi', 'pdf' => UploadedFile::fake()->createWithContent('baru.pdf', self::PDF)] + self::DATA)
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('document_revisions', ['path' => $doc->path]);
        Storage::disk('archives')->assertExists($doc->path);
        $this->delete($url)->assertRedirect();
        $this->assertSoftDeleted($doc);
        $this->get("$url/download")->assertNotFound();
        $this->get('/panel/lpa?trash=1')->assertSee('Revisi');
        $this->post("$url/restore")->assertRedirect();
        $this->get("$url/download")->assertDownload('baru.pdf');
        foreach (['upload', 'update', 'delete', 'restore', 'download'] as $action) {
            $this->assertDatabaseHas('activity_logs', ['category' => 'lpa', 'object_id' => $doc->id, 'action' => "archive.$action"]);
        }
    }

    public function test_permissions_and_revocation(): void
    {
        $owner = $this->user('owner');
        $other = $this->user('other');
        $this->actingAs($owner)->get('/panel/lpa')->assertForbidden();
        $permissions = Permission::where('slug', 'like', 'lpa.%')->pluck('id');
        $owner->permissions()->sync($permissions);
        $other->permissions()->sync($permissions);
        $doc = $this->upload();
        $url = "/panel/lpa/$doc->id";
        $this->put($url, ['title' => 'Milik saya'] + self::DATA)->assertSessionHasNoErrors();
        $this->actingAs($other)->put($url, self::DATA)->assertForbidden();
        $this->assertSame('Milik saya', $doc->refresh()->title);
        $this->delete($url)->assertForbidden();
        $this->get('/panel/lpa?trash=1')->assertForbidden();
        $this->get("$url/download")->assertOk();
        $this->get("$url/preview")->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="arsip.pdf"');
        $this->assertDatabaseHas('activity_logs', ['action' => 'archive.preview', 'object_id' => $doc->id]);
        $other->permissions()->detach(Permission::whereSlug('lpa.download')->firstOrFail()->id);
        $this->get("$url/preview")->assertForbidden();
        $this->get("$url/download")->assertForbidden();
        $this->assertDatabaseHas('activity_logs', ['action' => 'archive.download', 'result' => 'denied']);
        $doc->forceFill(['category' => 'bap'])->save();
        $this->get($url)->assertNotFound();
        $this->get('/panel/lpa')->assertDontSee('Milik saya');
    }

    public function test_invalid_and_duplicate_files_leave_no_extra_data(): void
    {
        $this->actingAs($this->user('admin', 'admin'));
        foreach ([
            UploadedFile::fake()->createWithContent('palsu.pdf', 'bukan PDF'),
            UploadedFile::fake()->createWithContent('salah.txt', self::PDF),
            UploadedFile::fake()->createWithContent('besar.pdf', self::PDF)->size(10241),
        ] as $file) {
            $this->post('/panel/lpa', self::DATA + ['pdf' => $file])->assertSessionHasErrors('pdf');
        }
        $this->assertDatabaseCount('documents', 0);
        $this->upload();
        $this->post('/panel/lpa', self::DATA + ['pdf' => UploadedFile::fake()->createWithContent('duplikat.pdf', self::PDF)])
            ->assertSessionHasErrors('number');
        $this->assertDatabaseCount('documents', 1);
        $this->assertCount(1, Storage::disk('archives')->allFiles());
    }
}

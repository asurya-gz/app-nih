<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Support\Activity;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ArchiveController extends Controller
{
    private function category(): string
    {
        $category = explode('.', request()->route()->getName())[1];
        abort_unless(isset(Document::CATEGORIES[$category]), 404);

        return $category;
    }

    private function page(string $page, array $data)
    {
        $archiveKey = $this->category();
        $archiveLabel = Document::CATEGORIES[$archiveKey];
        $archiveTitle = Document::TITLES[$archiveKey];

        return view("panel.archives.$page", $data + compact('archiveKey', 'archiveLabel', 'archiveTitle'));
    }

    private function authorizeAction(string $action, ?Document $document = null): void
    {
        if (auth()->user()->cannot($action, $document ?? [Document::class, $this->category()])) {
            Activity::record("archive.$action", $document?->id, 'denied', $this->category());
            abort(403);
        }
    }

    private function find(int $id, string $action): Document
    {
        $query = Document::where('category', $this->category());
        if ($action === 'restore') {
            $query->onlyTrashed();
        }
        $document = $query->findOrFail($id);
        $this->authorizeAction($action, $document);

        return $document;
    }

    public function index(Request $request)
    {
        $this->authorizeAction('viewAny');
        $request->validate([
            'q' => 'nullable|string|max:255',
            'year' => 'nullable|integer|between:1000,9999',
            'trash' => 'nullable|boolean',
        ]);
        $trash = $request->boolean('trash');
        $query = Document::where('category', $this->category());
        if ($trash) {
            abort_unless($request->user()->role === 'admin', 403);
            $query->onlyTrashed();
        }
        if ($request->filled('q')) {
            $term = '%'.$request->input('q').'%';
            $query->where(fn ($q) => $q->where('number', 'like', $term)->orWhere('title', 'like', $term));
        }
        if ($request->filled('year')) {
            $query->where('year', $request->input('year'));
        }
        $documents = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return $this->page('list', compact('documents', 'trash'));
    }

    public function create()
    {
        $this->authorizeAction('create');

        return $this->page('form', ['document' => new Document]);
    }

    public function edit(int $id)
    {
        return $this->page('form', ['document' => $this->find($id, 'update')]);
    }

    public function show(int $id)
    {
        $document = $this->find($id, 'view');
        Activity::record('archive.view', $id, 'success', $this->category());

        return $this->page('show', compact('document'));
    }

    public function save(Request $request, ?int $id = null)
    {
        if ($id === null) {
            $this->authorizeAction('create');
        } else {
            $this->find($id, 'update');
        }
        $action = $id === null ? 'archive.upload' : 'archive.update';
        $path = null;
        $disk = Storage::disk('archives');
        try {
            $fields = $request->validate([
                'title' => 'required|string|max:255',
                'document_date' => 'required|date_format:Y-m-d|after_or_equal:1000-01-01',
                'year' => 'required|integer|between:1000,9999',
                'number' => ['required', 'string', 'max:150', Rule::unique('documents')
                    ->where('category', $this->category())->where('year', (int) $request->input('year'))->ignore($id)],
                'pdf' => [$id === null ? 'required' : 'nullable', 'file', 'max:10240', 'mimes:pdf', 'extensions:pdf'],
            ], ['number.unique' => 'Nomor arsip sudah digunakan pada tahun ini, termasuk di arsip terhapus.',
                'pdf.max' => 'Ukuran PDF maksimal 10 MB.']);
            unset($fields['pdf']);
            if ($file = $request->file('pdf')) {
                $name = $file->getClientOriginalName();
                if (mb_strlen($name) > 255 || preg_match('/[[:cntrl:]]/', $name)
                    || file_get_contents($file->getRealPath(), false, null, 0, 5) !== '%PDF-'
                    || !str_contains(file_get_contents($file->getRealPath(), false, null, -min(1024, $file->getSize())), '%%EOF')) {
                    throw ValidationException::withMessages(['pdf' => 'Periksa nama dan isi berkas PDF.']);
                }
                $filename = Str::uuid().'.pdf';
                $path = $this->category().'/'.$filename;
                if (!$disk->putFileAs($this->category(), $file, $filename)) {
                    throw new \RuntimeException('Gagal menyimpan PDF.');
                }
                $fields += ['path' => $path, 'original_name' => $name, 'mime_type' => 'application/pdf', 'size' => $file->getSize()];
            }
            $document = DB::transaction(function () use ($id, $fields, $action) {
                $document = $id === null ? new Document : Document::where('category', $this->category())->lockForUpdate()->findOrFail($id);
                if ($id === null) {
                    $document->category = $this->category();
                    $document->uploaded_by = auth()->id();
                } elseif (isset($fields['path'])) {
                    DB::table('document_revisions')->insert([
                        'document_id' => $id, 'path' => $document->path,
                        'original_name' => $document->original_name, 'replaced_by' => auth()->id(),
                    ]);
                }
                $document->forceFill($fields)->save();
                Activity::record($action, $document->id, 'success', $this->category());

                return $document;
            });
        } catch (Throwable $error) {
            if ($path !== null) {
                $disk->delete($path);
            }
            Activity::record($action, $id, 'failed', $this->category());
            if ($error instanceof UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['number' => 'Nomor arsip sudah digunakan pada tahun ini.']);
            }
            if ($error instanceof \League\Flysystem\FilesystemException) {
                report($error);
                throw ValidationException::withMessages(['pdf' => 'Penyimpanan gagal. Silakan coba kembali.']);
            }
            throw $error;
        }

        $target = $request->user()->can('view', $document)
            ? route('archives.'.$this->category().'.show', $document->id) : route('archives.'.$this->category().'.create');

        return redirect($target)->with('success', 'Arsip berhasil disimpan.');
    }

    public function preview(int $id)
    {
        return $this->sendPdf($id, true);
    }

    public function download(int $id)
    {
        return $this->sendPdf($id, false);
    }

    private function sendPdf(int $id, bool $inline)
    {
        $action = $inline ? 'archive.preview' : 'archive.download';
        $document = $this->find($id, 'download');
        $disk = Storage::disk('archives');
        if (!$disk->exists($document->path)) {
            Activity::record($action, $id, 'failed', $this->category());
            abort(404);
        }
        Activity::record($action, $id, 'success', $this->category());

        if ($inline) {
            return response()->file($disk->path($document->path), [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="arsip.pdf"',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
                'X-Frame-Options' => 'SAMEORIGIN',
            ]);
        }

        return $disk->download($document->path, $document->original_name, [
            'Content-Type' => 'application/pdf', 'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroy(int $id)
    {
        return $this->changeStatus($id, 'delete');
    }

    public function restore(int $id)
    {
        return $this->changeStatus($id, 'restore');
    }

    private function changeStatus(int $id, string $action)
    {
        $document = $this->find($id, $action);
        DB::transaction(function () use ($document, $action) {
            $document->$action();
            Activity::record("archive.$action", $document->id, 'success', $this->category());
        });

        return redirect()->route('archives.'.$this->category().'.index')->with('success',
            $action === 'delete' ? 'Arsip dipindahkan ke arsip terhapus.' : 'Arsip berhasil dipulihkan.');
    }
}

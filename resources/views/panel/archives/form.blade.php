@extends('panel.layouts.app')
@section('title', "Formulir $archiveLabel | FILEA")
@section('content')
<div class="pagetitle"><h1>{{ $document->exists ? "Ubah $archiveLabel" : "Unggah $archiveLabel" }}</h1></div>
@include('panel.archives.notices')
<form action="{{ $document->exists ? route("archives.$archiveKey.update", $document->id) : route("archives.$archiveKey.store") }}"
      method="post" enctype="multipart/form-data" class="card card-body pt-4">
    @csrf
    @if($document->exists) @method('PUT') @endif
    <div class="row g-3">
        <label class="col-md-6">Nomor {{ $archiveLabel }}
            <input class="form-control" name="number" maxlength="150" value="{{ old('number', $document->number) }}" required>
        </label>
        <label class="col-md-2">Tahun
            <input class="form-control" name="year" type="number" min="1000" max="9999" value="{{ old('year', $document->year ?? now()->year) }}" required>
        </label>
        <label class="col-md-4">Tanggal dokumen
            <input class="form-control" name="document_date" type="date" value="{{ old('document_date', $document->document_date) }}" required>
        </label>
        <label class="col-12">Judul
            <input class="form-control" name="title" maxlength="255" value="{{ old('title', $document->title) }}" required>
        </label>
        <label class="col-12 drop-zone">
            <i class="bi bi-cloud-arrow-up"></i>
            <strong id="file-name">Tarik PDF ke sini atau pilih berkas</strong>
            <span>Satu PDF, maksimal 10 MB</span>
            <input class="form-control" type="file" aria-describedby="file-name" name="pdf" accept=".pdf,application/pdf" @required(!$document->exists)>
            @if($document->exists)
                <small>Kosongkan untuk mempertahankan {{ $document->original_name }}.</small>
            @endif
        </label>
        <div class="col-12">
            <button class="btn btn-primary">Simpan {{ $archiveLabel }}</button>
            <a class="btn btn-light" href="{{ auth()->user()->can('viewAny', [\App\Models\Document::class, $archiveKey]) ? route("archives.$archiveKey.index") : route('dashboard') }}">Batal</a>
        </div>
    </div>
</form>
@endsection

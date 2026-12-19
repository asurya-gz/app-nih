@extends('panel.layouts.app')
@section('title', 'Formulir LPA | FILEA')
@section('content')
<div class="pagetitle"><h1>{{ $document->exists ? 'Ubah LPA' : 'Unggah LPA' }}</h1></div>
@include('panel.lpa.notices')
<form action="{{ $document->exists ? route('archives.lpa.update', $document->id) : route('archives.lpa.store') }}"
      method="post" enctype="multipart/form-data" class="card card-body pt-4">
    @csrf
    @if($document->exists) @method('PUT') @endif
    <div class="row g-3">
        <label class="col-md-6">Nomor LPA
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
        <label class="col-12">Berkas PDF (maksimal 10 MB)
            <input class="form-control" type="file" name="pdf" accept=".pdf,application/pdf" @required(!$document->exists)>
            @if($document->exists)
                <small>Kosongkan untuk mempertahankan {{ $document->original_name }}.</small>
            @endif
        </label>
        <div class="col-12">
            <button class="btn btn-primary">Simpan LPA</button>
            <a class="btn btn-light" href="{{ auth()->user()->can('viewAny', [\App\Models\Document::class, 'lpa']) ? route('archives.lpa.index') : route('dashboard') }}">Batal</a>
        </div>
    </div>
</form>
@endsection

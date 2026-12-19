@extends('panel.layouts.app')
@section('title', "Detail $archiveLabel | FILEA")
@section('content')
<div class="pagetitle"><h1>Detail {{ $archiveLabel }}</h1></div>
@include('panel.archives.notices')
<div class="card card-body">
    <h2 class="card-title">{{ $document->title }}</h2>
    <dl class="row">
        <dt class="col-sm-3">Nomor {{ $archiveLabel }}</dt><dd class="col-sm-9">{{ $document->number }}</dd>
        <dt class="col-sm-3">Tahun</dt><dd class="col-sm-9">{{ $document->year }}</dd>
        <dt class="col-sm-3">Tanggal dokumen</dt><dd class="col-sm-9">{{ $document->document_date }}</dd>
        <dt class="col-sm-3">Berkas</dt><dd class="col-sm-9">{{ $document->original_name }} ({{ number_format($document->size / 1024, 1, ',', '.') }} KB)</dd>
    </dl>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-light" href="{{ route("archives.$archiveKey.index") }}">Kembali</a>
        @can('download', $document)
            <a class="btn btn-outline-primary" href="{{ route("archives.$archiveKey.preview", $document->id) }}" target="_blank" rel="noopener"><i class="bi bi-eye"></i> Pratinjau PDF</a>
            <a class="btn btn-primary" href="{{ route("archives.$archiveKey.download", $document->id) }}">Unduh PDF</a>
        @endcan
        @can('update', $document)
            <a class="btn btn-outline-primary" href="{{ route("archives.$archiveKey.edit", $document->id) }}">Ubah</a>
        @endcan
        @can('delete', $document)
            <form method="post" action="{{ route("archives.$archiveKey.destroy", $document->id) }}" data-confirm="Pindahkan arsip ini ke arsip terhapus?">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">Hapus</button>
            </form>
        @endcan
    </div>
</div>
@endsection

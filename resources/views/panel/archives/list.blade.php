@extends('panel.layouts.app')
@section('title', "Arsip $archiveLabel | FILEA")
@section('content')
<div class="pagetitle d-flex flex-wrap justify-content-between gap-2">
    <h1>{{ $trash ? "$archiveLabel terhapus" : $archiveTitle }}</h1>
    <div>
        @if(auth()->user()->role === 'admin')
            <a class="btn btn-outline-secondary" href="{{ route("archives.$archiveKey.index", $trash ? [] : ['trash' => 1]) }}">{{ $trash ? 'Arsip aktif' : 'Arsip terhapus' }}</a>
        @endif
        @can('create', [\App\Models\Document::class, $archiveKey])
            <a class="btn btn-primary" href="{{ route("archives.$archiveKey.create") }}">Unggah {{ $archiveLabel }}</a>
        @endcan
    </div>
</div>
@include('panel.archives.notices')
<div class="card card-body pt-4">
    <p class="eyebrow">{{ $documents->total() }} dokumen {{ $trash ? 'terhapus' : 'aktif' }}</p>
    <form class="row g-2 mb-3 filters" method="get">
        @if($trash)<input type="hidden" name="trash" value="1">@endif
        <div class="col-md-6"><input class="form-control" type="search" maxlength="255" name="q" aria-label="Nomor atau judul" placeholder="Nomor atau judul {{ $archiveLabel }}" value="{{ request('q') }}"></div>
        <div class="col-md-2"><input class="form-control" type="number" name="year" aria-label="Tahun" placeholder="Tahun" min="1000" max="9999" value="{{ request('year') }}"></div>
        <div class="col"><button class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
            <a class="btn btn-light" href="{{ route("archives.$archiveKey.index", $trash ? ['trash'=>1] : []) }}">Reset</a>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nomor</th><th>Judul</th><th>Tahun</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($documents as $document)
                <tr>
                    <td>{{ $document->number }}</td><td>{{ $document->title }}</td>
                    <td>{{ $document->year }}</td><td>{{ $document->document_date }}</td>
                    <td>
                    @if($trash)
                        <form method="post" data-confirm="Pulihkan arsip ini?" action="{{ route("archives.$archiveKey.restore", $document->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-primary">Pulihkan</button>
                        </form>
                    @else
                        <a href="{{ route("archives.$archiveKey.show", $document->id) }}">Detail <i class="bi bi-arrow-right"></i></a>
                    @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">Tidak ada arsip {{ $archiveLabel }} yang ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $documents->links('pagination::bootstrap-5') }}
</div>
@endsection

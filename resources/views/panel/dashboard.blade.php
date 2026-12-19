@extends('panel.layouts.app')
@section('title', 'Dashboard | FILEA')
@section('content')
<div class="pagetitle"><h1>Dashboard</h1></div>
<p class="text-muted">Selamat datang, {{ auth()->user()->nama }}.</p>
<section class="section dashboard">
    <div class="row">
        @foreach($visible as $key => $name)
            <div class="col-sm-6 col-xl">
                <a class="card info-card" href="{{ route("archives.$key.index") }}">
                    <div class="card-body">
                        <h2 class="card-title">{{ $name }} <span>| Arsip aktif</span></h2>
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-folder2-open fs-2 text-primary"></i>
                            <strong class="fs-3" data-category="{{ $key }}">{{ $counts[$key] ?? 0 }}</strong>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
        @if($usersCount !== null)
            <div class="col-sm-6 col-xl">
                <a href="{{ url('panel/user') }}" class="card info-card">
                    <div class="card-body">
                        <h2 class="card-title">Akun <span>| Semua pengguna</span></h2>
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-people fs-2 text-primary"></i>
                            <strong class="fs-3">{{ $usersCount }}</strong>
                        </div>
                    </div>
                </a>
            </div>
        @endif
    </div>
    <div class="card card-body">
        <h2 class="card-title">Arsip terbaru</h2>
        @forelse($recent as $item)
            <a class="d-flex gap-3 align-items-center border-top py-3" href="{{ route("archives.$item->category.show", $item->id) }}">
                <span class="badge bg-primary">{{ $visible[$item->category] }}</span>
                <span class="text-break">{{ $item->title }}<small class="d-block text-muted">{{ $item->number }}</small></span>
                <small class="ms-auto text-nowrap">{{ $item->document_date }}</small>
            </a>
        @empty
            <p class="text-muted">{{ $visible->isEmpty() ? 'Anda belum memiliki izin melihat arsip.' : 'Belum ada arsip aktif.' }}</p>
        @endforelse
        <div class="d-flex gap-2 flex-wrap mt-3">
            @foreach(\App\Models\Document::CATEGORIES as $key => $name)
                @can('create', [\App\Models\Document::class, $key])
                    <a class="btn btn-outline-primary" href="{{ route("archives.$key.create") }}">Unggah {{ $name }}</a>
                @endcan
            @endforeach
        </div>
    </div>
</section>
@endsection

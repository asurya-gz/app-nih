@extends('panel.layouts.app')
@section('title', 'Dashboard | FILEA')
@section('content')
<div class="pagetitle d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h1>Dashboard</h1>
        <p class="mb-0 text-secondary">Selamat datang, {{ auth()->user()->nama }}.</p>
    </div>
    @if(app()->environment('demo'))
        <strong class="badge bg-warning text-dark">Data simulasi</strong>
    @endif
</div>
<div class="stats">
    @foreach($visible as $key => $name)
        <a class="card metric {{ $key }}" href="{{ route("archives.$key.index") }}">
            <span class="metric-icon"><i class="bi bi-{{ ['lpa'=>'building','bap'=>'clipboard-check','proposal'=>'file-earmark-text'][$key] }}"></i></span>
            <div><span>{{ $name }}</span><strong data-category="{{ $key }}">{{ $counts[$key] ?? 0 }}</strong></div>
            <i class="bi bi-arrow-up-right"></i>
        </a>
    @endforeach
    @if($usersCount !== null)
        <a class="card metric users" href="{{ url('panel/user') }}">
            <span class="metric-icon"><i class="bi bi-people"></i></span>
            <div><span>Semua pengguna</span><strong>{{ $usersCount }}</strong></div>
            <i class="bi bi-arrow-up-right"></i>
        </a>
    @endif
</div>
<div class="overview">
    @if($visible->isNotEmpty())
        <section class="card card-body">
            <h2>Tren unggahan</h2>
            <p class="text-secondary">Arsip aktif menurut bulan unggah · WIB</p>
            @php($peak = max(1, max(array_column($series, 'total'))))
            <div class="plot" aria-label="Jumlah unggahan enam bulan terakhir">
                @foreach($series as $point)
                    <div class="month">
                        <strong>{{ $point['total'] }}</strong>
                        <div class="bar" style="height:{{ 70 * $point['total'] / $peak }}%"></div>
                        <small>{{ $point['label'] }}</small>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
    <section class="card card-body">
        <h2>Aksi cepat</h2>
        <p class="text-secondary">Pilih kategori untuk mengunggah PDF.</p>
        @php($canUpload = false)
        @foreach(\App\Models\Document::CATEGORIES as $key => $name)
            @can('create', [\App\Models\Document::class, $key])
                @php($canUpload = true)
                <a class="quick" href="{{ route("archives.$key.create") }}">
                    <i class="bi bi-cloud-arrow-up"></i> Unggah {{ $name }} <i class="bi bi-chevron-right ms-auto"></i>
                </a>
            @endcan
        @endforeach
        @unless($canUpload)
            <small>Hubungi admin untuk meminta izin unggah.</small>
        @endunless
    </section>
</div>
<section class="card card-body">
    <h2>Arsip terbaru</h2>
    @forelse($recent as $item)
        <a class="recent" href="{{ route("archives.$item->category.show", $item->id) }}">
            <span class="tag {{ $item->category }}">{{ $visible[$item->category] }}</span>
            <span>{{ $item->title }}<small>{{ $item->number }}</small></span>
            <time>{{ $item->document_date }}</time><i class="bi bi-chevron-right"></i>
        </a>
    @empty
        <p class="text-secondary my-3">{{ $visible->isEmpty() ? 'Anda belum memiliki izin melihat arsip.' : 'Belum ada arsip aktif.' }}</p>
    @endforelse
</section>
@endsection

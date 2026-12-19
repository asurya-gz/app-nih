@extends('panel.layouts.app')
@section('title', 'Log Aktivitas | FILEA')
@section('content')
<div class="pagetitle"><h1>Log Aktivitas</h1></div>
<p class="text-muted">Periksa aktivitas akun dan arsip. Waktu ditampilkan dalam WIB.</p>
@if($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif
@php
    $results = ['success' => 'Berhasil', 'denied' => 'Ditolak', 'failed' => 'Gagal'];
    $colors = ['success' => 'success', 'denied' => 'warning text-dark', 'failed' => 'danger'];
    $labels = [
        'auth.login' => 'Masuk', 'auth.logout' => 'Keluar',
        'account.created' => 'Tambah akun', 'account.updated' => 'Ubah akun',
        'account.deactivated' => 'Nonaktifkan akun', 'permissions.updated' => 'Ubah izin',
        'account.denied' => 'Akses akun', 'audit.denied' => 'Akses log',
        'archive.upload' => 'Unggah', 'archive.create' => 'Formulir unggah',
        'archive.update' => 'Ubah arsip', 'archive.delete' => 'Hapus arsip',
        'archive.restore' => 'Pulihkan', 'archive.download' => 'Unduh', 'archive.preview' => 'Pratinjau PDF',
        'archive.view' => 'Lihat detail', 'archive.viewAny' => 'Daftar arsip',
    ];
@endphp
<div class="card card-body pt-4">
    <form method="get" class="row g-3 mb-4">
        <label class="col-sm-6 col-lg-3">Dari tanggal
            <input class="form-control" type="date" name="from" value="{{ request('from') }}">
        </label>
        <label class="col-sm-6 col-lg-3">Sampai tanggal
            <input class="form-control" type="date" name="until" value="{{ request('until') }}">
        </label>
        @foreach(['user_id' => ['Pengguna', $users], 'action' => ['Tindakan', $actions->mapWithKeys(fn ($code) => [$code => $labels[$code] ?? $code])], 'category' => ['Kategori', $categories], 'result' => ['Hasil', $results]] as $field => [$caption, $options])
            <label class="col-sm-6 col-lg-3">{{ $caption }}
                <select name="{{ $field }}" class="form-select">
                    <option value="">Semua</option>
                    @foreach($options as $value => $label)
                        <option value="{{ $value }}" @selected((string) request($field) === (string) $value)>{{ $label }}{{ $field === 'user_id' ? " (#$value)" : '' }}</option>
                    @endforeach
                </select>
            </label>
        @endforeach
        <div class="col-lg-6 align-self-end">
            <button class="btn btn-primary">Terapkan filter</button>
            <a href="{{ route('activity.index') }}" class="btn btn-light">Reset</a>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Waktu (WIB)</th><th>Pengguna</th><th>Tindakan</th><th>Objek</th><th>Hasil</th></tr></thead>
            <tbody>
            @forelse($logs as $entry)
                <tr>
                    <td class="text-nowrap">{{ \Carbon\CarbonImmutable::parse($entry->created_at, 'UTC')->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</td>
                    <td>{{ $entry->nama ?? 'Tanpa akun' }} {{ $entry->user_id ? "#$entry->user_id" : '' }}</td>
                    <td>{{ $labels[$entry->action] ?? $entry->action }}</td>
                    <td>{{ $categories[$entry->category] ?? ($entry->object_id ? 'Akun' : '—') }} {{ $entry->object_id ? "#$entry->object_id" : '' }}</td>
                    <td><span class="badge bg-{{ $colors[$entry->result] ?? 'secondary' }}">{{ $results[$entry->result] ?? $entry->result }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-4">Tidak ada aktivitas yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $logs->links('pagination::bootstrap-5') }}
</div>
@endsection

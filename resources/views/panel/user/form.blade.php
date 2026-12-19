@extends('panel.layouts.app')
@section('title', 'Pengaturan Akun | FILEA')
@section('content')
<div class="pagetitle"><h1>{{ $account->exists ? 'Edit Akun' : 'Tambah Akun' }}</h1></div>
<form method="post" class="card card-body pt-4" autocomplete="off">
    @csrf
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif
    <div class="row g-3">
        <label class="col-md-6">Nama
            <input class="form-control" name="nama" value="{{ old('nama', $account->nama) }}" required>
        </label>
        <label class="col-md-6">Email
            <input class="form-control" type="email" name="email" value="{{ old('email', $account->email) }}" required>
        </label>
        <label class="col-md-6">Kata sandi
            <input class="form-control" type="password" name="password" minlength="8" autocomplete="new-password" @required(!$account->exists)>
            <small>Minimal 8 karakter. {{ $account->exists ? 'Kosongkan jika tidak diubah.' : '' }}</small>
        </label>
        <label class="col-md-3">Peran
            <select class="form-select" name="role">
                <option value="karyawan">Pegawai</option>
                <option value="admin" @selected(old('role', $account->role) === 'admin')>Admin</option>
            </select>
        </label>
        <label class="col-md-3">Status
            <select class="form-select" name="is_active">
                <option value="1">Aktif</option>
                <option value="0" @selected(!old('is_active', $account->is_active))>Nonaktif</option>
            </select>
        </label>
    </div>
    <h2 class="card-title">Hak akses pegawai</h2>
    <p>Admin memiliki semua izin. Untuk mengubah atau mengunduh, centang juga Lihat. Pegawai hanya dapat mengubah unggahan sendiri.</p>
    <div class="table-responsive">
        <table class="table align-middle">
            <tbody>
            @foreach($groups as $category => $permissions)
                <tr><th scope="row">{{ $category }}</th>
                @foreach($permissions as $permission)
                    <td><label>
                        <input class="form-check-input" type="checkbox" name="permission_id[]" value="{{ $permission->id }}"
                            @checked(in_array($permission->id, (array) old('permission_id', session()->hasOldInput() ? [] : $selected)))>
                        {{ $permission->nama }}
                    </label></td>
                @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div><button class="btn btn-primary">Simpan</button> <a class="btn btn-light" href="{{ url('panel/user') }}">Batal</a></div>
</form>
@endsection

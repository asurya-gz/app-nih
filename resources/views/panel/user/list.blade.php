@extends('panel.layouts.app')

@section('title', 'Akun | FILEA')

@section('content')

    <div class="pagetitle">
        <h1>Manajemen Akun</h1>
    </div>

  <section class="section">
    <div class="row">

      <div class="col-lg-12">
        @include('_message')

        <div class="card">
          <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="card-title">Daftar Akun</h5>
                    <form action="{{ url('panel/user') }}" method="GET" class="d-flex" style="margin-top: 10px;">
                      <input type="search" aria-label="Cari akun" name="search" class="form-control form-control-sm" placeholder="Cari" value="{{ request('search') }}" style="max-width: 230px;" onkeydown="if(event.key === 'Enter'){this.form.submit();}">
                      <button class="btn btn-light ms-2">Cari</button>
                  </form>
                </div>
              <div class="col-md-6" style="text-align: right;">
                  <a class="btn btn-primary" style="margin-top: 10px;" href="{{ url('panel/user/add') }}">Tambah Akun</a>
              </div>

            </div>
            <div class="table-responsive"><table class="table">
              <thead>
                <tr>

                  <th scope="col">Nama</th>
                  <th scope="col">Email</th>
                  <th>Peran</th><th>Status</th><th scope="col">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($getRecord as $value)
                <tr>


                  <td>{{ $value->nama }}</td>
                  <td>{{ $value->email }}</td>
                  <td>{{ $value->role === 'admin' ? 'Admin' : 'Pegawai' }}</td>
                  <td>{{ $value->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                  <td>
                    <a href="{{ url('panel/user/edit/'.$value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    @if($value->is_active && $value->id !== auth()->id())
                      <form class="d-inline" method="post" action="{{ route('user.delete', $value->id) }}" data-confirm="Nonaktifkan akun ini?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">Nonaktifkan</button>
                      </form>
                    @endif
                  </td>
                </tr>

                @endforeach
              </tbody>
            </table></div>
            <div class="d-flex justify-content-center">
              {{ $getRecord->links('pagination::bootstrap-4') }}
          </div>

          </div>
        </div>

      </div>
    </div>
  </section>
@endsection

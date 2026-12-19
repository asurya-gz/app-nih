@extends('panel.layouts.app')

@section('title', 'Akun | Edit | FILEA')

@section('content')
  
    <div class="pagetitle">
        <h1>Edit Akun</h1>
    </div>
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit Akun</h5>

              <form action="" method="POST">
                @csrf
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Nama</label>
                  <div class="col-sm-12">
                    <input type="text" name="nama" value="{{ $getRecord->nama }}" required class="form-control">
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Email</label>
                  <div class="col-sm-12">
                    <input type="text" name="email" value="{{ $getRecord->email }}" required class="form-control">
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Password</label>
                  <div class="col-sm-12">
                    <input type="text" name="password" class="form-control">
                    (Masukkan Password baru apabila ingin merubah Password lama)
                  </div>
                </div>

                <div class="row mb-3">
                  <label style="display: block; margin-bottom: 20px;" for="inputText" class="col-sm-12 col-form-label">Hak Akses</label>

                  @foreach($getPermission as $value)
                  <div class="row" style="margin-bottom: 20px;">

                    <div class="col-md-3">
                      {{ $value['nama'] }}
                    </div>
                    <div class="col-md-9">
                      <div class="row">
                        @foreach($value['group'] as $group)
                          @php
                            $checked = '';
                          @endphp

                          @foreach($getUserPermission as $user)
                            @if($user->permission_id == $group['id'])
                            @php
                              $checked = 'checked';
                            @endphp
                            @endif
                          @endforeach

                        <div class="col-md-4">
                            <label><input type="checkbox" {{ $checked }} value="{{ $group['id'] }}" name="permission_id[]">{{ $group['nama'] }}</label>
                        </div>
                        @endforeach
                      </div>
                    </div>
                  </div>
                  <hr>
                  @endforeach
                </div>

                <div class="row mb-3">
                  <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('panel/user') }}" class="btn btn-secondary">Kembali</a>
                  </div>
                </div>

              </form>

            </div>
          </div>

        </div>
      </div>
    </section>

@endsection
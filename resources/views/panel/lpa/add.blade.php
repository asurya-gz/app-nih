@extends('panel.layouts.app')

@section('title', 'Buku Tanah | Tambah | ARCHIVIO')

@section('content')
  
    <div class="pagetitle">
        <h1>Tambah Data Laporan Penilaian Aset</h1>
    </div>
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambah Data Buku Tanah</h5>

              <form action="" method="POST" autocomplete="off">
                @csrf
                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Nomor Urut Tanah</label>
                  <div class="col-sm-12">
                    <input type="text" name="nomor_tanah" class="form-control" value="{{ old('nomor_tanah') }}">
                    <div style="color:red">{{ $errors->first('nomor_tanah') }}</div>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="hak_id" class="col-sm-12 col-form-label">Jenis Hak</label>
                  <div class="col-sm-12">
                    <select name="hak_id" id="hak_id" class="form-control">
                      <option value="" selected disabled>-- Pilih Jenis Hak --</option>
                      @foreach ($hak as $h)
                          <option value="{{ $h->id }}" {{ old('hak_id') == $h->id ? 'selected' : '' }}>{{ $h->jenis_hak }}</option>
                      @endforeach
                  </select>
                  <div style="color:red">{{ $errors->first('hak_id') }}</div>
                  
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="wilayah_id" class="col-sm-12 col-form-label">Wilayah</label>
                  <div class="col-sm-12">
                    <select name="wilayah_id" id="wilayah_id" class="form-control">
                      <option value="" selected disabled>-- Pilih Wilayah --</option>
                      @foreach ($wilayah as $w)
                        <option value="{{ $w->id }}" {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>{{ $w->nama }}</option>
                      @endforeach
                    </select>
                    <div style="color:red">{{ $errors->first('wilayah_id') }}</div>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Tahun</label>
                  <div class="col-sm-12">
                    <input name="tahun" id="tahun" class="form-control" value="{{ old('tahun') }}">
                    <div style="color:red">{{ $errors->first('tahun') }}</div>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Ruang</label>
                  <div class="col-sm-12">
                    <input type="text" name="ruang" class="form-control" value="{{ old('ruang') }}">
                    <div style="color:red">{{ $errors->first('ruang') }}</div>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Lemari</label>
                  <div class="col-sm-12">
                    <input type="text" name="lemari" class="form-control" value="{{ old('lemari') }}">
                    <div style="color:red">{{ $errors->first('lemari') }}</div>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Bagian</label>
                  <div class="col-sm-12">
                    <select name="bagian" class="form-control">
                      <option value="" selected disabled>-- Pilih Bagian --</option>
                      <option value="1" {{ old('bagian') == 1 ? 'selected' : '' }}>Kiri</option>
                      <option value="2" {{ old('bagian') == 2 ? 'selected' : '' }}>Kanan</option>
                    </select>
                    <div style="color:red">{{ $errors->first('bagian') }}</div>
                  </div>
                </div>

                <div class="row mb-3">
                  <label for="inputText" class="col-sm-12 col-form-label">Rak</label>
                  <div class="col-sm-12">
                    <select name="rak" class="form-control">
                      <option value="" selected disabled>-- Pilih Rak --</option>
                      <option value="1" {{ old('rak') == 1 ? 'selected' : '' }}>Atas</option>
                      <option value="2" {{ old('rak') == 2 ? 'selected' : '' }}>Tengah</option>
                      <option value="3" {{ old('rak') == 3 ? 'selected' : '' }}>Bawah</option>
                    </select>
                    <div style="color:red">{{ $errors->first('rak') }}</div>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-12">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ url('panel/bukutanah') }}" class="btn btn-secondary">Kembali</a>
                  </div>
                </div>

              </form>

            </div>
          </div>

        </div>
      </div>
    </section>

@endsection

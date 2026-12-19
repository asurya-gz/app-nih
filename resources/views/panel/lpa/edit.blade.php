@extends('panel.layouts.app')

@section('title', 'Buku Tanah | Edit | ARCHIVIO')

@section('content')

    <div class="pagetitle">
        <h1>Edit Data Buku Tanah</h1>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Edit Data Buku Tanah</h5>

                        <form action="{{ route('bukutanah.update', $getRecord->id) }}" method="POST" autocomplete="off">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label for="nomor_tanah" class="col-sm-12 col-form-label">Nomor Urut Tanah</label>
                                <div class="col-sm-12">
                                    <input type="text" name="nomor_tanah" value="{{ old('nomor_tanah', $getRecord->nomor_tanah) }}" required class="form-control">
                                    <div style="color:red">{{ $errors->first('nomor_tanah') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="hak_id" class="col-sm-12 col-form-label">Jenis Hak</label>
                                <div class="col-sm-12">
                                    <select name="hak_id" required class="form-control">
                                        <option value="" disabled>-- Pilih Jenis Hak --</option>
                                        @foreach ($hak as $h)
                                            <option value="{{ $h->id }}" {{ old('hak_id', $getRecord->hak_id) == $h->id ? 'selected' : '' }}>{{ $h->jenis_hak }}</option>
                                        @endforeach
                                    </select>
                                    <div style="color:red">{{ $errors->first('hak_id') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="wilayah_id" class="col-sm-12 col-form-label">Wilayah</label>
                                <div class="col-sm-12">
                                    <select name="wilayah_id" required class="form-control">
                                        <option value="" disabled>-- Pilih Wilayah --</option>
                                        @foreach ($wilayah as $w)
                                            <option value="{{ $w->id }}" {{ old('wilayah_id', $getRecord->wilayah_id) == $w->id ? 'selected' : '' }}>{{ $w->nama }}</option>
                                        @endforeach
                                    </select>
                                    <div style="color:red">{{ $errors->first('wilayah_id') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="tahun" class="col-sm-12 col-form-label">Tahun</label>
                                <div class="col-sm-12">
                                    <input type="text" name="tahun" value="{{ old('tahun', $getRecord->tahun) }}" required class="form-control">
                                    <div style="color:red">{{ $errors->first('tahun') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="ruang" class="col-sm-12 col-form-label">Ruang</label>
                                <div class="col-sm-12">
                                    <input type="text" name="ruang" value="{{ old('ruang', $getRecord->ruang) }}" required class="form-control">
                                    <div style="color:red">{{ $errors->first('ruang') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="lemari" class="col-sm-12 col-form-label">Lemari</label>
                                <div class="col-sm-12">
                                    <input type="text" name="lemari" value="{{ old('lemari', $getRecord->lemari) }}" required class="form-control">
                                    <div style="color:red">{{ $errors->first('lemari') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="bagian" class="col-sm-12 col-form-label">Bagian</label>
                                <div class="col-sm-12">
                                    <select name="bagian" required class="form-control">
                                        <option value="1" {{ old('bagian', $getRecord->bagian) == 1 ? 'selected' : '' }}>Kiri</option>
                                        <option value="2" {{ old('bagian', $getRecord->bagian) == 2 ? 'selected' : '' }}>Kanan</option>
                                    </select>
                                    <div style="color:red">{{ $errors->first('bagian') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="rak" class="col-sm-12 col-form-label">Rak</label>
                                <div class="col-sm-12">
                                    <select name="rak" required class="form-control">
                                        <option value="1" {{ old('rak', $getRecord->rak) == 1 ? 'selected' : '' }}>Atas</option>
                                        <option value="2" {{ old('rak', $getRecord->rak) == 2 ? 'selected' : '' }}>Tengah</option>
                                        <option value="3" {{ old('rak', $getRecord->rak) == 3 ? 'selected' : '' }}>Bawah</option>
                                    </select>
                                    <div style="color:red">{{ $errors->first('rak') }}</div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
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

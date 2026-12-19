@extends('panel.layouts.app')

@section('title', 'Buku Tanah | ARCHIVIO')

@section('content')

<div class="pagetitle">
    <h1>Pencarian Buku Tanah</h1>
</div>

<section class="section">
    <div class="row">

        <div class="col-lg-12">
            @include('_message')

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="card-title">List Buku Tanah</h5>
                            <form action="{{ url('panel/bukutanah') }}" method="GET" class="d-flex" style="margin-top: 10px;">
                                <!-- Kolom pencarian dengan lebar terbatas -->
                                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari" value="{{ request('search') }}" style="max-width: 230px;" onkeydown="if(event.key === 'Enter'){this.form.submit();}">
                            </form>
                        </div>
                        <div class="col-md-6" style="text-align: right;">
                            @if(auth()->user()->permissions->contains('id', 11)) <!-- ID 10 untuk tambah Buku Tanah -->
                            <a class="btn btn-primary" style="margin-top: 10px;" href="{{ url('panel/bukutanah/add') }}">Tambah Data</a>
                            @endif
                        </div>
                    </div>

                    <!-- Table with stripped rows -->
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Nomor Urut Tanah</th>
                                <th scope="col">Jenis Hak</th>
                                <th scope="col">Wilayah</th>
                                <th scope="col">Tahun</th>
                                <th scope="col">Ruang</th>
                                <th scope="col">Lemari</th>
                                <th scope="col">Bagian</th>
                                <th scope="col">Rak</th>
                                @if(auth()->user()->permissions->contains('id', 11))
                                <th scope="col">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($getRecord as $value)
                            <tr>
                                <td>{{ $value->nomor_tanah }}</td>
                                <td>{{ $value->hak ? $value->hak->jenis_hak : 'Tidak ada Jenis Hak' }}</td>
                                <td>{{ $value->wilayah ? $value->wilayah->nama : 'Tidak ada Wilayah' }}</td>
                                <td>{{ $value->tahun }}</td>
                                <td>{{ $value->ruang }}</td>
                                <td>{{ $value->lemari }}</td>
                                <td>{{ $value->bagian_name }}</td>
                                <td>{{ $value->rak_name }}</td>
                                <td>
                                    @if(auth()->user()->permissions->contains('id', 11))
                                    <a href="{{ url('panel/bukutanah/edit/'.$value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                    @endif

                                    @if(auth()->user()->permissions->contains('id', 11))
                                    <!-- Tombol Hapus yang membuka modal -->
                                    <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="{{ $value->id }}" data-name="{{ $value->nomor_tanah }}">
                                        Hapus
                                    </button> 
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>                                        
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $getRecord->links('pagination::bootstrap-4') }}
                    </div>  
                    <!-- End Table with stripped rows -->

                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Menambahkan event listener untuk setiap tombol Hapus
        const deleteButtons = document.querySelectorAll('.btn-delete');
  
        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const bukutanahId = this.getAttribute('data-id'); // Ambil ID user dari atribut data-id
                const bukutanahNomor = this.getAttribute('data-nomor_tanah'); // Ambil nama user dari atribut data-name
  
                // Menampilkan SweetAlert2 untuk konfirmasi
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: `Anda akan menghapus data. Data tidak dapat dikembalikan setelah dihapus!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Jika user mengonfirmasi, kirimkan permintaan DELETE menggunakan fetch
                        fetch(`/panel/bukutanah/delete/${bukutanahId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}', // Pastikan CSRF token disertakan
                            }
                        })
                        .then(response => {
                            if (response.ok) {
                                Swal.fire('Dihapus!', 'Data telah dihapus.', 'success')
                                    .then(() => {
                                        window.location.reload(); // Refresh halaman setelah penghapusan
                                    });
                            } else {
                                Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus data.', 'error');
                            }
                        })
                        .catch(error => {
                            Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus data.', 'error');
                        });
                    }
                });
            });
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
    // Mendapatkan input pencarian
    const searchInput = document.getElementById('search-input');

    // Menambahkan event listener untuk menangani tombol Enter
    searchInput.addEventListener('keydown', function(event) {
      // Jika tombol yang ditekan adalah Enter
      if (event.key === 'Enter') {
        this.form.submit();  // Submit form secara otomatis
      }
    });
  });
</script>

@endsection

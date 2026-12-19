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
                    <h5 class="card-title">List Akun</h5>
                    <form action="{{ url('panel/user') }}" method="GET" class="d-flex" style="margin-top: 10px;">
                      <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari" value="{{ request('search') }}" style="max-width: 230px;" onkeydown="if(event.key === 'Enter'){this.form.submit();}">
                  </form>
                </div>
              <div class="col-md-6" style="text-align: right;">
                  <a class="btn btn-primary" style="margin-top: 10px;" href="{{ url('panel/user/add') }}">Tambah Akun</a>
              </div>
              
            </div>
            <table class="table table-striped">
              <thead>
                <tr>
                  {{-- <th scope="col">#</th> --}}
                  <th scope="col">Nama</th>
                  <th scope="col">Email</th>
                  <th scope="col">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($getRecord as $value)
                <tr>
                  {{-- @if ($value->nama !== 'Admin') --}}
                  {{-- <th scope="row">{{ $value->id }}</th> --}}
                  <td>{{ $value->nama }}</td>
                  <td>{{ $value->email }}</td>
                  <td>
                    <a href="{{ url('panel/user/edit/'.$value->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="{{ $value->id }}" data-name="{{ $value->nama }}">
                      Hapus
                  </button>                  
                  </td>
                </tr>
                {{-- @endif --}}
                @endforeach
              </tbody>
            </table>
            <div class="d-flex justify-content-center">
              {{ $getRecord->links('pagination::bootstrap-4') }}
          </div>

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
              const userId = this.getAttribute('data-id'); // Ambil ID user dari atribut data-id
              const userName = this.getAttribute('data-name'); // Ambil nama user dari atribut data-name

              // Menampilkan SweetAlert2 untuk konfirmasi
              Swal.fire({
                  title: 'Yakin ingin menghapus?',
                  text: `Anda akan menghapus akun ${userName}. Data tidak dapat dikembalikan setelah dihapus!`,
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Ya, hapus!',
                  cancelButtonText: 'Batal'
              }).then((result) => {
                  if (result.isConfirmed) {
                      // Jika user mengonfirmasi, kirimkan permintaan DELETE menggunakan fetch
                      fetch(`/panel/user/delete/${userId}`, {
                          method: 'DELETE',
                          headers: {
                              'X-CSRF-TOKEN': '{{ csrf_token() }}', // Pastikan CSRF token disertakan
                          }
                      })
                      .then(response => {
                          if (response.ok) {
                              Swal.fire('Dihapus!', 'Akun telah dihapus.', 'success')
                                  .then(() => {
                                      window.location.reload(); // Refresh halaman setelah penghapusan
                                  });
                          } else {
                              Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus akun.', 'error');
                          }
                      })
                      .catch(error => {
                          Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus akun.', 'error');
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
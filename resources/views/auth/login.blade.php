<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login | FILEA</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ url('') }}/assets/logoArchivioFavIcon.png" rel="icon">
  <link href="{{ url('') }}/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ url('') }}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ url('') }}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ url('') }}/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="{{ url('') }}/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="{{ url('') }}/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="{{ url('') }}/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="{{ url('') }}/assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ url('') }}/assets/css/style.css" rel="stylesheet">
</head>

<style>
  body {
    background-image: url('/assets/BPNPati.jpeg');
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
  }

  .overlay {
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(2, 61, 156, 0.5);
    }
  
</style>

<body>
<div class="overlay">
  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="card mb-3">

                <div class="card-body" style="width: 400px;">

                    <div class="d-flex py-2">
                          {{-- <img src="{{ url('') }}/assets/.png" alt="" style="width: 40px; height: 40px; margin-left: 90px; margin-top:12px;"> --}}
                          <h5 class="card-title text-center pb-0 fs-4" style="margin-left: 10px;">FILEA</h5>
                      </div><!-- End Logo -->

                  <div class="pb-2">
                    {{-- <img src="{{ url('') }}/assets/.png" alt="" style="width: 100px; height: 100px; justify-content: center; align-items: center; margin-left: 125px"> --}}
                    <h5 class="card-title text-center pb-0 fs-4">Kantor Jasa Penilai Publik</h5>
                    <p class="text-center small">Kabupaten Bogor</p>
                  </div>

                  @include('_message')

                  <form class="row g-3" action="" method="post">
                    {{ csrf_field() }}
                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Email</label>
                      <div class="input-group">
                          <span class="input-group-text" id="inputGroupPrepend">@</span>
                          <input type="text" name="email" class="form-control" id="email" value="{{ old('email') }}">
                      </div>
                      @if ($errors->has('email'))
                          <div class="text-danger" style="font-size: 13px;">
                              {{ $errors->first('email') }}
                          </div>
                      @endif
                  </div>
                  

                  <div class="col-12">
                    <label for="yourPassword" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password">
                    @if ($errors->has('password'))
                        <div class="text-danger" style="font-size: 13px;">
                            {{ $errors->first('password') }}
                        </div>
                    @endif
                </div>
                

                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                    </div>
                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ url('') }}/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="{{ url('') }}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{ url('') }}/assets/vendor/chart.js/chart.umd.js"></script>
  <script src="{{ url('') }}/assets/vendor/echarts/echarts.min.js"></script>
  <script src="{{ url('') }}/assets/vendor/quill/quill.js"></script>
  <script src="{{ url('') }}/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="{{ url('') }}/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="{{ url('') }}/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="{{ url('') }}/assets/js/main.js"></script>
</div>
</body>

</html>
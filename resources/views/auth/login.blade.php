<!doctype html>
<html lang="id">
<head>
    @include('panel.layouts.head')
    <title>Masuk | FILEA</title>
</head>
<body class="login">
    <main class="signin">
        <section class="art">
            @include('panel.layouts.brand')
            <div>
                <p class="eyebrow">KJPP Region Bekasi</p>
                <h1>Arsip penilaian<br>dalam satu tempat.</h1>
            </div>
            <img src="{{ asset('assets/filea-folders.svg') }}" alt="">
        </section>
        <section class="credentials">
            <form method="post" action="{{ route('auth.login') }}">
                @csrf
                <div class="mobile-only">@include('panel.layouts.brand')</div>
                <h2>Masuk ke FILEA</h2>
                <p>Gunakan akun yang dibuat oleh admin.</p>
                @include('_message')
                <label for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="nama@contoh.com" required>
                <label for="password">Kata sandi</label>
                <div class="position-relative">
                    <input class="form-control pe-5" type="password" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" id="reveal" class="icon-btn" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-4">Masuk <i class="bi bi-arrow-right ms-2"></i></button>
            </form>
        </section>
    </main>
</body>
</html>

<!doctype html>
<html lang="id">
<head>
    @include('panel.layouts.head')
    <title>@yield('title', 'FILEA')</title>
    @yield('style')
</head>
<body>
    @include('panel.layouts.sidebar')
    <button class="veil" aria-label="Tutup menu" hidden></button>
    <div class="workspace">
        @include('panel.layouts.header')
        <main class="main">
            @yield('content')
        </main>
        <footer>FILEA &nbsp; / &nbsp; KJPP Region Bekasi</footer>
    </div>
    <dialog id="confirm-action" aria-labelledby="question">
        <form method="dialog">
            <h2 id="question"></h2>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <button class="btn btn-light" value="cancel" autofocus>Batal</button>
                <button class="btn btn-primary" value="yes">Lanjutkan</button>
            </div>
        </form>
    </dialog>
    @yield('script')
</body>
</html>

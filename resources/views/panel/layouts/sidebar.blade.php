<aside id="sidebar" aria-label="Menu utama">
    <div class="d-flex align-items-center justify-content-between">
        @include('panel.layouts.brand')
        <button type="button" class="icon-btn mobile-only" id="close-menu" aria-label="Tutup menu"><i class="bi bi-x-lg"></i></button>
    </div>
    <nav>
        <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <i class="bi bi-grid"></i>Dashboard
        </a>
        @php($icons = ['lpa' => 'building', 'bap' => 'clipboard-check', 'proposal' => 'file-earmark-text'])
        @foreach(\App\Models\Document::CATEGORIES as $category => $label)
            @php($view = auth()->user()->can('viewAny', [\App\Models\Document::class, $category]))
            @if($view || auth()->user()->can('create', [\App\Models\Document::class, $category]))
                <a href="{{ route('archives.'.$category.($view ? '.index' : '.create')) }}" @if(request()->routeIs("archives.$category.*")) aria-current="page" @endif>
                    <i class="bi bi-{{ $icons[$category] }}"></i>{{ $view ? $label : 'Unggah '.$label }}
                </a>
            @endif
        @endforeach
        @if(auth()->user()->role === 'admin')
            <small>Administrasi</small>
            <a href="{{ url('panel/user') }}" @if(request()->is('panel/user*')) aria-current="page" @endif><i class="bi bi-people"></i>Akun</a>
            <a href="{{ route('activity.index') }}" @if(request()->routeIs('activity.index')) aria-current="page" @endif><i class="bi bi-clock-history"></i>Log Aktivitas</a>
        @endif
    </nav>
    <a class="signout" href="{{ route('logout') }}"><i class="bi bi-box-arrow-left"></i>Keluar</a>
</aside>

<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'dashboard') collapsed @endif " href="{{ url('panel/dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      @foreach(\App\Models\Document::CATEGORIES as $category => $label)
        @if(Route::has("archives.$category.index") && auth()->user()->can('viewAny', [\App\Models\Document::class, $category]))
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs("archives.$category.*") ? '' : 'collapsed' }}" href="{{ route("archives.$category.index") }}">
              <i class="bi bi-book"></i><span>{{ $label }}</span>
            </a>
          </li>
        @elseif(Route::has("archives.$category.create") && auth()->user()->can('create', [\App\Models\Document::class, $category]))
          <li class="nav-item"><a class="nav-link" href="{{ route("archives.$category.create") }}">Unggah {{ $label }}</a></li>
        @endif
      @endforeach

      @if(auth()->user()->role === 'admin')
        <li class="nav-heading">Pengaturan</li>
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'user') collapsed @endif " href="{{ url('panel/user') }}">
                <i class="bi bi-person"></i>
                <span>Akun</span>
            </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('activity.index') ? '' : 'collapsed' }}" href="{{ route('activity.index') }}">
            <i class="bi bi-clock-history"></i><span>Log Aktivitas</span>
          </a>
        </li>
      @endif

    </ul>

  </aside>

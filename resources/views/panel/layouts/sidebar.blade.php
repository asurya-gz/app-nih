<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'dashboard') collapsed @endif " href="{{ url('panel/dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li>

      @if(auth()->user()->permissions->pluck('id')->intersect([0, 1, 2])->isNotEmpty())
        <li class="nav-heading">Pencarian</li>
      @endif


      <!-- LPA -->
      @if(auth()->user()->permissions->contains('id', 0))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'lpa') collapsed @endif " href="{{ url('panel/lpa') }}">
          <i class="bi bi-book"></i>
          <span>LPA</span>
        </a>
      </li>
      @endif

      <!-- BAP -->
      @if(auth()->user()->permissions->contains('id', 1))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'bap') collapsed @endif " href="{{ url('panel/bap') }}">
          <i class="bi bi-book"></i>
          <span>BAP</span>
        </a>
      </li>
      @endif

      <!-- Proposal -->
      @if(auth()->user()->permissions->contains('id', 2))
      <li class="nav-item">
        <a class="nav-link @if(Request::segment(2) != 'proposal') collapsed @endif " href="{{ url('panel/proposal') }}">
          <i class="bi bi-book"></i>
          <span>Proposal</span>
        </a>
      </li>
      @endif


      @if(auth()->user()->role === 'admin')
        <li class="nav-heading">Pengaturan</li>
        <li class="nav-item">
            <a class="nav-link @if(Request::segment(2) != 'user') collapsed @endif " href="{{ url('panel/user') }}">
                <i class="bi bi-person"></i>
                <span>Akun</span>
            </a>
        </li>
      @endif


    </ul>

  </aside>

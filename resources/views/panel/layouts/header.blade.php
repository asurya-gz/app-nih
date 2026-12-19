<header class="topbar">
    <button type="button" id="open-menu" class="icon-btn mobile-only" aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu"><i class="bi bi-list"></i></button>
    <span class="office"><i class="bi bi-building"></i> KJPP Region Bekasi</span>
    <div class="profile">
        <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span>
        <div><strong>{{ auth()->user()->nama }}</strong><small>{{ auth()->user()->role === 'admin' ? 'Admin' : 'Pegawai' }}</small></div>
    </div>
</header>

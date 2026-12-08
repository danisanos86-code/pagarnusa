<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                        <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="Logo Pagar Nusa" style="height: 38px; width: 38px; object-fit: contain;">
                        <div style="line-height: 1.1;">
                            <span style="font-size: 0.95rem; font-weight: 800; color: #0f6b32; display: block;">PAGAR NUSA</span>
                            <small style="font-size: 0.68rem; color: #6c757d;">Kec. Rogojampi</small>
                        </div>
                    </a>
                </div>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-item {{ Request::is('admin') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-title">Manajemen Anggota</li>
                <li class="sidebar-item {{ (Request::is('admin/anggota*') && request('jenis', 'pagar_nusa') === 'pagar_nusa') ? 'active' : '' }}">
                    <a href="{{ route('anggota.index', ['jenis' => 'pagar_nusa']) }}" class='sidebar-link'>
                        <i class="bi bi-people-fill"></i>
                        <span>Pendaftaran Pagar Nusa</span>
                    </a>
                </li>
                <li class="sidebar-item {{ (Request::is('admin/anggota*') && request('jenis') === 'imtihan') ? 'active' : '' }}">
                    <a href="{{ route('anggota.index', ['jenis' => 'imtihan']) }}" class='sidebar-link'>
                        <i class="bi bi-award-fill"></i>
                        <span>Pendaftaran Imtihan</span>
                    </a>
                </li>

                <li class="sidebar-title">Konten & Pengaturan</li>
                <li class="sidebar-item {{ Request::is('admin/artikel*') ? 'active' : '' }}">
                    <a href="{{ route('artikel.index') }}" class='sidebar-link'>
                        <i class="bi bi-newspaper"></i>
                        <span>News / Berita</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/video*') ? 'active' : '' }}">
                    <a href="{{ route('video.index') }}" class='sidebar-link'>
                        <i class="bi bi-camera-reels-fill"></i>
                        <span>Video</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/setting*') ? 'active' : '' }}">
                    <a href="{{ route('header') }}" class='sidebar-link'>
                        <i class="bi bi-gear"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/qris*') ? 'active' : '' }}">
                    <a href="{{ route('qris.index') }}" class='sidebar-link'>
                        <i class="bi bi-qr-code-scan"></i>
                        <span>QRIS Pembayaran</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/profile_admin*') ? 'active' : '' }}">
                    <a href="{{ route('profile_admin') }}" class='sidebar-link'>
                        <i class="bi bi-person-fill-gear"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('logout') }}" class='sidebar-link'>
                        <i class="bi bi-box-arrow-in-left"></i>
                        <span>Log Out</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>

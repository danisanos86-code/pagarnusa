<ul class="nav nav-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request()->routeIs('header') ? 'active' : '' }}" href="{{ route('header') }}" role="tab">Header</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request()->routeIs('setting_tentang_kami.*') ? 'active' : '' }}" href="{{ route('setting_tentang_kami.index') }}" role="tab">Sejarah</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request()->routeIs('embed_link') ? 'active' : '' }}" href="{{ route('embed_link') }}" role="tab">Embed Link & Pendaftaran</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request()->routeIs('setting_kontak_kami.*') ? 'active' : '' }}" href="{{ route('setting_kontak_kami.index') }}" role="tab">Kontak Kami</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ request()->routeIs('qris.*') ? 'active' : '' }}" href="{{ route('qris.index') }}" role="tab">QRIS Pembayaran</a>
    </li>
</ul>

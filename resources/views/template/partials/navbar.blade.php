<!--====== NAVBAR NINE PART START ======-->
<section class="navbar-area navbar-nine">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg">
                    <a class="navbar-brand navbar-brand-pn" href="{{ route('home') }}">
                        <span class="brand-logo-wrap">
                            <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="Logo Pagar Nusa" class="logo-pn">
                        </span>
                        <span class="brand-text">
                            <span class="brand-title">PAGAR NUSA</span>
                            <span class="brand-subtitle">Kecamatan Rogojampi</span>
                        </span>
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNine"
                        aria-controls="navbarNine" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="toggler-icon"></span>
                        <span class="toggler-icon"></span>
                        <span class="toggler-icon"></span>
                    </button>

                    @php
                        $isHome = request()->routeIs('home');
                    @endphp
                    <div class="collapse navbar-collapse justify-content-end" id="navbarNine">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="{{ $isHome ? 'page-scroll active' : '' }}" href="{{ $isHome ? '#hero-area' : url('/#hero-area') }}">Beranda</a>
                            </li>
                            <li class="nav-item">
                                <a class="{{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}" href="javascript:void(0)" data-bs-toggle="collapse" data-bs-target="#sub-nav-pendaftaran" aria-expanded="false" aria-controls="sub-nav-pendaftaran">
                                    Pendaftaran <i class="lni lni-chevron-down"></i>
                                </a>
                                <ul class="sub-menu collapse" id="sub-nav-pendaftaran">
                                    <li>
                                        <a href="{{ route('pendaftaran.pagar_nusa') }}">
                                            <i class="lni lni-users"></i> Pendaftaran Pagar Nusa
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pendaftaran.imtihan') }}">
                                            <i class="lni lni-graduation"></i> Pendaftaran Imtihan Kenaikan Tingkat
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="{{ $isHome ? 'page-scroll' : (request()->routeIs('artikel') ? 'active' : '') }}" href="{{ $isHome ? '#blog' : url('/#blog') }}">News</a>
                            </li>
                            <li class="nav-item">
                                <a class="{{ $isHome ? 'page-scroll' : '' }}" href="{{ $isHome ? '#contact' : url('/#contact') }}">Kontak Kami</a>
                            </li>
                            @if(Auth::user())
                            <li class="nav-item">
                                <a href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            @else
                            <li class="nav-item">
                                <a href="{{ route('login') }}">Login</a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</section>
<!--====== NAVBAR NINE PART ENDS ======-->

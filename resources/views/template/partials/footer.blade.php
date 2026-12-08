<!-- Start Footer Area -->
<footer class="footer-area footer-eleven" style="border-top: 1px solid #e4efe8; padding-top: 60px; padding-bottom: 45px;">
    <div class="footer-top">
        <div class="container">
            <div class="inner-content">
                <div class="row justify-content-center g-4">
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="footer-widget f-link mt-0">
                            <h5>Layanan & Pendaftaran</h5>
                            <ul>
                                <li><a href="{{ route('pendaftaran.pagar_nusa') }}">Pendaftaran Pagar Nusa</a></li>
                                <li><a href="{{ route('pendaftaran.imtihan') }}">Pendaftaran Imtihan Kenaikan Tingkat</a></li>
                                <li><a href="{{ url('/#video-gallery') }}">Galeri Video</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="footer-widget f-link mt-0">
                            <h5>Navigasi</h5>
                            <ul>
                                <li><a href="{{ url('/#hero-area') }}">Beranda</a></li>
                                <li><a href="{{ url('/#sejarah') }}">Sejarah</a></li>
                                <li><a href="{{ url('/#blog') }}">News</a></li>
                                <li><a href="{{ url('/#contact') }}">Kontak Kami</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="footer-widget f-link mt-0">
                            <h5>Akses & Media</h5>
                            <ul>
                                @if(!empty($link_wa?->link))
                                <li><a href="{{ $link_wa->link }}" target="_blank">WhatsApp Resmi</a></li>
                                @endif
                                @if(!empty($link_youtube?->link))
                                <li><a href="{{ $link_youtube->link }}" target="_blank">Channel YouTube</a></li>
                                @endif
                                <li><a href="{{ Auth::user() ? route('dashboard') : route('login') }}">{{ Auth::user() ? 'Dashboard Admin' : 'Login Pengurus' }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row mt-4 pt-3 border-top">
                    <div class="col-12 text-center">
                        <p class="mb-0 text-muted small">© {{ date('Y') }} PAC PSNU Pagar Nusa Kecamatan Rogojampi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--/ End Footer Area -->

<a href="#" class="scroll-top btn-hover">
    <i class="lni lni-chevron-up"></i>
</a>

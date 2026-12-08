<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="Website Resmi PAC PSNU Pagar Nusa Kecamatan Rogojampi, Banyuwangi" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <title>Pagar Nusa Kecamatan Rogojampi | PSNU Pagar Nusa</title>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon-pn.png') }}" type="image/png" />
    <link rel="icon" href="{{ asset('assets/images/favicon-pn.png') }}" sizes="64x64" type="image/png" />

    <!--====== CSS ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>

<body>
    @php
        $data = $data ?? null;
        $link_wa = $link_wa ?? null;
        $link_youtube = $link_youtube ?? null;
        $link_pendaftaran_pn = $link_pendaftaran_pn ?? null;
        $link_pendaftaran_ikt = $link_pendaftaran_ikt ?? null;
        $link_maps = $link_maps ?? null;
        $tentang_kami = $tentang_kami ?? null;
        $visi = $visi ?? null;
        $misi = $misi ?? null;
        $kontak_kami = $kontak_kami ?? null;
        $video = $video ?? collect();
        $artikel = $artikel ?? collect();

        $waBase = trim($link_wa?->link ?? '');
        $waPesan = trim($link_wa?->pesan ?? 'Assalamualaikum, saya ingin mendaftar / bertanya seputar Pagar Nusa Kecamatan Rogojampi.');
        $waUrl = $waBase !== '' ? ($waBase . (str_contains($waBase, '?') ? '&' : '?') . 'text=' . rawurlencode($waPesan)) : route('pendaftaran.pagar_nusa');

        $heroFoto = (!empty($data?->foto) && file_exists(public_path($data->foto)))
            ? asset($data->foto)
            : asset('assets/images/logo-pagar-nusa.png');

        $tentangFoto = (!empty($tentang_kami?->foto) && file_exists(public_path($tentang_kami->foto)))
            ? asset($tentang_kami->foto)
            : asset('assets/images/logo-pagar-nusa.png');

        $youtubeUrl = trim($link_youtube?->link ?? '');

        $toYoutubeEmbed = function (?string $url): string {
            $url = trim((string) $url);
            if ($url === '') {
                return '';
            }
            if (str_contains($url, 'youtube.com/embed/')) {
                return $url;
            }
            if (preg_match('~(?:youtube\.com/(?:watch\?v=|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', $url, $m)) {
                return 'https://www.youtube.com/embed/' . $m[1];
            }
            return $url;
        };

        $mapsUrl = trim($link_maps?->link ?? '');
        if ($mapsUrl === '') {
            $mapsUrl = 'https://www.google.com/maps?q=Kecamatan+Rogojampi,+Banyuwangi,+Jawa+Timur&output=embed';
        }
    @endphp

    @include('template.partials.navbar')

    <!-- Start header Area -->
    <section id="hero-area" class="header-area header-eight">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="header-content">
                        <span class="header-badge">
                            <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="PN" style="width:20px;height:20px;object-fit:contain;">
                            PAC PSNU Pagar Nusa Kec. Rogojampi
                        </span>
                        <h1>{{ $data?->header ?: 'PSNU Pagar Nusa Kecamatan Rogojampi' }}</h1>
                        <div class="mt-4" style="color: rgba(255,255,255,0.88); font-size: 1.05rem; line-height: 1.7;">
                            @if(!empty($data?->content))
                                {!! $data->content !!}
                            @else
                                <p style="margin-top:0;color:rgba(255,255,255,0.9);opacity:1;">
                                    Wadah pembinaan pencak silat Nahdlatul Ulama di Kecamatan Rogojampi yang berkhidmah menjaga ulama, tradisi Ahlussunnah wal Jama'ah, dan keutuhan NKRI.
                                </p>
                            @endif
                        </div>
                        <div class="button d-flex flex-wrap align-items-center gap-2">
                            <a href="{{ $waUrl }}" class="btn primary-btn" target="{{ $waBase !== '' ? '_blank' : '_self' }}">
                                Gabung Sekarang
                            </a>
                            <a href="{{ route('pendaftaran.pagar_nusa') }}" class="btn primary-btn-outline" style="border-color: #fff; color: #fff;">
                                Formulir Pendaftaran
                            </a>
                            @if($youtubeUrl !== '')
                            <a href="{{ $youtubeUrl }}" class="glightbox video-button ms-md-2">
                                <span class="btn icon-btn rounded-full">
                                    <i class="lni lni-play"></i>
                                </span>
                                <span class="text">Tonton Profil</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="header-image text-center">
                        <img src="{{ $heroFoto }}" alt="Pagar Nusa Kecamatan Rogojampi" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End header Area -->

    <!--====== SEJARAH PAGAR NUSA START ======-->
    <section id="sejarah" class="about-area about-five">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 col-12">
                    <div class="about-image-five text-center">
                        <svg class="shape" width="106" height="134" viewBox="0 0 106 134" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="1.66654" cy="1.66679" r="1.66667" fill="#9cd3b0" />
                            <circle cx="1.66654" cy="16.3335" r="1.66667" fill="#9cd3b0" />
                            <circle cx="1.66654" cy="31.0001" r="1.66667" fill="#9cd3b0" />
                            <circle cx="1.66654" cy="45.6668" r="1.66667" fill="#9cd3b0" />
                            <circle cx="1.66654" cy="60.3335" r="1.66667" fill="#9cd3b0" />
                            <circle cx="16.3333" cy="1.66679" r="1.66667" fill="#9cd3b0" />
                            <circle cx="16.3333" cy="16.3335" r="1.66667" fill="#9cd3b0" />
                            <circle cx="16.3333" cy="31.0001" r="1.66667" fill="#9cd3b0" />
                            <circle cx="16.3333" cy="45.6668" r="1.66667" fill="#9cd3b0" />
                            <circle cx="16.333" cy="60.3335" r="1.66667" fill="#9cd3b0" />
                            <circle cx="30.9998" cy="1.66679" r="1.66667" fill="#9cd3b0" />
                            <circle cx="30.9998" cy="16.3335" r="1.66667" fill="#9cd3b0" />
                            <circle cx="30.9998" cy="31.0001" r="1.66667" fill="#9cd3b0" />
                            <circle cx="45.6665" cy="1.66679" r="1.66667" fill="#9cd3b0" />
                            <circle cx="45.6665" cy="16.3335" r="1.66667" fill="#9cd3b0" />
                            <circle cx="60.3333" cy="1.66679" r="1.66667" fill="#9cd3b0" />
                        </svg>
                        <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="Lambang PSNU Pagar Nusa" style="max-width: 320px; width: 100%; background: #ffffff; padding: 24px; border-radius: 16px; object-fit: contain;" />
                        <div class="mt-3">
                            <span class="badge bg-success px-3 py-2">Berdiri 3 Januari 1986 — Ponpes Lirboyo, Kediri</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-12">
                    <div class="about-five-content">
                        <h6 class="small-title text-lg" style="color: var(--primary); font-weight: 700;">Sejarah</h6>
                        <h2 class="main-title fw-bold">Sejarah Berdirinya PSNU Pagar Nusa</h2>
                        <div class="about-description" style="text-align: justify;">
                            <p class="mb-3">
                                Lahirnya <strong>Pencak Silat Nahdlatul Ulama (PSNU) Pagar Nusa</strong> berawal dari keprihatinan para ulama dan pendekar Nahdlatul Ulama terhadap surutnya tradisi pencak silat di lingkungan pondok pesantren, sekaligus munculnya berbagai perguruan silat yang berjalan sendiri-sendiri tanpa koordinasi.
                            </p>
                            <p class="mb-3">
                                Bermula dari sowan <strong>KH. Suharbillah</strong> kepada <strong>KH. A. Mustofa Bisri (Gus Mus)</strong> yang mengarahkannya menemui <strong>KH. Abdullah Maksum Jauhari (Gus Maksum)</strong> di Lirboyo, digelarlah musyawarah awal di <strong>Pondok Pesantren Tebuireng, Jombang (27 September 1985)</strong>. Puncaknya, pada <strong>3 Januari 1986 M (22 Rabi'ul Akhir 1406 H)</strong> di <strong>Pondok Pesantren Lirboyo, Kediri</strong>, dideklarasikan berdirinya wadah pencak silat NU dengan nama <strong>Pagar Nusa</strong> ("Pagarnya NU dan Bangsa") dan menunjuk Gus Maksum sebagai Ketua Umum pertama.
                            </p>
                        </div>
                        <div class="about-five-tab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-tebuireng-tab" data-bs-toggle="tab" data-bs-target="#nav-tebuireng"
                                        type="button" role="tab" aria-controls="nav-tebuireng" aria-selected="true">Inisiasi & Tebuireng (1985)</button>
                                    <button class="nav-link" id="nav-lirboyo-tab" data-bs-toggle="tab" data-bs-target="#nav-lirboyo"
                                        type="button" role="tab" aria-controls="nav-lirboyo" aria-selected="false">Deklarasi Lirboyo (1986)</button>
                                    <button class="nav-link" id="nav-banom-tab" data-bs-toggle="tab" data-bs-target="#nav-banom"
                                        type="button" role="tab" aria-controls="nav-banom" aria-selected="false">Nama, Lambang & Banom</button>
                                </div>
                            </nav>
                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-tebuireng" role="tabpanel" aria-labelledby="nav-tebuireng-tab">
                                    <p style="text-align: justify;">
                                        Dahulu pondok pesantren bukan hanya pusat ilmu agama, tetapi juga padepokan pencak silat tempat para kiai dan santri menimba ilmu bela diri. Menyikapi meredupnya aktivitas silat di pesantren, KH. Suharbillah bersama Gus Mus menggagas pertemuan para kiai dan pendekar di Pondok Pesantren Tebuireng, Jombang pada 27 September 1985 (12 Muharram 1406 H) untuk menyepakati wadah pencak silat di bawah naungan Nahdlatul Ulama.
                                    </p>
                                </div>
                                <div class="tab-pane fade" id="nav-lirboyo" role="tabpanel" aria-labelledby="nav-lirboyo-tab">
                                    <p style="text-align: justify;">
                                        Tepat pada tanggal 3 Januari 1986 M (22 Rabi'ul Akhir 1406 H), para kiai dan pendekar kembali bermusyawarah di Pondok Pesantren Lirboyo, Kediri, Jawa Timur. Musyawarah ini secara resmi melahirkan Ikatan Pencak Silat Nahdlatul Ulama (IPS-NU) Pagar Nusa dan mengamanatkan <strong>KH. Abdullah Maksum Jauhari (Gus Maksum)</strong> sebagai Ketua Umum pertamanya.
                                    </p>
                                </div>
                                <div class="tab-pane fade" id="nav-banom" role="tabpanel" aria-labelledby="nav-banom-tab">
                                    <p style="text-align: justify;">
                                        Nama <strong>Pagar Nusa</strong> ("Pagarnya NU dan Bangsa") berasal dari gagasan <strong>KH. Mujib Ridlwan</strong> (putra pencipta lambang NU, KH. Ridlwan Abdullah) bersama Ketua PWNU Jatim KH. Anas Thohir, sedangkan lambang segi lima hijau dengan sembilan bintang, bola dunia, trisula, dan pita <em>"Laa Ghaliba Illa Billah"</em> diusulkan oleh KH. Suharbillah. Pada Muktamar NU ke-30 di Lirboyo (1999) Pagar Nusa disahkan sebagai Lembaga NU, lalu ditingkatkan menjadi Badan Otonom (Banom) NU pada Muktamar NU ke-31 di Boyolali (2004).
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="https://pagarnusa.or.id/sejarah/" target="_blank" rel="noopener" class="btn primary-btn-outline btn-sm">
                                Sumber Resmi: pagarnusa.or.id/sejarah
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== SEJARAH PAGAR NUSA ENDS ======-->

    <!-- ===== Pendaftaran Section start ===== -->
    <section id="pendaftaran" class="pendaftaran-section">
        <div class="container">
            <div class="section-title-five">
                <div class="row">
                    <div class="col-12">
                        <div class="content">
                            <h6>Pendaftaran</h6>
                            <h2 class="fw-bold">Layanan Pendaftaran Anggota & Imtihan</h2>
                            <p>Silakan pilih jenis pendaftaran sesuai kebutuhan Anda di PAC PSNU Pagar Nusa Kecamatan Rogojampi.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 col-12">
                    <div class="pendaftaran-card">
                        <div>
                            <span class="card-badge">Anggota Baru</span>
                            <h3 class="fw-bold mb-3">Pendaftaran Pagar Nusa</h3>
                            <p class="mb-4">
                                {{ $link_pendaftaran_pn?->pesan ?: 'Terbuka bagi santri, pelajar, dan masyarakat umum di Kecamatan Rogojampi yang ingin bergabung dan berlatih bersama PSNU Pagar Nusa.' }}
                            </p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('pendaftaran.pagar_nusa') }}" class="btn primary-btn">
                                Daftar Pagar Nusa
                            </a>
                            @if(!empty($link_pendaftaran_pn?->link))
                            <a href="{{ $link_pendaftaran_pn->link }}" target="_blank" class="btn primary-btn-outline">
                                Link Pendaftaran
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="pendaftaran-card">
                        <div>
                            <span class="card-badge">Ujian Kenaikan Tingkat</span>
                            <h3 class="fw-bold mb-3">Pendaftaran Imtihan Kenaikan Tingkat</h3>
                            <p class="mb-4">
                                {{ $link_pendaftaran_ikt?->pesan ?: 'Pendaftaran resmi peserta Imtihan / Ujian Kenaikan Tingkat (UKT) sabuk bagi anggota aktif Pagar Nusa se-Kecamatan Rogojampi.' }}
                            </p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('pendaftaran.imtihan') }}" class="btn primary-btn">
                                Daftar Imtihan
                            </a>
                            @if(!empty($link_pendaftaran_ikt?->link))
                            <a href="{{ $link_pendaftaran_ikt->link }}" target="_blank" class="btn primary-btn-outline">
                                Link Pendaftaran
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ===== Pendaftaran Section end ===== -->

    <!-- Start Video Gallery Area -->
    <section id="video-gallery" class="video-gallery py-5">
        <div class="container">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-lg-8 col-md-10">
                    <h2 class="section-title text-gradient">Dokumentasi & Galeri Video</h2>
                    <p class="section-subtitle">
                        Saksikan kegiatan latihan, prestasi kejuaraan, dan agenda khidmah Pagar Nusa Kecamatan Rogojampi.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                @forelse($video as $vd)
                <div class="col-lg-4 col-md-6">
                    <div class="video-item shadow hover-scale h-100">
                        <div class="video-wrapper position-relative">
                            <iframe width="100%" height="220" src="{{ $toYoutubeEmbed($vd->link) }}"
                                title="{{ $vd->judul }}" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        </div>
                        <div class="video-caption">{{ $vd->judul }}</div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4">
                    <p class="text-muted">Belum ada dokumentasi video yang ditambahkan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- End Video Gallery Area -->

    <!-- Start Latest News Area -->
    <div id="blog" class="latest-news-area section">
        <div class="section-title-five">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content">
                            <h6>News</h6>
                            <h2 class="fw-bold">Berita & Informasi Terbaru</h2>
                            <p>
                                Berita kegiatan, pengumuman, dan dokumentasi terbaru dari tim Media Pagar Nusa Kecamatan Rogojampi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row g-4">
                @forelse($artikel as $item)
                <div class="col-lg-4 col-md-6 col-12">
                    <div onclick="window.location.href = '{{ route('artikel', $item->id) }}'" class="single-news">
                        <div class="image">
                            <a href="{{ route('artikel', $item->id) }}">
                                <img class="thumb" src="{{ asset($item->photo) }}" alt="{{ $item->judul }}" />
                            </a>
                        </div>
                        <div class="content-body">
                            <small class="text-success fw-semibold d-block mb-2">
                                {{ $item->created_at ? $item->created_at->format('d M Y') : '' }}
                            </small>
                            <h4 class="title">
                                <a href="{{ route('artikel', $item->id) }}">{{ $item->judul }}</a>
                            </h4>
                            <p>
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->content), 110) }}
                            </p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4">
                    <p class="text-muted">Belum ada berita terbaru yang dipublikasikan.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    <!-- End Latest News Area -->

    <!-- ========================= contact-section start ========================= -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-xl-4">
                    <div class="contact-item-wrapper">
                        <div class="row">
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-phone"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Kontak</h4>
                                        @if(!empty($kontak_kami?->contact))
                                            {!! $kontak_kami->contact !!}
                                        @else
                                            <p>Sekretariat PAC Pagar Nusa Rogojampi</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-map-marker"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Alamat Sekretariat</h4>
                                        @if(!empty($kontak_kami?->address))
                                            {!! $kontak_kami->address !!}
                                        @else
                                            <p>Kecamatan Rogojampi, Kabupaten Banyuwangi, Jawa Timur</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-alarm-clock"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Jadwal Latihan</h4>
                                        @if(!empty($kontak_kami?->schedule))
                                            {!! $kontak_kami->schedule !!}
                                        @else
                                            <p>Sesuai jadwal ranting masing-masing di Kecamatan Rogojampi</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="contact-form-wrapper">
                        <div class="row">
                            <div class="col-xl-10 col-lg-8 mx-auto">
                                <div class="section-title text-center">
                                    <span>Hubungi Kami</span>
                                    <p>
                                        Jangan ragu untuk menghubungi pengurus PAC Pagar Nusa Kecamatan Rogojampi melalui pesan di bawah ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <form id="contactWaForm" class="contact-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="name" id="contact_name" placeholder="Nama Lengkap" required />
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" id="contact_email" placeholder="Email" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="phone" id="contact_phone" placeholder="Nomor WhatsApp" required />
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="subject" id="contact_subject" placeholder="Keperluan / Subjek" required />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <textarea name="message" id="contact_message" placeholder="Tulis pesan Anda..." rows="5" required></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="button text-center rounded-buttons">
                                        <button type="submit" class="btn primary-btn rounded-full">
                                            Kirim Pesan via WhatsApp
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================= contact-section end ========================= -->

    <!-- ========================= map-section start ========================= -->
    <section class="map-section map-style-9">
        <div class="map-container">
            <iframe style="border:0; height: 450px; width: 100%;" loading="lazy" allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="{{ $mapsUrl }}"></iframe>
        </div>
    </section>
    <!-- ========================= map-section end ========================= -->

    @include('template.partials.footer')

    <!--====== js ======-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>

    <script>
        let navbarTogglerNine = document.querySelector(".navbar-nine .navbar-toggler");
        if (navbarTogglerNine) {
            navbarTogglerNine.addEventListener("click", function () {
                navbarTogglerNine.classList.toggle("active");
            });
        }

        @if($youtubeUrl !== '')
        GLightbox({
            'href': '{{ $youtubeUrl }}',
            'type': 'video',
            'source': 'youtube',
            'width': 900,
            'autoplayVideos': true,
        });
        @endif

        const contactWaForm = document.getElementById('contactWaForm');
        if (contactWaForm) {
            contactWaForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const waBase = @json($waBase);
                if (!waBase) {
                    alert('Nomor WhatsApp admin belum diatur di Pengaturan Admin.');
                    return;
                }
                const name = document.getElementById('contact_name').value.trim();
                const email = document.getElementById('contact_email').value.trim();
                const phone = document.getElementById('contact_phone').value.trim();
                const subject = document.getElementById('contact_subject').value.trim();
                const message = document.getElementById('contact_message').value.trim();

                const text = `Assalamualaikum Admin Pagar Nusa Kec. Rogojampi,%0A%0A*Nama:* ${encodeURIComponent(name)}%0A*No. WA:* ${encodeURIComponent(phone)}%0A*Email:* ${encodeURIComponent(email || '-')}%0A*Subjek:* ${encodeURIComponent(subject)}%0A*Pesan:* ${encodeURIComponent(message)}`;
                const sep = waBase.includes('?') ? '&' : '?';
                window.open(`${waBase}${sep}text=${text}`, '_blank');
            });
        }
    </script>
</body>

</html>

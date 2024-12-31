<!DOCTYPE html>
<html lang="en">

<head>
    <!--====== Required meta tags ======-->
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!--====== Title ======-->
    <title>Kota Hati |  PT Kota Hati Nusantara</title>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="../assets/images/favicon.svg" type="image/svg" />

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />

    <!--====== Line Icons css ======-->
    <link rel="stylesheet" href="assets/css/lineicons.css" />

    <!--====== Tiny Slider css ======-->
    <link rel="stylesheet" href="assets/css/tiny-slider.css" />

    <!--====== gLightBox css ======-->
    <link rel="stylesheet" href="assets/css/glightbox.min.css" />

    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
        #visi_misi ol,
        #visi_misi ul {
            list-style-type: decimal !important;
        }
    </style>
</head>

<body>

    <!--====== NAVBAR NINE PART START ======-->

    <section class="navbar-area navbar-nine">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg">
                    <a class="navbar-brand" href="index.html" style="color: white; font-size: 2rem; text-decoration: none;">
    KOTAHATI
</a>

                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNine"
                            aria-controls="navbarNine" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse justify-content-center" id="navbarNine">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="page-scroll active" href="#hero-area">Beranda</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#services">Visi & Misi</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#blog">Artikel</a>
                                </li>
                                <li class="nav-item">
                                    <a class="page-scroll" href="#contact">Kontak Kami</a>
                                </li>
                                @if(Auth::user())
                                <li class="nav-item">
                                    <a href="{{route('dashboard')}}">Dashboard</a>
                                </li>
                                @else
                                <li class="nav-item">
                                    <a href="{{route('login')}}">Login</a>
                                </li>
                                @endif
                            </ul>
                        </div>

                        <div class="navbar-btn d-none d-lg-inline-block ms-auto">
                            <a class="menu-bar" href="#side-menu-left"><i class="lni lni-menu"></i></a>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>


    <!--====== NAVBAR NINE PART ENDS ======-->

    <!--====== SIDEBAR PART START ======-->

    <div class="sidebar-left">
        <div class="sidebar-close">
            <a class="close" href="#close"><i class="lni lni-close"></i></a>
        </div>
        <div class="sidebar-content">
            <div class="sidebar-logo">
            <a class="navbar-brand" href="index.html" style="color: black; font-size: 2rem; text-decoration: none;">
                KOTAHATI
            </a>

            </div>
            <p class="text">Komunitas yang diciptakan untuk menginspirasi, berbagi, dan membangun masa depan yang lebih baik bersama PT Kota Hati Nusantara. </p>
            <!-- logo -->
            <!-- <div class="sidebar-menu">
                <h5 class="menu-title">Quick Links</h5>
                <ul>
                    <li><a href="javascript:void(0)">Tentang Kami</a></li>
                    <li><a href="javascript:void(0)">Our Team</a></li>
                    <li><a href="javascript:void(0)">Latest News</a></li>
                    <li><a href="javascript:void(0)">Contact Us</a></li>
                </ul>
            </div> -->
            <!-- menu -->
            <div class="sidebar-social align-items-center justify-content-center">
                <h5 class="social-title">Follow Us On</h5>
                <ul>
                    <li>
                        <a href="javascript:void(0)"><i class="lni lni-facebook-filled"></i></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><i class="lni lni-twitter-original"></i></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><i class="lni lni-linkedin-original"></i></a>
                    </li>
                    <li>
                        <a href="javascript:void(0)"><i class="lni lni-youtube"></i></a>
                    </li>
                </ul>
            </div>
            <!-- sidebar social -->
        </div>
        <!-- content -->
    </div>
    <div class="overlay-left"></div>

    <!--====== SIDEBAR PART ENDS ======-->

    <!-- Start header Area -->
    <section id="hero-area" class="header-area header-eight">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="header-content">
                        <h1>{{$data->header}}</h1>
                        <p>
                            {{$data->content}}
                        </p>
                        <div class="button">
                            <a href="{{$link_wa->link .'?text='. str_replace(' ', '%20', $link_wa->pesan) }}"
                                class="btn primary-btn" target="_blank">Gabung Sekarang</a>
                            <a href="{{$link_youtube->link}}"
                                class="glightbox video-button">
                                <span class="btn icon-btn rounded-full">
                                    <i class="lni lni-play"></i>
                                </span>
                                <span class="text">Watch Intro</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="header-image">
                        <img src="assets/images/header/hero-image1.jpg" alt="#" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End header Area -->

    <!--====== ABOUT FIVE PART START ======-->

    <section class="about-area about-five">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="about-image-five">
                        <svg class="shape" width="106" height="134" viewBox="0 0 106 134" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="1.66654" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="1.66654" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="16.3333" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="16.333" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="30.9998" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6665" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="31" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="74.6668" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="45.6665" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="89.3333" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="1.66679" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="16.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="31.0001" r="1.66667" fill="#DADADA" />
                            <circle cx="60.3333" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="45.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="60.3335" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="88.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="117.667" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="74.6668" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="103" r="1.66667" fill="#DADADA" />
                            <circle cx="60.333" cy="132" r="1.66667" fill="#DADADA" />
                            <circle cx="104" cy="132" r="1.66667" fill="#DADADA" />
                        </svg>
                        <img src="assets/images/about/about-img2.jpg" alt="about" />
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="about-five-content">
                        <h6 class="small-title text-lg">Tentang Kami</h6>
                        <h2 class="main-title fw-bold">KOTAHATI adalah wadah persaudaraan tanpa membedakan, mewujudkan hiduo bahagia, sehat dan sukses melalui 3 program : </h2>
                        <div class="about-five-tab">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-who-tab" data-bs-toggle="tab" data-bs-target="#nav-who"
                                        type="button" role="tab" aria-controls="nav-who" aria-selected="true">Motivating</button>
                                    <button class="nav-link" id="nav-vision-tab" data-bs-toggle="tab" data-bs-target="#nav-vision"
                                        type="button" role="tab" aria-controls="nav-vision" aria-selected="false">Healing</button>
                                    <button class="nav-link" id="nav-history-tab" data-bs-toggle="tab" data-bs-target="#nav-history"
                                        type="button" role="tab" aria-controls="nav-history" aria-selected="false">Refreshing</button>
                                </div>
                            </nav>
                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-who" role="tabpanel" aria-labelledby="nav-who-tab">
                                    <p>Memotivasi semua anggota komunitas, untuk mendapatkan informasi bisnis, pendampingan bisnis, informasi pekerjaan, usaha, jeli melihat peluang, dan mampu mengeksekusi peluang menjadi bisnis yang menguntungkan, sehingga bisa meningkatkan kesejahteraan anggota.</p>
                                    <p>Bentuk kegiatannya seperti pertemuan rutin dan penguatan semangat hidup/motivasi, konsultasi keuangan gratis, mengasah kepekaan mengenali peluang usaha, membangkitkan semangat dan keberanian bergerak, menghadapi resiko, dan kerja keras. Membangun komitmen, tenggung jawab, konsisten, ulet, tahan banting terhadap kesulitan, membangun mental bertarung/bersaing dalam produktifitas, untuk mencapai SUKSES bersama.</p>
                                </div>
                                <div class="tab-pane fade" id="nav-vision" role="tabpanel" aria-labelledby="nav-vision-tab">
                                    <p>Menyehatkan anggota KOTAHATI baik sehat raga, mental dan spiritual melalui kosultasi fisologis, psikologis, dan supranatural. Pendekatan yang dilakukan baik medis maupun non medis melalui penyembuhan medis dan praktisi spiritual/agama dari semua keyakinan, seperti rukiyah, yoga, meditasi, kebaktian kebangkitan rohani (KKR), dan lain-lain. 
                                        Agar anggota tetap sehat, KOTAHATI akan mengajak anggotanya untuk menciptakan kejernihan pikiran dan hati agar tetap jernih, sehingga dapat menyembuhkan segala penyakit.
                                    </p>
                                    <p>Bentuk kegiatannya seperti pengobatan gratis, terapi, konsultasi Kesehatan, psikologi gratis, menghadirkan  tenaga medis, kyai/ulama, praktisi spiritual dari seluruh keyakinan untuk memberikan keyakinan diri serta optimisme untuk hidup lebih SEHAT.</p>
                                </div>
                                <div class="tab-pane fade" id="nav-history" role="tabpanel" aria-labelledby="nav-history-tab">
                                    <p>Anggota diajak menikmati kehidupan dengan kegiatan penyegaran fisik dan pikiran melalui kegiatan bersama seperti olahraga bersama dan rekreasi. Menyegarkan kembali pikiran dan badan yang lelah akibat kerasnya dinamika kehidupan. Untuk menyegarkan kembali pikiran oleh padatnya aktifitas kehidupan dilakukan dengan berbagai kegiatan bersama yang menyenangkan dan menyehatkan.</p>
                                    <p>RBentuk kegiatannya bisa berupa senam, lari, bersepeda, lomba-lomba olah raga ringan, tamasya, tour, membentuk komunitas sosialita, komunitas manula, Man Balian Lovers, kegiatan social seperti malam amal dan hiburan, donor darah dan kegiatan menyenangkan lainnya, sehingga tercipta rasa BAHAGIA dalam menjalani hidup.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- container -->
    </section>

    <!--====== ABOUT FIVE PART ENDS ======-->

    <!-- ===== service-area start ===== -->
    <section id="services" class="services-area services-eight">
        <!--======  Start Section Title Five ======-->
        <div class="section-title-five">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content" id="visi_misi">
                            <h6>Visi & Misi</h6>
                            <h2 class="fw-bold">Visi</h2>
                            <p style="text-align: justify;" id="visi">
                                {!! $visi->visi_misi !!}
                            </p>
                            <h2 class="fw-bold mt-5">Misi</h2>
                            <p style="text-align: justify;" id="misi">
                                {!! $misi->visi_misi !!}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- row -->
            </div>
            <!-- container -->
        </div>
        <!--======  End Section Title Five ======-->
    </section>
    <!-- ===== service-area end ===== -->


    <!-- Start Video Gallery Area -->
<section id="video-gallery" class="video-gallery py-5">
    <div class="container">
        <div class="row justify-content-center text-center mb-4">
            <div class="col-lg-8 col-md-10">
                <h2 class="section-title text-gradient">Temukan Inspirasi Lewat Video</h2>
                <p class="section-subtitle">
                    Jelajahi konten video kami untuk menemukan cerita, tips, dan inspirasi untuk hidup yang lebih bermakna.
                </p>
            </div>
        </div>
        <div class="row g-4">
            <!-- Video 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="video-item shadow hover-scale">
                    <div class="video-wrapper position-relative">
                        <iframe width="100%" height="200" src="https://www.youtube.com/embed/YGJY47uXF-A" 
                                title="YouTube video player" frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>
                    
                </div>
            </div>
            <!-- Video 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="video-item shadow hover-scale">
                    <div class="video-wrapper position-relative">
                        <iframe width="100%" height="200" src="https://www.youtube.com/embed/uoMGUhSqxOA" 
                                title="YouTube video player" frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>
                   
                </div>
            </div>
            <!-- Video 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="video-item shadow hover-scale">
                    <div class="video-wrapper position-relative">
                        <iframe width="100%" height="200" src="https://www.youtube.com/embed/K0KwTUZm3sM" 
                                title="YouTube video player" frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                              
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Video Gallery Area -->




    <!-- Start Latest News Area -->
    <div id="blog" class="latest-news-area section">
        <!--======  Start Section Title Five ======-->
        <div class="section-title-five">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content">
                            <h2 class="fw-bold">Berita Terbaru & Artikel</h2>
                            <p>
                                Temukan Berita Terbaru dan Postingan Artikel dari tim Media KOTAHATI di sini.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- row -->
            </div>
            <!-- container -->
        </div>
        <!--======  End Section Title Five ======-->
        <div class="container">
            <div class="row">
                @foreach($artikel as $artikel)
                <div class="col-lg-4 col-md-6 col-12">
                    <!-- Single News -->
                    <div onclick="window.location.href = '<?= route('artikel', $artikel->id) ?>'" class="single-news">
                        <div class="image">
                            <a href="javascript:void(0)"><img class="thumb" src="{{ $artikel->photo}}" alt="Blog" /></a>
                        </div>
                        <div class="content-body">
                            <h4 class="title">
                                <a href="javascript:void(0)">{{$artikel->judul}} </a>
                            </h4>
                            <p>
                                {!!substr(strip_tags($artikel->content),0,50)!!}...
                            </p>
                        </div>
                    </div>
                    <!-- End Single News -->
                </div>
                @endforeach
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
                                        <h4>Contact</h4>
                                        <p>0984537278623</p>
                                        <p>yourmail@gmail.com</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-map-marker"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Address</h4>
                                        <p>175 5th Ave, New York, NY 10010</p>
                                        <p>United States</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-xl-12">
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="lni lni-alarm-clock"></i>
                                    </div>
                                    <div class="contact-content">
                                        <h4>Schedule</h4>
                                        <p>24 Hours / 7 Days Open</p>
                                        <p>Office time: 10 AM - 5:30 PM</p>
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
                                    <span> Hubungi Kami </span>
                                    <!-- <h2>
                                        Ready to Get Started
                                    </h2> -->
                                    <p>
                                    Jangan ragu untuk menghubungi kami dan berdiskusi lebih lanjut. 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <form action="#" class="contact-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="name" id="name" placeholder="Name" required />
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" id="email" placeholder="Email" required />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="phone" id="phone" placeholder="Phone" required />
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="subject" id="email" placeholder="Subject" required />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <textarea name="message" id="message" placeholder="Type Message" rows="5"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="button text-center rounded-buttons">
                                        <button type="submit" class="btn primary-btn rounded-full">
                                            Send Message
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

    <!-- ========================= map-section end ========================= -->
    <section class="map-section map-style-9">
        <div class="map-container">
            <object style="border:0; height: 500px; width: 100%;"
                data="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d429319.38706167304!2d116.62805081007679!3d-1.3751066500978355!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df11766805d25e7%3A0x8cdd8a380da60cd6!2spantai%20tanjung%20tengah!5e0!3m2!1sen!2sid!4v1734528722260!5m2!1sen!2sid"></object>
        </div>
        </div>
    </section>
    <!-- ========================= map-section end ========================= -->

    <!-- Start Footer Area -->
    <footer class="footer-area footer-eleven">
        <!-- Start Footer Top -->
        <div class="footer-top">
            <div class="container">
                <div class="inner-content">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-12">
                            <!-- Single Widget -->
                            <div class="footer-widget f-about">
                                <div class="logo">
                                <a class="navbar-brand" href="index.html" style="color: black; font-size: 2rem; text-decoration: none;">
                                    KOTAHATI
                                </a>

                                </div>
                                <p>
                                    Making the world a better place through constructing elegant
                                    hierarchies.
                                </p>
                                <p class="copyright-text">
                                        <span>© 2024 KOTAHATI.</span>Designed and Developed by
                                        <a href="javascript:void(0)" rel="nofollow"> CV Jayla Tech </a>
                                    </p>
                            </div>
                            <!-- End Single Widget -->
                        </div>
                        <div class="col-lg-2 col-md-6 col-12">
                                <!-- Single Widget -->
                                <div class="footer-widget f-link">
                                    <h5>Solutions</h5>
                                    <ul>
                                        <li><a href="javascript:void(0)">Komunitas</a></li>
                                        <li><a href="javascript:void(0)">Motivasi & Healing</a></li>
                                        <li><a href="javascript:void(0)">Program & Acara</a></li>
                                        <li><a href="javascript:void(0)">Kegiatan Sosial</a></li>
                                    </ul>
                                </div>
                                <!-- End Single Widget -->
                            </div>
                            <div class="col-lg-2 col-md-6 col-12">
                                <!-- Single Widget -->
                                <div class="footer-widget f-link">
                                    <h5>Support</h5>
                                    <ul>
                                        <li><a href="javascript:void(0)">Tentang Kami</a></li>
                                        <li><a href="javascript:void(0)">Kontak & Lokasi</a></li>
                                        <li><a href="javascript:void(0)">Privasi & Kebijakan</a></li>
                                        <li><a href="javascript:void(0)">Syarat & Ketentuan</a></li>
                                    </ul>
                                </div>
                                <!-- End Single Widget -->
                            </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <!-- Single Widget -->
                            <div class="footer-widget newsletter">
                                <h5>Subscribe</h5>
                                <p>Subscribe to our newsletter for the latest updates</p>
                                <form action="#" method="get" target="_blank" class="newsletter-form">
                                    <input name="EMAIL" placeholder="Email address" required="required" type="email" />
                                    <div class="button">
                                        <button class="sub-btn">
                                            <i class="lni lni-envelope"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <!-- End Single Widget -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ End Footer Top -->
    </footer>
    <!--/ End Footer Area -->

    <!-- <div class="made-in-ayroui mt-4">
        <a href="https://ayroui.com" target="_blank" rel="nofollow">
            <img style="width:220px" src="assets/images/ayroui.svg">
        </a>
    </div> -->

    <a href="#" class="scroll-top btn-hover">
        <i class="lni lni-chevron-up"></i>
    </a>

    <!--====== js ======-->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/glightbox.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/tiny-slider.js"></script>

    <script>
        //===== close navbar-collapse when a  clicked
        let navbarTogglerNine = document.querySelector(
            ".navbar-nine .navbar-toggler"
        );
        navbarTogglerNine.addEventListener("click", function() {
            navbarTogglerNine.classList.toggle("active");
        });

        // ==== left sidebar toggle
        let sidebarLeft = document.querySelector(".sidebar-left");
        let overlayLeft = document.querySelector(".overlay-left");
        let sidebarClose = document.querySelector(".sidebar-close .close");

        overlayLeft.addEventListener("click", function() {
            sidebarLeft.classList.toggle("open");
            overlayLeft.classList.toggle("open");
        });
        sidebarClose.addEventListener("click", function() {
            sidebarLeft.classList.remove("open");
            overlayLeft.classList.remove("open");
        });

        // ===== navbar nine sideMenu
        let sideMenuLeftNine = document.querySelector(".navbar-nine .menu-bar");

        sideMenuLeftNine.addEventListener("click", function() {
            sidebarLeft.classList.add("open");
            overlayLeft.classList.add("open");
        });

        //========= glightbox
        GLightbox({
            'href': '{{$link_youtube->link}}',
            'type': 'video',
            'source': 'youtube', //vimeo, youtube or local
            'width': 900,
            'autoplayVideos': true,
        });
    </script>
</body>

</html>

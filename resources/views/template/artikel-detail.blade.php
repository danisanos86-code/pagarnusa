<!DOCTYPE html>
<html lang="en">

<head>
    <!--====== Required meta tags ======-->
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!--====== Title ======-->
    <title>Kota Hati | Bootstrap 5 Kota Hati Template</title>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{url('assets/images/favicon.svg')}}" type="image/svg" />

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="{{url('assets/css/bootstrap.min.css')}}" />

    <!--====== Line Icons css ======-->
    <link rel="stylesheet" href="{{url('assets/css/lineicons.css')}}" />

    <!--====== Tiny Slider css ======-->
    <link rel="stylesheet" href="{{url('assets/css/tiny-slider.css')}}" />

    <!--====== gLightBox css ======-->
    <link rel="stylesheet" href="{{url('assets/css/glightbox.min.css')}}" />

    <link rel="stylesheet" href="{{url('assets/css/style.css')}}" />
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
                        <a class="navbar-brand" href="index.html">
                            <img src="{{url('assets/images/white-logo.svg')}}" alt="Logo" />
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNine"
                            aria-controls="navbarNine" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>

                        <div class="navbar-btn d-none d-lg-inline-block ms-auto">
                            <a class="menu-bar" href="#side-menu-left"><i class="lni lni-menu"></i></a>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>


    <!--====== NAVBAR NINE PART ENDS ======-->

    <!-- Start header Area -->
    <section id="hero-area" class="header-area header-eight">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12 col-md-12 col-12">
                    <h2 style="text-align: center; color: #fff;">{{$artikel->judul}}</h2>
                </div>
            </div>
        </div>
    </section>
    <!-- End header Area -->

    <!--====== ABOUT FIVE PART START ======-->


    <!-- ===== service-area start ===== -->
<section id="services" class="services-area services-eight" style="padding: 50px 0;">
    <!--======  Start Section Title Five ======-->
    <div class="container">
        <div class="row align-items-center">
            <!-- Menampilkan Gambar -->
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <div class="card shadow-lg border-0" style="overflow: hidden; border-radius: 15px;">
                    <img src="{{ asset($artikel->photo) }}" alt="Gambar Artikel" class="img-fluid" style="width: 100%; height: auto;">
                </div>
            </div>
            <!-- Menampilkan Konten -->
            <div class="col-lg-6 col-md-12">
                <div class="content">
                    <!-- Menampilkan Judul -->
                    <h2 class="fw-bold" style="margin-bottom: 30px;">{{$artikel->judul}}</h2>
                    <!-- Menampilkan Konten Artikel -->
                    <p style="text-align: justify; font-size: 16px; color:#000; line-height: 1.8;">
                        {!! $artikel->content !!}
                    </p>
                    <!-- Tombol Kembali -->
                    <div class="mt-4">
                        <a href="{{ url('/') }}" class="btn primary-btn-outline">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--======  End Section Title Five ======-->
</section>



    <!-- Start Latest News Area -->
    <div id="blog" class="latest-news-area section">
        <!--======  Start Section Title Five ======-->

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
                                        <a href="index.html">
                                            <img src="{{url('assets/images/logo.svg')}}" alt="#" class="img-fluid" />
                                        </a>
                                    </div>
                                    <p>
                                        Making the world a better place through constructing elegant
                                        hierarchies.
                                    </p>
                                    <p class="copyright-text">
                                        <span>© 2024 Ayro UI.</span>Designed and Developed by
                                        <a href="javascript:void(0)" rel="nofollow"> Ayro UI </a>
                                    </p>
                                </div>
                                <!-- End Single Widget -->
                            </div>
                            <div class="col-lg-2 col-md-6 col-12">
                                <!-- Single Widget -->
                                <div class="footer-widget f-link">
                                    <h5>Solutions</h5>
                                    <ul>
                                        <li><a href="javascript:void(0)">Marketing</a></li>
                                        <li><a href="javascript:void(0)">Analytics</a></li>
                                        <li><a href="javascript:void(0)">Commerce</a></li>
                                        <li><a href="javascript:void(0)">Insights</a></li>
                                    </ul>
                                </div>
                                <!-- End Single Widget -->
                            </div>
                            <div class="col-lg-2 col-md-6 col-12">
                                <!-- Single Widget -->
                                <div class="footer-widget f-link">
                                    <h5>Support</h5>
                                    <ul>
                                        <li><a href="javascript:void(0)">Pricing</a></li>
                                        <li><a href="javascript:void(0)">Documentation</a></li>
                                        <li><a href="javascript:void(0)">Guides</a></li>
                                        <li><a href="javascript:void(0)">API Status</a></li>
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

        <div class="made-in-ayroui mt-4">
            <a href="https://ayroui.com" target="_blank" rel="nofollow">
                <img style="width:220px" src="{{url('assets/images/ayroui.svg')}}">
            </a>
        </div>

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
        </script>
</body>

</html>

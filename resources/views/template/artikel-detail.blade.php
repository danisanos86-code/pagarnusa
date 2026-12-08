<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($artikel->content), 150) }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <title>{{ $artikel->judul }} | News Pagar Nusa Kecamatan Rogojampi</title>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon-pn.png') }}" type="image/png" />
    <link rel="icon" href="{{ asset('assets/images/favicon-pn.png') }}" sizes="64x64" type="image/png" />

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>

<body>
    @include('template.partials.navbar')

    <section id="hero-area" class="header-area header-eight" style="padding: 135px 0 60px 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <span class="header-badge">News & Informasi Pagar Nusa Rogojampi</span>
                    <h2 class="text-white fw-bold">{{ $artikel->judul }}</h2>
                    @if($artikel->created_at)
                    <p class="mt-2 mb-0" style="color: rgba(255,255,255,0.8); opacity: 1;">
                        Dipublikasikan pada {{ $artikel->created_at->format('d M Y') }}
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="services-area services-eight" style="padding: 60px 0;">
        <div class="container">
            <div class="row align-items-start g-5">
                <div class="col-lg-5 col-md-12">
                    <div class="card shadow border-0" style="overflow: hidden; border-radius: 15px;">
                        <img src="{{ asset($artikel->photo) }}" alt="{{ $artikel->judul }}" class="img-fluid" style="width: 100%; height: auto; object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-7 col-md-12">
                    <div class="content">
                        <h2 class="fw-bold mb-4">{{ $artikel->judul }}</h2>
                        <div style="text-align: justify; font-size: 16px; color:#2d2d2d; line-height: 1.85;">
                            {!! $artikel->content !!}
                        </div>
                        <div class="mt-4 d-flex gap-2">
                            <a href="{{ url('/#blog') }}" class="btn primary-btn-outline">Kembali ke News</a>
                            <a href="{{ route('home') }}" class="btn primary-btn">Beranda</a>
                        </div>
                    </div>
                </div>
            </div>

            @if(isset($related_news) && $related_news->count() > 0)
            <div class="row mt-5 pt-4 border-top">
                <div class="col-12 mb-3">
                    <h4 class="fw-bold">News Lainnya</h4>
                </div>
                @foreach($related_news as $item)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div onclick="window.location.href='{{ route('artikel', $item->id) }}'" class="single-news border rounded-3 overflow-hidden shadow-sm h-100" style="cursor:pointer;">
                        <img src="{{ asset($item->photo) }}" alt="{{ $item->judul }}" style="width:100%; height:180px; object-fit:cover;">
                        <div class="p-3">
                            <h5 class="fw-bold mb-2">{{ $item->judul }}</h5>
                            <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 85) }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    @include('template.partials.footer')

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
    </script>
</body>

</html>

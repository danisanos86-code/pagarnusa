<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Pagar Nusa Kecamatan Rogojampi</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon-pn.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('assets/images/favicon-pn.png') }}" sizes="64x64" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/main/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/pages/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .btn-pn {
            background-color: #0f6b32;
            border-color: #0f6b32;
            color: #fff;
        }
        .btn-pn:hover, .btn-pn:focus {
            background-color: #094921;
            border-color: #094921;
            color: #fff;
        }
        .form-control:focus {
            border-color: #0f6b32;
            box-shadow: 0 0 0 0.25rem rgba(15, 107, 50, 0.2);
        }
        .auth-brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }
        .auth-brand-box img.logo-pn {
            width: 58px;
            height: 58px;
            object-fit: contain;
        }
    </style>
</head>

<body>
    <div id="auth">
        <div class="row h-100">
            <div class="col-lg-5 col-12 d-flex align-items-center">
                <div id="auth-left" class="w-100">
                    <div class="auth-brand-box">
                        <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="Logo Pagar Nusa" class="logo-pn">
                    </div>
                    <h2 class="fw-bold" style="color: #094921;">Pagar Nusa Rogojampi</h2>
                    <p class="mb-4 text-muted">Masuk ke panel admin PAC PSNU Pagar Nusa Kecamatan Rogojampi.</p>

                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ url('/login') }}" method="post">
                        @csrf
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="email" name="email" class="form-control form-control-xl" placeholder="Email" value="{{ old('email') }}" required>
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                            @error('email')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" name="password" class="form-control form-control-xl" placeholder="Password" required>
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                            @error('password')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-pn btn-block btn-lg shadow-lg mt-4">Log in</button>
                        <div class="text-center mt-4">
                            <a href="{{ route('home') }}" class="text-decoration-none" style="color: #0f6b32; font-weight: 600;">
                                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right" class="d-flex flex-column align-items-center justify-content-center text-center text-white p-5">
                    <div class="p-4 rounded-4" style="background: rgba(255,255,255,0.12); backdrop-filter: blur(6px); max-width: 440px;">
                        <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="Logo Pagar Nusa" style="width: 140px; height: 140px; object-fit: contain; margin-bottom: 20px;">
                        <h3 class="text-white fw-bold mb-2">PAC PSNU PAGAR NUSA</h3>
                        <h5 class="text-white-50 mb-3">Kecamatan Rogojampi - Banyuwangi</h5>
                        <p class="mb-0" style="color: rgba(255,255,255,0.9);">La Ghaliba Illa Billah — Mengabdi Menjaga Ulama & NKRI</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

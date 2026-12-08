<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    @php
        $isImtihan = ($jenisPendaftaran ?? 'pagar_nusa') === 'imtihan';
        $judulHalaman = $isImtihan
            ? 'Pendaftaran Imtihan Kenaikan Tingkat'
            : 'Pendaftaran Pagar Nusa';
        $activeSetting = $isImtihan ? ($link_pendaftaran_ikt ?? null) : ($link_pendaftaran_pn ?? null);
        $qrisList = $qrisList ?? collect();
    @endphp

    <title>{{ $judulHalaman }} | Pagar Nusa Kecamatan Rogojampi</title>

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon-pn.png') }}" type="image/png" />
    <link rel="icon" href="{{ asset('assets/images/favicon-pn.png') }}" sizes="64x64" type="image/png" />

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/lineicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <style>
        .payment-option-card {
            border: 2px solid #d9ebdf;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
        }
        .payment-option-card:hover,
        .payment-option-card.selected {
            border-color: #0f6b32;
            background: #f2fbf5;
        }
        .qris-box {
            border: 1px dashed #0f6b32;
            border-radius: 14px;
            background: #f8fcf9;
            padding: 20px;
        }
    </style>
</head>

<body>
    @include('template.partials.navbar')

    <section class="header-area header-eight" style="padding: 135px 0 60px 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <span class="header-badge">PAC PSNU Pagar Nusa Kecamatan Rogojampi</span>
                    <h1 class="text-white fw-bold">{{ $judulHalaman }}</h1>
                    <p class="mt-3 mx-auto" style="max-width: 680px; opacity: 0.92;">
                        @if(!empty($activeSetting?->pesan))
                            {{ $activeSetting->pesan }}
                        @elseif($isImtihan)
                            Lengkapi formulir di bawah ini untuk mendaftarkan diri sebagai peserta Imtihan / Ujian Kenaikan Tingkat (IKT) Pagar Nusa Kecamatan Rogojampi.
                        @else
                            Lengkapi formulir di bawah ini untuk bergabung menjadi anggota / santri baru Pencak Silat Nahdlatul Ulama Pagar Nusa Kecamatan Rogojampi.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="pendaftaran-section" style="padding: 70px 0;">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-12">
                    <div class="pendaftaran-card">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="Logo Pagar Nusa" style="width: 64px; height: 64px; object-fit: contain;">
                            </div>
                            <span class="card-badge">{{ $isImtihan ? 'Informasi IKT' : 'Informasi Anggota Baru' }}</span>
                            <h4 class="fw-bold mb-3">Ketentuan Pendaftaran</h4>
                            @if($isImtihan)
                            <ul class="list-unstyled text-muted" style="line-height: 1.9;">
                                <li>• Anggota aktif ranting / komisariat di Kec. Rogojampi.</li>
                                <li>• Memenuhi masa latihan sesuai tingkat sabuk sebelumnya.</li>
                                <li>• Mendapat rekomendasi dari pelatih/ketua ranting.</li>
                                <li>• Melakukan pembayaran secara <strong>Tunai</strong> atau <strong>QRIS</strong> dan mengunggah bukti pembayaran.</li>
                            </ul>
                            @else
                            <ul class="list-unstyled text-muted" style="line-height: 1.9;">
                                <li>• Terbuka bagi putra/putri warga NU dan masyarakat umum.</li>
                                <li>• Sehat jasmani dan rohani serta siap berakhlakul karimah.</li>
                                <li>• Bersedia menaati AD/ART dan tata tertib latihan Pagar Nusa.</li>
                                <li>• Memilih ranting/tempat latihan di wilayah Kecamatan Rogojampi.</li>
                            </ul>
                            @endif
                        </div>

                        <div class="mt-4 d-grid gap-2">
                            @if(!empty($activeSetting?->link))
                            <a href="{{ $activeSetting->link }}" target="_blank" class="btn primary-btn">
                                Buka Tautan Resmi Pendaftaran
                            </a>
                            @endif
                            <a href="{{ $isImtihan ? route('pendaftaran.pagar_nusa') : route('pendaftaran.imtihan') }}" class="btn primary-btn-outline">
                                {{ $isImtihan ? 'Ke Pendaftaran Pagar Nusa' : 'Ke Pendaftaran Imtihan' }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-md-12">
                    <div class="contact-form-wrapper">
                        <div class="section-title mb-4">
                            <span>Formulir {{ $judulHalaman }}</span>
                            <p class="mt-1">Kolom bertanda <span class="text-danger fw-bold">*</span> wajib diisi. Data otomatis tersimpan ke Manajemen Anggota Admin.</p>
                        </div>

                        @if(session('success'))
                        <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                            <h6 class="fw-bold mb-1">Alhamdulillah, Pendaftaran Berhasil!</h6>
                            <p class="mb-2">{{ session('success') }}</p>
                            @if(session('wa_url'))
                            <a href="{{ session('wa_url') }}" target="_blank" class="btn btn-sm btn-success">
                                <i class="lni lni-whatsapp"></i> Kirim Konfirmasi via WhatsApp Admin
                            </a>
                            @endif
                        </div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data" class="contact-form">
                            @csrf
                            <input type="hidden" name="jenis_pendaftaran" value="{{ $isImtihan ? 'imtihan' : 'pagar_nusa' }}">

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nomor WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Asal Ranting / Desa / Sekolah <span class="text-danger">*</span></label>
                                    <input type="text" name="asal_ranting" value="{{ old('asal_ranting') }}" placeholder="Contoh: Ranting Rogojampi / Pondok..." required />
                                </div>
                            </div>

                            <div class="row">
                                <div class="{{ $isImtihan ? 'col-12' : 'col-md-6' }}">
                                    <label class="form-label fw-semibold">Pekerjaan / Status Pelajar <span class="text-danger">*</span></label>
                                    <input type="text" name="pekerjaan" value="{{ old('pekerjaan') }}" placeholder="Contoh: Pelajar / Santri / Mahasiswa / Karyawan" required />
                                </div>
                                @if(!$isImtihan)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">NIK / NISN (Opsional)</label>
                                    <input type="text" name="nik" value="{{ old('nik') }}" placeholder="Nomor Induk Kependudukan / Pelajar" />
                                </div>
                                @endif
                            </div>

                            @if($isImtihan)
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tingkat Sabuk Saat Ini <span class="text-danger">*</span></label>
                                    <input type="text" name="sabuk_saat_ini" value="{{ old('sabuk_saat_ini') }}" placeholder="Contoh: Sabuk Putih / Hijau" required />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tingkat Tujuan Imtihan <span class="text-danger">*</span></label>
                                    <input type="text" name="sabuk_tujuan" value="{{ old('sabuk_tujuan') }}" placeholder="Contoh: Sabuk Kuning / Biru" required />
                                </div>
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea name="alamat" rows="3" placeholder="Tuliskan alamat lengkap di Kecamatan Rogojampi..." required>{{ old('alamat') }}</textarea>
                                </div>
                            </div>

                            @if($isImtihan)
                            <div class="row mb-4">
                                <div class="col-12 mb-2">
                                    <label class="form-label fw-semibold">Metode Pembayaran Imtihan <span class="text-danger">*</span></label>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="payment-option-card d-flex align-items-start gap-2 w-100 {{ old('metode_pembayaran', 'tunai') === 'tunai' ? 'selected' : '' }}" id="cardTunai">
                                        <input type="radio" name="metode_pembayaran" value="tunai" class="mt-1" style="width: auto; margin-bottom: 0;"
                                            {{ old('metode_pembayaran', 'tunai') === 'tunai' ? 'checked' : '' }} required>
                                        <div>
                                            <strong class="d-block">Pembayaran Tunai</strong>
                                            <small class="text-muted">Dibayarkan langsung ke bendahara/panitia ranting atau PAC Rogojampi.</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="payment-option-card d-flex align-items-start gap-2 w-100 {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}" id="cardQris">
                                        <input type="radio" name="metode_pembayaran" value="qris" class="mt-1" style="width: auto; margin-bottom: 0;"
                                            {{ old('metode_pembayaran') === 'qris' ? 'checked' : '' }} required>
                                        <div>
                                            <strong class="d-block">Pembayaran QRIS</strong>
                                            <small class="text-muted">Scan QRIS resmi Pagar Nusa Rogojampi lalu unggah bukti pembayaran.</small>
                                        </div>
                                    </label>
                                </div>

                                <div class="col-12 mt-2 {{ old('metode_pembayaran') === 'qris' ? '' : 'd-none' }}" id="qrisDetailBox">
                                    <div class="qris-box">
                                        <h6 class="fw-bold text-success mb-3">Scan Kode QRIS Pembayaran Imtihan</h6>
                                        @if($qrisList->count() > 0)
                                        <div class="row g-3">
                                            @foreach($qrisList as $idx => $qr)
                                            <div class="col-md-6">
                                                <label class="border rounded-3 p-3 bg-white d-block h-100" style="cursor: pointer;">
                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                        <input type="radio" name="qris_id" value="{{ $qr->id }}" style="width: auto; margin-bottom: 0;"
                                                            {{ old('qris_id', $idx === 0 ? $qr->id : '') == $qr->id ? 'checked' : '' }}>
                                                        <strong>{{ $qr->nama }}</strong>
                                                    </div>
                                                    @if($qr->nominal)
                                                    <div class="badge bg-success mb-2">Biaya: {{ $qr->nominal }}</div>
                                                    @endif
                                                    <div class="text-center my-2">
                                                        <img src="{{ asset($qr->gambar) }}" alt="{{ $qr->nama }}" class="img-fluid rounded border" style="max-height: 240px; object-fit: contain;">
                                                    </div>
                                                    @if($qr->keterangan)
                                                    <small class="text-muted d-block text-center">{{ $qr->keterangan }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                        @else
                                        <p class="text-muted mb-0">QRIS belum ditambahkan oleh admin. Silakan pilih metode Tunai atau hubungi admin PAC.</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <label class="form-label fw-semibold">
                                        Upload Bukti Pembayaran
                                        <span id="buktiRequiredMark" class="text-danger {{ old('metode_pembayaran') === 'qris' ? '' : 'd-none' }}">*</span>
                                        <small class="text-muted fw-normal" id="buktiHint">
                                            ({{ old('metode_pembayaran') === 'qris' ? 'Wajib untuk pembayaran QRIS' : 'Opsional untuk Tunai / wajib jika pilih QRIS' }})
                                        </small>
                                    </label>
                                    <input type="file" name="bukti_pembayaran" id="buktiPembayaranInput" accept="image/*,.pdf" class="form-control" style="border-radius: 14px; padding: 12px 18px;"
                                        {{ old('metode_pembayaran') === 'qris' ? 'required' : '' }} />
                                    <small class="text-muted">Format: JPG, PNG, WEBP, atau PDF (maks. 4 MB).</small>
                                </div>
                            </div>
                            @endif

                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn primary-btn rounded-full w-100">
                                        Kirim Pendaftaran Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('template.partials.footer')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
        let navbarTogglerNine = document.querySelector(".navbar-nine .navbar-toggler");
        if (navbarTogglerNine) {
            navbarTogglerNine.addEventListener("click", function () {
                navbarTogglerNine.classList.toggle("active");
            });
        }

        const metodeRadios = document.querySelectorAll('input[name="metode_pembayaran"]');
        const qrisDetailBox = document.getElementById('qrisDetailBox');
        const cardTunai = document.getElementById('cardTunai');
        const cardQris = document.getElementById('cardQris');
        const buktiInput = document.getElementById('buktiPembayaranInput');
        const buktiRequiredMark = document.getElementById('buktiRequiredMark');
        const buktiHint = document.getElementById('buktiHint');

        function updatePaymentUI() {
            const selected = document.querySelector('input[name="metode_pembayaran"]:checked');
            if (!selected || !qrisDetailBox) return;

            if (selected.value === 'qris') {
                qrisDetailBox.classList.remove('d-none');
                cardQris.classList.add('selected');
                cardTunai.classList.remove('selected');
                if (buktiInput) buktiInput.required = true;
                if (buktiRequiredMark) buktiRequiredMark.classList.remove('d-none');
                if (buktiHint) buktiHint.textContent = '(Wajib untuk pembayaran QRIS)';
            } else {
                qrisDetailBox.classList.add('d-none');
                cardTunai.classList.add('selected');
                cardQris.classList.remove('selected');
                if (buktiInput) buktiInput.required = false;
                if (buktiRequiredMark) buktiRequiredMark.classList.add('d-none');
                if (buktiHint) buktiHint.textContent = '(Opsional untuk Tunai / foto kwitansi)';
            }
        }

        metodeRadios.forEach(function (radio) {
            radio.addEventListener('change', updatePaymentUI);
        });
    </script>
</body>

</html>

@extends('layouts.app')

@section('main')
@php
    $qrisList = $qrisList ?? collect();
@endphp
<div class="page-heading d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h3 class="mb-1">Dashboard Admin</h3>
        <p class="text-muted mb-0">PAC PSNU Pagar Nusa Kecamatan Rogojampi — Ringkasan Data, QRIS & Sinkronisasi Pengaturan</p>
    </div>
    <a href="{{ route('header') }}" class="btn btn-primary">
        <i class="bi bi-gear me-1"></i> Kelola Pengaturan Website
    </a>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row align-items-center">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldProfile bi-people-fill" style="margin-left: 4%; margin-bottom: 5%;"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Anggota Aktif</h6>
                                    <h5 class="font-extrabold mb-0">{{ $total_anggota_aktif }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row align-items-center">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon red mb-2">
                                        <i class="iconly-boldProfile bi-person-x-fill" style="margin-left: 4%; margin-bottom: 5%;"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Anggota Non-aktif</h6>
                                    <h5 class="font-extrabold mb-0">{{ $total_anggota_nonaktif }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row align-items-center">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2">
                                        <i class="bi bi-newspaper" style="margin-left: 4%; margin-bottom: 5%;"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total News</h6>
                                    <h5 class="font-extrabold mb-0">{{ $total_artikel ?? 0 }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row align-items-center">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon purple mb-2">
                                        <i class="bi bi-camera-reels-fill" style="margin-left: 4%; margin-bottom: 5%;"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Video</h6>
                                    <h5 class="font-extrabold mb-0">{{ $total_video ?? 0 }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row">
        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Statistik Keanggotaan Pagar Nusa</h5>
                    <span class="badge bg-success">Total: {{ $total_semua_anggota }} Anggota</span>
                </div>
                <div class="card-body">
                    <div style="min-height: 250px; height: 280px; max-height: 280px; width: 100%;">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Manajemen Pendaftaran Anggota</h5>
                    <img src="{{ asset('assets/images/logo-pagar-nusa.png') }}" alt="PN" style="width: 34px; height: 34px; object-fit: contain;">
                </div>
                <div class="card-body">
                    <div class="border rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Pendaftaran Pagar Nusa</small>
                            <h5 class="fw-bold mb-0">{{ $total_pendaftaran_pn ?? 0 }} Pendaftar</h5>
                        </div>
                        <a href="{{ route('anggota.index', ['jenis' => 'pagar_nusa']) }}" class="btn btn-sm btn-primary">Kelola</a>
                    </div>
                    <div class="border rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Pendaftaran Imtihan Kenaikan Tingkat</small>
                            <h5 class="fw-bold mb-0">{{ $total_pendaftaran_ikt ?? 0 }} Peserta</h5>
                        </div>
                        <a href="{{ route('anggota.index', ['jenis' => 'imtihan']) }}" class="btn btn-sm btn-outline-success">Kelola</a>
                    </div>
                    <div class="border rounded-3 p-3 d-flex justify-content-between align-items-center bg-light">
                        <div>
                            <small class="text-muted d-block">Menunggu Verifikasi Admin</small>
                            <strong class="text-warning">{{ $menunggu_verifikasi ?? 0 }} Pendaftar</strong>
                        </div>
                        <a href="{{ route('header') }}" class="btn btn-sm btn-outline-success">Pengaturan Web</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CRUD QRIS langsung di Dashboard Admin -->
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="card-title mb-0"><i class="bi bi-qr-code-scan text-success me-1"></i> Kelola QRIS Pembayaran Imtihan</h5>
                        <small class="text-muted">QRIS aktif akan muncul pada halaman Pendaftaran Imtihan Kenaikan Tingkat saat peserta memilih metode QRIS.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#dashTambahQrisModal">
                            <i class="bi bi-plus-circle me-1"></i> Tambah QRIS
                        </button>
                        <a href="{{ route('qris.index') }}" class="btn btn-sm btn-outline-success">Halaman QRIS</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>QRIS</th>
                                    <th>Nama / Label</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($qrisList as $idx => $qr)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <a href="{{ asset($qr->gambar) }}" target="_blank">
                                            <img src="{{ asset($qr->gambar) }}" alt="{{ $qr->nama }}" style="width: 56px; height: 56px; object-fit: contain; border-radius: 6px; border: 1px solid #dee2e6; background: #fff;">
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $qr->nama }}</div>
                                        @if($qr->keterangan)
                                        <small class="text-muted">{{ $qr->keterangan }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $qr->nominal ?: '-' }}</td>
                                    <td>
                                        @if($qr->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Non-aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn icon btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#dashEditQrisModal{{ $qr->id }}" title="Edit QRIS">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a type="button" class="btn icon btn-sm btn-danger" onclick="notificationforDelete(event, this)" href="{{ route('qris.destroy', $qr->id) }}" title="Hapus QRIS">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada QRIS ditambahkan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Sinkronisasi Pengaturan & Halaman Utama</h5>
                        <small class="text-muted">Seluruh perubahan di menu Pengaturan otomatis tampil di Dashboard & Halaman Publik</small>
                    </div>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-globe"></i> Pratinjau Website
                    </a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold mb-0"><i class="bi bi-window-desktop text-success me-1"></i> Header Beranda</h6>
                                        <span class="badge {{ $data ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $data ? 'Tersinkron' : 'Default' }}
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-1"><strong>Judul:</strong> {{ \Illuminate\Support\Str::limit($data?->header ?: 'PSNU Pagar Nusa Kecamatan Rogojampi', 60) }}</p>
                                    <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit(strip_tags($data?->content ?: 'Default header Pagar Nusa'), 85) }}</p>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('header') }}" class="btn btn-sm btn-outline-success w-100">Edit Header</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold mb-0"><i class="bi bi-book text-success me-1"></i> Sejarah Pagar Nusa</h6>
                                        <span class="badge bg-success">Tersinkron</span>
                                    </div>
                                    <p class="text-muted small mb-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($tentang_kami?->tentang_kami ?: 'Sejarah Berdirinya PSNU Pagar Nusa (3 Januari 1986 - Ponpes Lirboyo, Kediri)'), 110) }}
                                    </p>
                                    <small class="text-success d-block">Referensi: pagarnusa.or.id/sejarah</small>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('setting_tentang_kami.index') }}" class="btn btn-sm btn-outline-success w-100">Edit Sejarah</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-xl-4">
                            <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold mb-0"><i class="bi bi-telephone text-success me-1"></i> Kontak Kami</h6>
                                        <span class="badge {{ $kontak_kami ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $kontak_kami ? 'Tersinkron' : 'Default' }}
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-1"><strong>Kontak:</strong> {{ \Illuminate\Support\Str::limit(strip_tags($kontak_kami?->contact ?: '-'), 55) }}</p>
                                    <p class="text-muted small mb-1"><strong>Alamat:</strong> {{ \Illuminate\Support\Str::limit(strip_tags($kontak_kami?->address ?: '-'), 55) }}</p>
                                    <p class="text-muted small mb-0"><strong>Jadwal:</strong> {{ \Illuminate\Support\Str::limit(strip_tags($kontak_kami?->schedule ?: '-'), 55) }}</p>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('setting_kontak_kami.index') }}" class="btn btn-sm btn-outline-success w-100">Edit Kontak Kami</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="border rounded-3 p-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                    <h6 class="fw-bold mb-0"><i class="bi bi-link-45deg text-success me-1"></i> Embed Link & Pendaftaran Tersinkron</h6>
                                    <a href="{{ route('embed_link') }}" class="btn btn-sm btn-primary">Edit Embed Link & Pendaftaran</a>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6 col-lg-3">
                                        <small class="text-muted d-block">WhatsApp Admin</small>
                                        <span class="badge {{ !empty($link_wa?->link) ? 'bg-success' : 'bg-secondary' }}">
                                            {{ !empty($link_wa?->link) ? 'Aktif' : 'Belum Diatur' }}
                                        </span>
                                        <div class="small text-truncate mt-1">{{ $link_wa?->link ?: '-' }}</div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <small class="text-muted d-block">Video YouTube Intro</small>
                                        <span class="badge {{ !empty($link_youtube?->link) ? 'bg-success' : 'bg-secondary' }}">
                                            {{ !empty($link_youtube?->link) ? 'Aktif' : 'Belum Diatur' }}
                                        </span>
                                        <div class="small text-truncate mt-1">{{ $link_youtube?->link ?: '-' }}</div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <small class="text-muted d-block">Pendaftaran Pagar Nusa</small>
                                        <span class="badge {{ (!empty($link_pendaftaran_pn?->link) || !empty($link_pendaftaran_pn?->pesan)) ? 'bg-success' : 'bg-info text-dark' }}">
                                            {{ !empty($link_pendaftaran_pn?->link) ? 'Link Kustom Aktif' : 'Form Online Aktif' }}
                                        </span>
                                        <div class="small text-truncate mt-1">{{ $link_pendaftaran_pn?->link ?: route('pendaftaran.pagar_nusa') }}</div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <small class="text-muted d-block">Pendaftaran Imtihan Kenaikan Tingkat</small>
                                        <span class="badge {{ (!empty($link_pendaftaran_ikt?->link) || !empty($link_pendaftaran_ikt?->pesan)) ? 'bg-success' : 'bg-info text-dark' }}">
                                            {{ !empty($link_pendaftaran_ikt?->link) ? 'Link Kustom Aktif' : 'Form Online Aktif' }}
                                        </span>
                                        <div class="small text-truncate mt-1">{{ $link_pendaftaran_ikt?->link ?: route('pendaftaran.imtihan') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah QRIS di Dashboard -->
<div class="modal fade text-left" id="dashTambahQrisModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title white">Tambah QRIS Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('qris.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama / Label QRIS <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: QRIS PAC Pagar Nusa Rogojampi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal Biaya Imtihan (Opsional)</label>
                        <input type="text" name="nominal" class="form-control" placeholder="Contoh: Rp 50.000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar QRIS <span class="text-danger">*</span></label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" selected>Aktif</option>
                            <option value="0">Non-aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan QRIS</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit QRIS di Dashboard -->
@foreach($qrisList as $qr)
<div class="modal fade text-left" id="dashEditQrisModal{{ $qr->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white">Edit QRIS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('qris.update', $qr->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama / Label QRIS <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" value="{{ $qr->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nominal Biaya Imtihan</label>
                        <input type="text" name="nominal" class="form-control" value="{{ $qr->nominal }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Gambar Saat Ini</label>
                        <img src="{{ asset($qr->gambar) }}" alt="{{ $qr->nama }}" style="max-height: 120px; border-radius: 6px; border: 1px solid #dee2e6;" class="mb-2">
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ $qr->keterangan }}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" {{ $qr->is_active ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !$qr->is_active ? 'selected' : '' }}>Non-aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
    const ctx = document.getElementById('myChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Persentase Anggota Pagar Nusa'],
                datasets: [
                    {
                        label: 'Anggota Non-aktif (%)',
                        data: [{{ $presentase_nonaktif }}],
                        borderWidth: 1,
                        backgroundColor: ['rgba(220, 53, 69, 0.7)'],
                        borderColor: ['rgba(220, 53, 69, 1)'],
                        borderRadius: 6,
                    },
                    {
                        label: 'Anggota Aktif (%)',
                        data: [{{ $presentase_aktif }}],
                        borderWidth: 1,
                        backgroundColor: ['rgba(15, 107, 50, 0.8)'],
                        borderColor: ['rgba(15, 107, 50, 1)'],
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                let value = context.raw || 0;
                                return `${label}: ${value}%`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                }
            }
        });
    }
</script>
@endsection

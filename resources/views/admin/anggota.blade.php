@extends('layouts.app')

@push('css')
<link rel="stylesheet" href="{{ asset('assets/admin/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/css/pages/simple-datatables.css') }}">
@endpush

@section('main')
@php
    $activeTab = $activeTab ?? 'pagar_nusa';
    $anggota_pn = $anggota_pn ?? collect();
    $anggota_ikt = $anggota_ikt ?? collect();
    $qrisList = $qrisList ?? collect();
@endphp

<div class="page-heading d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h3>Manajemen Anggota & Pendaftaran</h3>
        <p class="text-muted mb-0">Kelola data pendaftar Anggota Baru Pagar Nusa dan peserta Imtihan Kenaikan Tingkat Kecamatan Rogojampi.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahAnggotaPN">
            <i class="bi bi-person-plus me-1"></i> Tambah Pagar Nusa
        </button>
        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#tambahAnggotaIKT">
            <i class="bi bi-award me-1"></i> Tambah Imtihan
        </button>
    </div>
</div>

<div class="page-content">
    <section class="row mb-3">
        <div class="col-md-6">
            <div class="card mb-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Pendaftaran Pagar Nusa</h6>
                        <h4 class="fw-bold mb-0">{{ $anggota_pn->count() }} Pendaftar</h4>
                        <small class="text-warning">{{ $anggota_pn->where('status_pendaftaran', 'menunggu')->count() }} Menunggu Verifikasi</small>
                    </div>
                    <div class="stats-icon green">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Pendaftaran Imtihan Kenaikan Tingkat</h6>
                        <h4 class="fw-bold mb-0">{{ $anggota_ikt->count() }} Peserta</h4>
                        <small class="text-warning">{{ $anggota_ikt->where('status_pendaftaran', 'menunggu')->count() }} Menunggu Verifikasi</small>
                    </div>
                    <div class="stats-icon purple">
                        <i class="bi bi-award-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header pb-0">
                    <ul class="nav nav-tabs" id="anggotaTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $activeTab === 'pagar_nusa' ? 'active' : '' }}"
                                href="{{ route('anggota.index', ['jenis' => 'pagar_nusa']) }}">
                                <i class="bi bi-people-fill me-1"></i> Pendaftaran Pagar Nusa ({{ $anggota_pn->count() }})
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ $activeTab === 'imtihan' ? 'active' : '' }}"
                                href="{{ route('anggota.index', ['jenis' => 'imtihan']) }}">
                                <i class="bi bi-award-fill me-1"></i> Pendaftaran Imtihan Kenaikan Tingkat ({{ $anggota_ikt->count() }})
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body pt-4">
                    @if($activeTab === 'pagar_nusa')
                    <div class="table-responsive">
                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th>ID Anggota</th>
                                    <th>Nama</th>
                                    <th>Tgl Lahir</th>
                                    <th>Asal Ranting</th>
                                    <th>No HP</th>
                                    <th>Verifikasi</th>
                                    <th>Keanggotaan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($anggota_pn as $item)
                                <tr>
                                    <td><span class="fw-semibold">{{ $item->id_anggota }}</span></td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->nama }}</div>
                                        <small class="text-muted">{{ $item->pekerjaan ?: '-' }} | {{ \Illuminate\Support\Str::limit($item->alamat, 35) }}</small>
                                    </td>
                                    <td>{{ $item->tanggal_lahir }}</td>
                                    <td>{{ $item->asal_ranting ?: '-' }}</td>
                                    <td>{{ $item->no_hp }}</td>
                                    <td>
                                        @php $sp = $item->status_pendaftaran ?? ($item->status ? 'diterima' : 'menunggu'); @endphp
                                        @if($sp === 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @elseif($sp === 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Non-aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            @if(($item->status_pendaftaran ?? 'menunggu') !== 'diterima')
                                            <form action="{{ route('anggota.verifikasi', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status_pendaftaran" value="diterima">
                                                <button type="submit" class="btn icon btn-sm btn-success" title="Terima Pendaftaran">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            @endif
                                            <button type="button" class="btn icon btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editAnggota{{ $item->id }}" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a type="button" class="btn icon btn-sm btn-danger" onclick="notificationforDelete(event, this)" href="{{ route('anggota.destroy', $item->id) }}" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th>ID Peserta</th>
                                    <th>Nama</th>
                                    <th>Asal Ranting</th>
                                    <th>No HP</th>
                                    <th>Kenaikan Sabuk</th>
                                    <th>Pembayaran</th>
                                    <th>Verifikasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($anggota_ikt as $item)
                                <tr>
                                    <td><span class="fw-semibold">{{ $item->id_anggota }}</span></td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->nama }}</div>
                                        <small class="text-muted">{{ $item->pekerjaan ?: '-' }} | {{ $item->tanggal_lahir }}</small>
                                    </td>
                                    <td>{{ $item->asal_ranting ?: '-' }}</td>
                                    <td>{{ $item->no_hp }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $item->sabuk_saat_ini ?: '-' }}</span>
                                        <i class="bi bi-arrow-right mx-1"></i>
                                        <span class="badge bg-success">{{ $item->sabuk_tujuan ?: '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ ($item->metode_pembayaran ?? 'tunai') === 'qris' ? 'bg-info text-dark' : 'bg-secondary' }} text-uppercase">
                                            {{ $item->metode_pembayaran ?: 'tunai' }}
                                        </span>
                                        @if($item->bukti_pembayaran)
                                        <div class="mt-1">
                                            <a href="{{ asset($item->bukti_pembayaran) }}" target="_blank" class="btn btn-xs btn-outline-success py-0 px-2" style="font-size: 0.75rem;">
                                                <i class="bi bi-receipt"></i> Lihat Bukti
                                            </a>
                                        </div>
                                        @else
                                        <small class="d-block text-muted">Tanpa bukti</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php $sp = $item->status_pendaftaran ?? 'menunggu'; @endphp
                                        @if($sp === 'diterima')
                                            <span class="badge bg-success">Diterima</span>
                                        @elseif($sp === 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            @if(($item->status_pendaftaran ?? 'menunggu') !== 'diterima')
                                            <form action="{{ route('anggota.verifikasi', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status_pendaftaran" value="diterima">
                                                <button type="submit" class="btn icon btn-sm btn-success" title="Terima Peserta">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            @endif
                                            <button type="button" class="btn icon btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editAnggota{{ $item->id }}" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a type="button" class="btn icon btn-sm btn-danger" onclick="notificationforDelete(event, this)" href="{{ route('anggota.destroy', $item->id) }}" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah Pagar Nusa -->
<div class="modal fade text-left" id="tambahAnggotaPN" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title white">Tambah Pendaftar Pagar Nusa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form form-vertical" method="post" action="{{ route('anggota.store') }}">
                    @csrf
                    <input type="hidden" name="jenis_pendaftaran" value="pagar_nusa">
                    <div class="row g-2">
                        <div class="col-12">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" required placeholder="Nama Lengkap">
                        </div>
                        <div class="col-md-6">
                            <label>Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_lahir" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_hp" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label>Asal Ranting / Desa / Sekolah <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="asal_ranting" required placeholder="Ranting di Kec. Rogojampi">
                        </div>
                        <div class="col-md-6">
                            <label>Pekerjaan / Status Pelajar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="pekerjaan" required placeholder="Pelajar / Santri / Umum">
                        </div>
                        <div class="col-md-6">
                            <label>NIK / NISN (Opsional)</label>
                            <input type="text" class="form-control" name="nik" placeholder="Opsional">
                        </div>
                        <div class="col-12">
                            <label>Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" required rows="3" placeholder="Alamat lengkap"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Status Pendaftaran</label>
                            <select name="status_pendaftaran" class="form-select">
                                <option value="diterima">Diterima</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Status Keanggotaan</label>
                            <select name="status" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Non-aktif</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary me-1">Simpan</button>
                            <button type="reset" class="btn btn-light-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Imtihan Kenaikan Tingkat -->
<div class="modal fade text-left" id="tambahAnggotaIKT" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title white">Tambah Peserta Imtihan Kenaikan Tingkat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form form-vertical" method="post" action="{{ route('anggota.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="jenis_pendaftaran" value="imtihan">
                    <div class="row g-2">
                        <div class="col-12">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" required placeholder="Nama Lengkap">
                        </div>
                        <div class="col-md-6">
                            <label>Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_lahir" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_hp" required placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label>Asal Ranting / Desa / Sekolah <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="asal_ranting" required placeholder="Ranting di Kec. Rogojampi">
                        </div>
                        <div class="col-12">
                            <label>Pekerjaan / Status Pelajar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="pekerjaan" required placeholder="Pelajar / Santri / Umum">
                        </div>
                        <div class="col-md-6">
                            <label>Sabuk Saat Ini <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="sabuk_saat_ini" required placeholder="Misal: Sabuk Putih">
                        </div>
                        <div class="col-md-6">
                            <label>Sabuk Tujuan Imtihan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="sabuk_tujuan" required placeholder="Misal: Sabuk Kuning">
                        </div>
                        <div class="col-md-6">
                            <label>Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select">
                                <option value="tunai">Tunai</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Bukti Pembayaran (Opsional)</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*,.pdf">
                        </div>
                        <div class="col-12">
                            <label>Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" required rows="2" placeholder="Alamat lengkap"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Status Pendaftaran</label>
                            <select name="status_pendaftaran" class="form-select">
                                <option value="diterima">Diterima</option>
                                <option value="menunggu">Menunggu</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Status Keanggotaan</label>
                            <select name="status" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Non-aktif</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary me-1">Simpan</button>
                            <button type="reset" class="btn btn-light-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Anggota -->
@foreach(($activeTab === 'pagar_nusa' ? $anggota_pn : $anggota_ikt) as $item)
<div class="modal fade text-left" id="editAnggota{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title white">Edit Data ({{ $item->id_anggota }})</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="form form-vertical" method="post" action="{{ route('anggota.update', $item->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="row g-2">
                        <div class="col-12">
                            <label>Kategori Pendaftaran</label>
                            <select name="jenis_pendaftaran" class="form-select">
                                <option value="pagar_nusa" {{ ($item->jenis_pendaftaran ?? 'pagar_nusa') === 'pagar_nusa' ? 'selected' : '' }}>Pendaftaran Pagar Nusa</option>
                                <option value="imtihan" {{ ($item->jenis_pendaftaran ?? '') === 'imtihan' ? 'selected' : '' }}>Pendaftaran Imtihan Kenaikan Tingkat</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label>Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" value="{{ $item->nama }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_lahir" value="{{ $item->tanggal_lahir }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="no_hp" value="{{ $item->no_hp }}" required>
                        </div>
                        <div class="col-12">
                            <label>Asal Ranting / Desa / Sekolah <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="asal_ranting" value="{{ $item->asal_ranting }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Pekerjaan / Status Pelajar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="pekerjaan" value="{{ $item->pekerjaan }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>NIK</label>
                            <input type="text" class="form-control" name="nik" value="{{ $item->nik }}">
                        </div>
                        <div class="col-md-6">
                            <label>Sabuk Saat Ini (Imtihan)</label>
                            <input type="text" class="form-control" name="sabuk_saat_ini" value="{{ $item->sabuk_saat_ini }}">
                        </div>
                        <div class="col-md-6">
                            <label>Sabuk Tujuan (Imtihan)</label>
                            <input type="text" class="form-control" name="sabuk_tujuan" value="{{ $item->sabuk_tujuan }}">
                        </div>
                        <div class="col-md-6">
                            <label>Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select">
                                <option value="tunai" {{ ($item->metode_pembayaran ?? 'tunai') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                                <option value="qris" {{ ($item->metode_pembayaran ?? '') === 'qris' ? 'selected' : '' }}>QRIS</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Bukti Pembayaran</label>
                            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*,.pdf">
                            @if($item->bukti_pembayaran)
                            <a href="{{ asset($item->bukti_pembayaran) }}" target="_blank" class="small text-success">Lihat bukti saat ini</a>
                            @endif
                        </div>
                        <div class="col-12">
                            <label>Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" required rows="2">{{ $item->alamat }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Verifikasi Pendaftaran</label>
                            <select class="form-select" name="status_pendaftaran">
                                <option value="menunggu" {{ ($item->status_pendaftaran ?? '') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diterima" {{ ($item->status_pendaftaran ?? '') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="ditolak" {{ ($item->status_pendaftaran ?? '') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Status Keanggotaan</label>
                            <select class="form-select" name="status">
                                <option value="1" {{ $item->status ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ !$item->status ? 'selected' : '' }}>Non-aktif</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary me-1">Simpan Perubahan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('js')
<script src="{{ asset('assets/admin/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('assets/admin/js/pages/simple-datatables.js') }}"></script>
@endpush

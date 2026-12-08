@extends('layouts.app')

@section('main')
<div class="page-heading d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <h3>Pengaturan QRIS Pembayaran Imtihan</h3>
        <p class="text-muted mb-0">Kelola kode QRIS yang ditampilkan pada formulir Pendaftaran Imtihan Kenaikan Tingkat.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahQrisModal">
            <i class="bi bi-qr-code me-1"></i> Tambah QRIS
        </button>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-success">Kembali ke Dashboard</a>
    </div>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partials.setting_tabs')

                    @if($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="table-responsive mt-4">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Gambar QRIS</th>
                                    <th>Nama / Label QRIS</th>
                                    <th>Nominal</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($qris as $idx => $qr)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>
                                        <a href="{{ asset($qr->gambar) }}" target="_blank">
                                            <img src="{{ asset($qr->gambar) }}" alt="{{ $qr->nama }}" style="width: 72px; height: 72px; object-fit: contain; border-radius: 8px; border: 1px solid #dee2e6; background: #fff;">
                                        </a>
                                    </td>
                                    <td class="fw-semibold">{{ $qr->nama }}</td>
                                    <td>{{ $qr->nominal ?: '-' }}</td>
                                    <td>{{ $qr->keterangan ?: '-' }}</td>
                                    <td>
                                        @if($qr->is_active)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Non-aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn icon btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editQrisModal{{ $qr->id }}" title="Edit QRIS">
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
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada data QRIS. Klik "Tambah QRIS" untuk menambahkan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Tambah QRIS -->
<div class="modal fade text-left" id="tambahQrisModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title white">Tambah QRIS Baru</h5>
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
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Pastikan nama merchant sesuai"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" selected>Aktif (Tampil di Form Imtihan)</option>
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

<!-- Modal Edit QRIS -->
@foreach($qris as $qr)
<div class="modal fade text-left" id="editQrisModal{{ $qr->id }}" tabindex="-1" aria-hidden="true">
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
                        <label class="form-label d-block">Gambar QRIS Saat Ini</label>
                        <img src="{{ asset($qr->gambar) }}" alt="{{ $qr->nama }}" style="max-height: 140px; border-radius: 8px; border: 1px solid #dee2e6;" class="mb-2">
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar QRIS.</small>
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
@endsection

@extends('layouts.app')

@section('main')
<div class="page-heading d-flex justify-content-between align-items-center">
    <h3>Pengaturan Sejarah Pagar Nusa</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-success">Kembali ke Dashboard</a>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partials.setting_tabs')
                    <div class="tab-content pb-4" id="myTabContent">
                        <div class="alert alert-light border mt-4 mb-0">
                            <small class="text-muted">
                                Bagian Sejarah di beranda mengacu pada sejarah resmi <a href="https://pagarnusa.or.id/sejarah/" target="_blank" class="text-success fw-semibold">pagarnusa.or.id/sejarah</a>.
                                Anda dapat menyimpan atau memperbarui catatan Sejarah di bawah ini.
                            </small>
                        </div>
                        <form class="form form-vertical" method="post" action="{{ route('setting_tentang_kami.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12 mb-2 mt-4">
                                        <label for="tentang_kami">Ringkasan Sejarah PSNU Pagar Nusa</label>
                                        <div class="form-group">
                                            <input type="hidden" name="id" value="{{ $data == null ? '' : $data->id }}">
                                            <textarea id="tentang_kami" class="summernote" name="tentang_kami" required>{{ $data == null ? 'Lahirnya Pencak Silat Nahdlatul Ulama (PSNU) Pagar Nusa berawal dari keprihatinan para ulama dan pendekar Nahdlatul Ulama terhadap surutnya tradisi pencak silat di lingkungan pondok pesantren, hingga dideklarasikan pada 3 Januari 1986 di Pondok Pesantren Lirboyo, Kediri.' : $data->tentang_kami }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="motivating">Tahap 1: Inisiasi & Musyawarah Tebuireng (1985)</label>
                                        <div class="form-group">
                                            <textarea id="motivating" class="summernote" name="motivating" required>{{ $data == null ? 'KH. Suharbillah sowan kepada KH. A. Mustofa Bisri (Gus Mus) yang mengarahkannya menemui KH. Abdullah Maksum Jauhari (Gus Maksum) di Lirboyo, lalu digelar musyawarah awal di Ponpes Tebuireng Jombang pada 27 September 1985.' : $data->motivating }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="healing">Tahap 2: Deklarasi Lirboyo (3 Januari 1986)</label>
                                        <div class="form-group">
                                            <textarea id="healing" class="summernote" name="healing" required>{{ $data == null ? 'Pada 3 Januari 1986 M (22 Rabiul Akhir 1406 H) di Ponpes Lirboyo Kediri, secara resmi didirikan IPS-NU Pagar Nusa dengan KH. Abdullah Maksum Jauhari (Gus Maksum) sebagai Ketua Umum pertama.' : $data->healing }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="refreshing">Tahap 3: Nama, Lambang & Badan Otonom NU</label>
                                        <div class="form-group">
                                            <textarea id="refreshing" class="summernote" name="refreshing" required>{{ $data == null ? 'Nama Pagar Nusa diusulkan oleh KH. Mujib Ridlwan dan KH. Anas Thohir, lambang segi lima oleh KH. Suharbillah, lalu disahkan menjadi Lembaga NU (1999) dan Banom NU pada Muktamar NU ke-31 di Boyolali (2004).' : $data->refreshing }}</textarea>
                                        </div>
                                    </div>
                                    @if($data != null && $data->foto)
                                    <div class="col-12 mb-2 mt-3">
                                        <label class="d-block mb-1">Foto / Lambang Saat Ini</label>
                                        <img src="{{ asset($data->foto) }}" alt="Sejarah Pagar Nusa" width="160" class="rounded border">
                                    </div>
                                    @endif
                                    <div class="col-12">
                                        <label for="foto">Foto / Lambang (Opsional)</label>
                                        <div class="form-group mt-2">
                                            <input type="file" id="foto" class="form-control" name="foto" accept="image/*">
                                        </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Simpan Pengaturan Sejarah</button>
                                        <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

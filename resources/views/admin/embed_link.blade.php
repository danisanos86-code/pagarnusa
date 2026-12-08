@extends('layouts.app')

@section('main')
<div class="page-heading d-flex justify-content-between align-items-center">
    <h3>Pengaturan Embed Link & Pendaftaran</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-success">Kembali ke Dashboard</a>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partials.setting_tabs')
                    <div class="tab-content pb-4" id="myTabContent">
                        <form class="form form-vertical" method="post" action="{{ route('embed_link_proccess') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <h5 class="mt-4 text-success fw-bold">1. Embed WhatsApp Admin</h5>
                                    <div class="col-12 mb-2 mt-2">
                                        <label for="link_wa">Link WhatsApp (contoh: https://wa.me/6281234567890)</label>
                                        <div class="form-group">
                                            <input type="hidden" name="wa_id" value="{{ $link_wa == null ? '' : $link_wa->id }}">
                                            <input type="text" id="link_wa" class="form-control" name="link_wa" placeholder="https://wa.me/628..." value="{{ $link_wa?->link }}">
                                        </div>
                                    </div>

                                    <div class="col-12 mt-2">
                                        <label for="pesan">Pesan Default WhatsApp</label>
                                        <div class="form-group">
                                            <textarea name="pesan" class="form-control" id="pesan" placeholder="Assalamualaikum, saya ingin bertanya tentang Pagar Nusa Kec. Rogojampi" rows="3">{{ $link_wa?->pesan }}</textarea>
                                        </div>
                                    </div>

                                    <h5 class="mt-4 mb-2 text-success fw-bold">2. Embed YouTube Profil</h5>
                                    <div class="col-12 mb-2">
                                        <label for="link_youtube">Link Video YouTube</label>
                                        <div class="form-group">
                                            <input type="hidden" name="youtube_id" value="{{ $link_youtube == null ? '' : $link_youtube->id }}">
                                            <input type="text" id="link_youtube" class="form-control" name="link_youtube" placeholder="https://www.youtube.com/watch?v=..." value="{{ $link_youtube?->link }}">
                                        </div>
                                    </div>

                                    <h5 class="mt-4 mb-2 text-success fw-bold">3. Pengaturan Pendaftaran Pagar Nusa</h5>
                                    <div class="col-12 mb-2">
                                        <label for="link_pendaftaran_pn">Link Eksternal Pendaftaran Pagar Nusa (Opsional, misal Google Form)</label>
                                        <div class="form-group">
                                            <input type="text" id="link_pendaftaran_pn" class="form-control" name="link_pendaftaran_pn" placeholder="Kosongkan jika menggunakan formulir online website" value="{{ $link_pendaftaran_pn?->link }}">
                                        </div>
                                    </div>
                                    <div class="col-12 mb-2">
                                        <label for="pesan_pendaftaran_pn">Keterangan Pendaftaran Pagar Nusa</label>
                                        <div class="form-group">
                                            <textarea id="pesan_pendaftaran_pn" name="pesan_pendaftaran_pn" class="form-control" rows="3" placeholder="Informasi singkat pendaftaran anggota baru Pagar Nusa Kec. Rogojampi">{{ $link_pendaftaran_pn?->pesan }}</textarea>
                                        </div>
                                    </div>

                                    <h5 class="mt-4 mb-2 text-success fw-bold">4. Pengaturan Pendaftaran Imtihan Kenaikan Tingkat</h5>
                                    <div class="col-12 mb-2">
                                        <label for="link_pendaftaran_ikt">Link Eksternal Pendaftaran Imtihan (Opsional, misal Google Form)</label>
                                        <div class="form-group">
                                            <input type="text" id="link_pendaftaran_ikt" class="form-control" name="link_pendaftaran_ikt" placeholder="Kosongkan jika menggunakan formulir online website" value="{{ $link_pendaftaran_ikt?->link }}">
                                        </div>
                                    </div>
                                    <div class="col-12 mb-2">
                                        <label for="pesan_pendaftaran_ikt">Keterangan Pendaftaran Imtihan Kenaikan Tingkat</label>
                                        <div class="form-group">
                                            <textarea id="pesan_pendaftaran_ikt" name="pesan_pendaftaran_ikt" class="form-control" rows="3" placeholder="Informasi singkat pendaftaran Imtihan / UKT Kec. Rogojampi">{{ $link_pendaftaran_ikt?->pesan }}</textarea>
                                        </div>
                                    </div>

                                    <h5 class="mt-4 mb-2 text-success fw-bold">5. Embed Google Maps Sekretariat</h5>
                                    <div class="col-12 mb-2">
                                        <label for="link_maps">URL Embed Google Maps (src iframe, opsional)</label>
                                        <div class="form-group">
                                            <input type="text" id="link_maps" class="form-control" name="link_maps" placeholder="Default: Kecamatan Rogojampi, Banyuwangi" value="{{ $link_maps?->link }}">
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end mt-3">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Simpan Pengaturan</button>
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

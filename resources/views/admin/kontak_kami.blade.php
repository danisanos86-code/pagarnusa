@extends('layouts.app')

@section('main')
<div class="page-heading d-flex justify-content-between align-items-center">
    <h3>Pengaturan Kontak Kami</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-success">Kembali ke Dashboard</a>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partials.setting_tabs')
                    <div class="tab-content pb-4" id="myTabContent">
                        <form class="form form-vertical" method="post" action="{{ route('setting_kontak_kami.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12 mb-2 mt-4">
                                        <label for="contact">Kontak (Telepon / WhatsApp / Email)</label>
                                        <div class="form-group">
                                            <input type="hidden" name="id" value="{{ $data == null ? '' : $data->id }}">
                                            <textarea id="contact" class="summernote" name="contact" required rows="4">{{ $data == null ? '' : $data->contact }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="address">Alamat Sekretariat</label>
                                        <div class="form-group">
                                            <textarea id="address" class="summernote" name="address" required rows="4">{{ $data == null ? '' : $data->address }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="schedule">Jadwal Latihan & Pelayanan</label>
                                        <div class="form-group">
                                            <textarea id="schedule" class="summernote" name="schedule" required rows="4">{{ $data == null ? '' : $data->schedule }}</textarea>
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

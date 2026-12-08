@extends('layouts.app')

@section('main')
<div class="page-heading d-flex justify-content-between align-items-center">
    <h3>Pengaturan Header Beranda</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-success">Kembali ke Dashboard</a>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partials.setting_tabs')
                    <div class="tab-content pb-4" id="myTabContent">
                        <form class="form form-vertical" method="post" action="{{ route('header_proccess') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12 mb-2 mt-4">
                                        <label for="judul">Judul Header</label>
                                        <div class="form-group">
                                            <input type="hidden" name="id" value="{{ $data == null ? '' : $data->id }}">
                                            <input type="text" id="judul" class="form-control" name="judul" value="{{ $data == null ? '' : $data->header }}" required placeholder="Contoh: PSNU Pagar Nusa Kecamatan Rogojampi">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="content">Konten / Deskripsi Singkat</label>
                                        <div class="form-group">
                                            <textarea id="content" class="summernote" name="content" required>{{ $data == null ? '' : $data->content }}</textarea>
                                        </div>
                                    </div>
                                    @if($data != null && $data->foto)
                                    <div class="col-12 mb-2 mt-3">
                                        <label class="d-block mb-1">Foto Saat Ini</label>
                                        <img src="{{ asset($data->foto) }}" alt="Header" width="180" class="rounded border">
                                    </div>
                                    @endif
                                    <div class="col-12">
                                        <label for="foto">Foto Header</label>
                                        <div class="form-group mt-2">
                                            <input type="file" id="foto" class="form-control" name="foto" accept="image/*">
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

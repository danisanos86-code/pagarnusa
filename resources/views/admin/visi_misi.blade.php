@extends('layouts.app')

@section('main')
<div class="page-heading d-flex justify-content-between align-items-center">
    <h3>Pengaturan Visi & Misi</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-success">Kembali ke Dashboard</a>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    @include('admin.partials.setting_tabs')
                    <div class="tab-content pb-4" id="myTabContent">
                        <form class="form form-vertical" method="post" action="{{ route('visi_misi_proccess') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12 mb-2 mt-4">
                                        <label for="visi">Visi Pagar Nusa Kecamatan Rogojampi</label>
                                        <div class="form-group">
                                            <input type="hidden" name="visi_id" value="{{ $visi == null ? '' : $visi->id }}">
                                            <textarea id="visi" class="summernote" name="visi" required>{{ $visi == null ? '' : $visi->visi_misi }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-2">
                                        <label for="misi">Misi Pagar Nusa Kecamatan Rogojampi</label>
                                        <div class="form-group">
                                            <input type="hidden" name="misi_id" value="{{ $misi == null ? '' : $misi->id }}">
                                            <textarea id="misi" class="summernote" name="misi" required>{{ $misi == null ? '' : $misi->visi_misi }}</textarea>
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

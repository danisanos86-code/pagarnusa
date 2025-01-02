@extends('layouts.app')

@push('css')

<link rel="stylesheet" href="{{ asset('assets/admin/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/css/pages/simple-datatables.css') }}">
@endpush

@section('main')
<div class="page-heading">
    <h3>Header</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{route('header')}}"
                                role="tab">Header</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link " href="{{route('visi_misi')}}"
                                role="tab">Visi & Misi</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" href="{{route('embed_link')}}"
                                role="tab">Embed Link</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" href="{{route('setting_kontak_kami.index')}}"
                                role="tab">Kontak Kami</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" href="{{route('setting_tentang_kami.index')}}"
                                role="tab">Tentang Kami</a>
                        </li>
                    </ul>
                    <div class="tab-content pb-4" id="myTabContent">
                        <form class="form form-vertical" method="post" action="{{route('header_proccess')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12 mb-2 mt-4">
                                        <label for="">Judul</label>
                                        <div class="form-group">
                                            <input type="hidden" name="id" value="{{$data == null ? '' : $data->id}}">
                                            <input type="text" class="form-control" name="judul" value="{{$data == null ? '' : $data->header}}" required placeholder="Judul">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="">Konten</label>
                                        <div class="form-group">
                                            <textarea class="summernote" name="content" required>
                                            {{$data == null ? '' : $data->content}}
                                            </textarea>
                                        </div>
                                    </div>
                                    @if($data != null)
                                    <div class="col-12 mb-2 mt-3">
                                        <img src="{{url($data->foto)}}" alt="" width="150">
                                    </div>
                                    @endif
                                    <div class="col-12">
                                        <label for="">Foto</label>
                                        <div class="form-group mt-2">
                                            <input type="file" class="form-control" name="foto" placeholder="Foto" value="">
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Submit</button>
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

@push('js')
<script src="{{ asset('assets/admin/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('assets/admin/js/pages/simple-datatables.js') }}"></script>
@endpush

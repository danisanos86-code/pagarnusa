@extends('layouts.app')

@push('css')

<link rel="stylesheet" href="{{ asset('assets/admin/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/css/pages/simple-datatables.css') }}">
@endpush

@section('main')
<div class="page-heading">
    <h3>Embed Links</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" href="{{route('header')}}"
                                role="tab">Header</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" href="{{route('visi_misi')}}"
                                role="tab">Visi & Misi</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" href="{{route('embed_link')}}"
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
                        <form class="form form-vertical" method="post" action="{{route('embed_link_proccess')}}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <h4 class="mt-4">Embed Wa</h4>
                                    <div class="col-12 mb-2 mt-4">
                                        <label for="">Link</label>
                                        <div class="form-group">
                                            <input type="hidden" name="wa_id" value="{{$link_wa == null ? '' : $link_wa->id}}">
                                            <input type="text" class="form-control" name="link_wa" required placeholder="Link" value="{{$link_wa?->link}}">
                                        </div>
                                    </div>

                                    <div class="col-12 mt-2">
                                        <label for="">Pesan</label>
                                        <div class="form-group">
                                            <textarea name="pesan" class="form-control" id="pesan" required placeholder="Pesan" rows="4">{{$link_wa?->pesan}}</textarea>
                                        </div>
                                    </div>

                                    <h4 class="mt-3 mb-3">Embed Youtube</h4>
                                    <div class="col-12 mb-2">
                                        <label for="">Link</label>
                                        <div class="form-group">
                                            <input type="hidden" name="youtube_id" value="{{$link_youtube == null ? '' : $link_youtube->id}}">
                                            <input type="text" class="form-control" name="link_youtube" required placeholder="Link" value="{{$link_youtube?->link}}">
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

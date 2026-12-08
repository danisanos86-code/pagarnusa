@extends('layouts.app')

@push('css')

<link rel="stylesheet" href="{{ asset('assets/admin/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/css/pages/simple-datatables.css') }}">
@endpush

@section('main')
<div class="page-heading">
    <h3>Data News / Berita</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahArtikel">
                    Tambah News / Berita
                </button>
                <div class="modal fade text-left" id="tambahArtikel" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary">
                                <h5 class="modal-title white">Tambah News Baru</h5>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="form form-vertical" method="post" action="{{route('artikel.store')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-12 mb-2">
                                                <label for="">Judul</label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="judul" required placeholder="Judul">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="">Foto</label>
                                                <div class="form-group">
                                                    <input type="file" class="form-control" name="photo" required placeholder="Foto">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="">Konten</label>
                                                <div class="form-group">
                                                    <textarea class="summernote" name="content" required>
                                                        Place <em>some</em> <u>text</u> <strong>here</strong>
                                                    </textarea>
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
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Foto</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($artikel as $item)
                        <tr>
                            <td>{{$item->judul}}</td>
                            <td><img src="{{url($item->photo)}}" alt="" width="50"></td>
                            <td>
                                <div class="d-flex">
                                    <button type="button" class="btn icon btn-warning mx-2" data-bs-toggle="modal" data-bs-target="#edit{{$item->id}}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <div class="modal fade text-left" id="edit{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning">
                                                    <h5 class="modal-title white">Edit News</h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form class="form form-vertical" method="post" action="{{route('artikel.update', $item->id)}}" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="form-body">
                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <label for="">Judul</label>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" name="judul" required placeholder="Judul" value="{{$item->judul}}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <img src="{{url($item->photo)}}" alt="" width="150">
                                                                    <label for="">Foto</label>
                                                                    <div class="form-group mt-2">
                                                                        <input type="file" class="form-control" name="photo" placeholder="Foto" value="">
                                                                    </div>
                                                                </div>

                                                                <div class="col-12">
                                                                    <label for="">Konten</label>
                                                                    <div class="form-group">
                                                                        <textarea class="summernote" name="content" required>
                                                                        {{$item->content}}
                                                                        </textarea>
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
                                    </div> <a type="button" class="btn icon btn-danger" onclick="notificationforDelete(event, this)" href="{{route('artikel.destroy', $item->id)}}"><i class="bi bi-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection

@push('js')
<script src="{{ asset('assets/admin/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('assets/admin/js/pages/simple-datatables.js') }}"></script>
@endpush

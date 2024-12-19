@extends('layouts.app')

@push('css')

<link rel="stylesheet" href="{{ asset('assets/admin/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/css/pages/simple-datatables.css') }}">
@endpush

@section('main')
<div class="page-heading">
    <h3>Data Anggota</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahAnggota">
                    Tambah Anggota
                </button>
                <div class="modal fade text-left" id="tambahAnggota" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-primary">
                                <h5 class="modal-title white">Tambah Anggota Baru</h5>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form class="form form-vertical" method="post" action="{{route('anggota.store')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-12 mb-2">
                                                <label for="">Nama</label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="nama" required placeholder="Nama">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="">Tanggal Lahir</label>
                                                <div class="form-group">
                                                    <input type="date" class="form-control" name="tanggal_lahir" required placeholder="Tanggal Lahir">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="">Alamat</label>
                                                <div class="form-group">
                                                    <textarea name="alamat" class="form-control" id="alamat" required placeholder="Alamat" rows="4"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="">Nomor HP</label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="no_hp" required placeholder="Nomor HP">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="">NIK</label>
                                                <div class="form-group">
                                                    <input type="test" class="form-control" name="nik" required placeholder="NIK">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="">Pekerjaan</label>
                                                <div class="form-group">
                                                    <input type="text" class="form-control" name="pekerjaan" required placeholder="Pekerjaan">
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
                            <th>Id Anggota</th>
                            <th>Nama</th>
                            <th>Tanggal Lahir</th>
                            <th>No HP</th>
                            <th>NIK</th>
                            <th>Pekerjaan</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($anggota as $item)
                        <tr>
                            <td>{{$item->id_anggota}}</td>
                            <td>{{$item->nama}}</td>
                            <td>{{$item->tanggal_lahir}}</td>
                            <td>{{$item->no_hp}}</td>
                            <td>{{$item->nik}}</td>
                            <td>{{$item->pekerjaan}}</td>
                            <td>
                                @if($item->status == true)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-danger">Non-active</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex">
                                    <button type="button" class="btn icon btn-warning mx-2" data-bs-toggle="modal" data-bs-target="#edit{{$item->id}}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <div class="modal fade text-left" id="edit{{$item->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning">
                                                    <h5 class="modal-title white">Edit Anggota</h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form class="form form-vertical" method="post" action="{{route('anggota.update', $item->id)}}" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="form-body">
                                                            <div class="row">

                                                                <div class="col-12 mb-2">
                                                                    <label for="">Nama</label>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" name="nama" value="{{$item->nama}}" required placeholder="Nama">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label for="">Tanggal Lahir</label>
                                                                    <div class="form-group">
                                                                        <input type="date" class="form-control" name="tanggal_lahir" value="{{$item->tanggal_lahir}}" required placeholder="Tanggal Lahir">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label for="">Alamat</label>
                                                                    <div class="form-group">
                                                                        <textarea name="alamat" class="form-control" id="alamat" required placeholder="Alamat" rows="4">{{$item->alamat}}</textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label for="">Nomor HP</label>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" name="no_hp" required placeholder="Nomor HP" value="{{$item->no_hp}}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label for="">NIK</label>
                                                                    <div class="form-group">
                                                                        <input type="test" class="form-control" name="nik" required placeholder="NIK" value="{{$item->nik}}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label for="">Pekerjaan</label>
                                                                    <div class="form-group">
                                                                        <input type="text" class="form-control" name="pekerjaan" required placeholder="Pekerjaan" value="{{$item->pekerjaan}}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12 mb-2">
                                                                    <select class="form-select" name="status">
                                                                        <option value="1" {{$item->status == true ? 'selected': ''}}>Active</option>
                                                                        <option value="0" {{$item->status == false  ? 'selected': ''}}>Non-active</option>
                                                                    </select>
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
                                    <a type="button" class="btn icon btn-danger" onclick="notificationforDelete(event, this)" href="{{route('anggota.destroy', $item->id)}}"><i class="bi bi-trash"></i></a>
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
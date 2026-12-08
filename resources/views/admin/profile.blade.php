@extends('layouts.app')

@push('css')

<link rel="stylesheet" href="{{ asset('assets/admin/extensions/simple-datatables/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/css/pages/simple-datatables.css') }}">
@endpush

@section('main')
<div class="page-heading">
</div>
<div class="page-content">
    <section class="row">
        <div class="card">
            <nav class="navbar navbar-light">
                <div class="container text-center d-block">
                    <h3 class="ms-4 font-bold">
                        Profile
                    </h3>
                </div>
                <div class="container text-center d-block">
                    <div class="avatar avatar-md" style="font-size: 80px; position: relative; right: 19px; bottom:20px;">
                        <i class="bi bi-person-circle"></i>
                    </div>
                </div>
            </nav>

            <div class="card-header">
                <div class="card-body">
                    <table class="table table-striped" id="table1">
                        <tr>
                            <td>Nama</td>
                            <td>:</td>
                            <td>{{$data->name}}</td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td>:</td>
                            <td>{{$data->email}}</td>
                        </tr>
                    </table>
                    <div class="text-center">
                        <button type="button " class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addbrand">
                            Edit Profile
                        </button>
                    </div>
                    <div class="modal fade text-left" id="addbrand" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-primary">
                                    <h5 class="modal-title white">Edit Profile</h5>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                        <i data-feather="x"></i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form class="form form-vertical" method="post" action="{{route('edit_profile_process')}}">
                                        @csrf
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" required name="name" value="{{$data->name}}" placeholder="Name">
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <div class="form-group">
                                                        <input type="email" class="form-control" required name="email" value="{{$data->email}}" placeholder="Email">
                                                    </div>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <div class="form-group">
                                                        <input type="password" class="form-control" name="password" placeholder="Password">
                                                    </div>
                                                </div>
                                                <div class="col-12 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary me-1 mb-1">Edit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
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

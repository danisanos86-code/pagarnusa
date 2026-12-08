<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Pagar Nusa Kec. Rogojampi</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon-pn.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('assets/images/favicon-pn.png') }}" sizes="64x64" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/main/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/main/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/shared/iconly.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js" integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.6.1/chart.min.js"></script>
    <style>
        :root {
            --bs-primary: #0f6b32;
            --bs-primary-rgb: 15, 107, 50;
            --bs-link-color: #0f6b32;
            --bs-link-hover-color: #094921;
        }
        .btn-primary {
            background-color: #0f6b32 !important;
            border-color: #0f6b32 !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: #094921 !important;
            border-color: #094921 !important;
        }
        .bg-primary {
            background-color: #0f6b32 !important;
        }
        .text-primary {
            color: #0f6b32 !important;
        }
        .sidebar-wrapper .menu .sidebar-item.active > .sidebar-link {
            background-color: #0f6b32 !important;
        }
        .sidebar-wrapper .menu .sidebar-link:hover {
            color: #0f6b32;
        }
        .nav-tabs .nav-link {
            color: #4b5563;
            font-weight: 600;
        }
        .nav-tabs .nav-link.active {
            color: #0f6b32 !important;
            border-bottom: 3px solid #0f6b32 !important;
        }
        .stats-icon.green {
            background-color: #0f6b32;
        }
        .page-item.active .page-link {
            background-color: #0f6b32;
            border-color: #0f6b32;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0f6b32;
            box-shadow: 0 0 0 0.2rem rgba(15, 107, 50, 0.18);
        }
        canvas {
            margin: 12px auto;
            display: block;
            border-radius: 10px;
        }
        .note-editor.note-frame,
        .note-editor .note-editing-area,
        .note-editor .note-editable {
            background-color: #212529 !important;
            color: #f8f9fa !important;
            border: 1px solid #495057;
        }
        .note-editing-area * {
            color: #ffffff;
        }
        .note-toolbar {
            background-color: #343a40 !important;
            border-bottom: 1px solid #495057;
        }
        .note-popover .popover-content,
        .note-modal .modal-content {
            background-color: #343a40 !important;
            color: #f8f9fa !important;
        }
        .note-editable img {
            background-color: #212529 !important;
            border: 1px solid #495057 !important;
        }
        .modal-content .form-control {
            background-color: #212529 !important;
            color: #f8f9fa !important;
            border: 1px solid #495057;
        }
    </style>
    @stack('css')
</head>

<body>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '{{ session("success") }}',
            showConfirmButton: false,
            timer: 1800
        })
    </script>
    @endif

    <script src="{{ asset('assets/admin/js/initTheme.js') }}"></script>
    <div id="app">
        @include('layouts.sidebar')
        <div id="main">
            <header class="mb-3 d-flex justify-content-between align-items-center">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3" style="color: #0f6b32;"></i>
                </a>
                <div class="ms-auto d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                    </a>
                </div>
            </header>
            @yield('main')
        </div>
    </div>
    <form action="" id="delete-form" method="POST">
        @method('delete')
        @csrf
    </form>
    <script src="{{ asset('assets/admin/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/admin/js/app.js') }}"></script>

    <script>
        function notificationforDelete(event, el) {
            event.preventDefault();
            swal.fire({
                title: "Apakah Anda Yakin Akan Menghapus Data Ini?",
                icon: "warning",
                closeOnClickOutside: false,
                showCancelButton: true,
                confirmButtonText: 'Ya',
                confirmButtonColor: '#0f6b32',
                cancelButtonText: 'Tidak',
                cancelButtonColor: '#d33',
            }).then((result) => {
                if (result.value) {
                    $("#delete-form").attr('action', $(el).attr('href'));
                    $("#delete-form").submit();
                }
            });
        }

        $(function() {
            $(document).ready(function() {
                $('.summernote').summernote({
                    height: 240,
                    placeholder: 'Mulai menulis...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ],
                    callbacks: {
                        onImageUpload: function(files) {
                            $('.note-editable img').css({
                                'background-color': '#212529',
                                'border': '1px solid #495057'
                            });
                        }
                    }
                });
            });
        });
    </script>
    @stack('js')
</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('assets/admin/css/main/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/main/app-dark.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/shared/iconly.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js" integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
    <link href="themes/darkly/summernote-lite-darkly.min.css" rel="stylesheet">
    <link href="themes/darkly/summernote-lite-darkly-libre.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.6.1/chart.min.js"></script>
    <style>
        canvas {
            margin: 20px auto;
            display: block;
            background-color: #1e1e1e;
            /* Latar belakang canvas gelap */
            border-radius: 10px;
            /* Membuat sudut canvas melengkung */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .note-editor.note-frame .note-editing-area .note-editable {
            background-color: #666666;
        }

        .note-editing-area * {
            color: #ffffff;
        }

        /* Background editor menjadi dark */
        .note-editor.note-frame,
        .note-editor .note-editing-area,
        .note-editor .note-editable {
            background-color: #212529 !important;
            color: #f8f9fa !important;
            border: 1px solid #495057;
        }

        /* Toolbar Summernote */
        .note-toolbar {
            background-color: #343a40 !important;
            border-bottom: 1px solid #495057;
        }

        /* Dropdown dan Popover */
        .note-popover .popover-content,
        .note-modal .modal-content {
            background-color: #343a40 !important;
            color: #f8f9fa !important;
        }

        /* Gambar dalam editor */
        img {
            background-color: #212529 !important;
            /* Tambahkan background */
            border: 1px solid #495057 !important;
            /* Tambahkan border jika diperlukan */
        }

        /* Dialog Input Field */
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
            title: '{{session("success")}}',
            showConfirmButton: false,
            timer: 1500
        })
    </script>
    @endif


    <script src="{{ asset('assets/admin/js/initTheme.js') }}"></script>
    <div id="app">
        @include('layouts.sidebar')
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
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
                confirmButtonColor: '#6777ef',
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
            // Summernote
            $(document).ready(function() {
                // Initialize Summernote
                $('.summernote').summernote({
                    height: 300, // Set editor height
                    placeholder: 'Start typing...',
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
                            // Auto apply dark mode background for uploaded images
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

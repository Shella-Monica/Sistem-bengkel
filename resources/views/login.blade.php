<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Login</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/cork/src/assets/img/logosjm1.png') }}" />
    <link href="{{ asset('asset/cork/layouts/modern-light-menu/css/light/loader.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('asset/cork/layouts/modern-light-menu/loader.js') }}"></script>
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="{{ asset('asset/cork/src/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('asset/cork/layouts/modern-light-menu/css/light/plugins.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('asset/cork/src/assets/css/light/authentication/auth-cover.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('asset/cork/layouts/modern-light-menu/css/dark/plugins.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('asset/cork/src/assets/css/dark/authentication/auth-cover.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('asset/cork/src/plugins/src/sweetalerts2/sweetalerts2.css') }}">
    <link href="{{ asset('asset/css/loading.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="form">

    <!-- BEGIN LOADER -->
    <div id="load_screen">
        <div class="loader">
            <div class="loader-content">
                <div class="spinner-grow align-self-center"></div>
            </div>
        </div>
    </div>
    <!--  END LOADER -->
    <div class="auth-container d-flex">
        <div class="container mx-auto align-self-center">
            <div class="row">
                <div class="col-6 d-lg-flex d-none h-100 my-auto top-0 start-0 text-center justify-content-center flex-column">
                    <div class="auth-cover-bg-image"></div>
                    <div class="auth-overlay"></div>
                    <div class="auth-cover">
                        <div class="position-relative">
                            <img src="{{ asset('asset/cork/src/assets/img/logosjm.png') }}" alt="auth-img" width="50" height="50" style="border-radius: 50%">
                            <h2 class="mt-5 text-white font-weight-bolder px-2">Sunrise Jaya Motor</h2>
                       </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-8 col-12 d-flex flex-column align-self-center ms-lg-auto me-lg-0 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <form id="form_login">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <h2 style="font-size: 50px">Login</h2>
                                        <p style="font-size: 20px">Masukkan username dan password untuk login</p>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label" style="font-size: 20px" >Username</label>
                                            <input type="text" id="username" name="username" class="form-control">
                                            <div id="error_username" class="invalid-feedback"></div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="mb-4">
                                            <label class="form-label" style="font-size: 20px">Password</label>
                                            <input type="password" id="password" name="password" class="form-control">
                                            <div id="error_password" class="invalid-feedback"></div>
                                        </div>  
                                    </div>
                                   
                                    <div class="col-12">
                                        <div class="mb-4">
                                            <button class="btn btn-lg btn-primary w-100" style="font-size: 20px">Login</button>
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
    @include('include.blocking_ui')
    <script src="{{ asset('asset/cork/src/plugins/src/global/vendors.min.js') }}"></script>
    <script src="{{ asset('asset/cork/src/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/cork/src/plugins/src/sweetalerts2/sweetalerts2.min.js') }}"></script>
    <script>
        function preventBack() {
            window.history.forward();
        }
        setTimeout("preventBack()", 0);
        window.onunload = function() {
            null
        };
    </script>
    <script>
        function BlockUI() {
            document.getElementById('blocking-ui').style.display = 'block';
        }

        function UnBlockUI() {
            document.getElementById('blocking-ui').style.display = 'none';
        }

        $("#form_login").submit(function(e) {
            BlockUI();
            $("#username").removeClass('is-invalid');
            $("#password").removeClass('is-invalid');
            const formdata = new FormData(this);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                contentType: false,
                processData: false,
                method: 'post',
                url: "{{ url('auth') }}",
                data: formdata,
                dataType: 'json',
                success: function(response) {
                    UnBlockUI();
                    if (response.status == "1") {
                        swal.fire({
                            icon: "success",
                            title: 'Sukses',
                            text: response.msg,
                            showConfirmButton: true,
                            timer: 900
                        });
                        setTimeout(function() {
                            window.location.href = response.url;
                        }, 900);
                    } else {
                        swal.fire({
                            icon: "error",
                            title: 'Login Gagal !',
                            text: response.msg,
                            showConfirmButton: true,
                            timer: 900
                        });
                    }
                },
                error: function(response) {
                    UnBlockUI();
                    if (response.status == 422) {
                        let errorResponse = JSON.parse(response.responseText);

                        if (errorResponse.errors && errorResponse.errors.username) {
                            let errors = errorResponse.errors;
                            $("#username").addClass('is-invalid');
                            $("#error_username").html(errors.username[0]);
                        }

                        if (errorResponse.errors && errorResponse.errors.password) {
                            let errors = errorResponse.errors;
                            $("#password").addClass('is-invalid');
                            $("#error_password").html(errors.password[0]);
                        }
                    } else if (response.status == 500) {
                        swal.fire({
                            icon: "error",
                            title: 'Ops...',
                            text: 'Terjadi kesalahan! coba lagi',
                            showConfirmButton: true,
                        });
                    } else if (response.status == 419) {
                        swal.fire({
                            icon: "error",
                            title: 'Ops...',
                            text: 'Halaman kadaluarsa, silahkan reload halaman',
                            showConfirmButton: true,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        swal.fire({
                            icon: "error",
                            title: 'Gagal !',
                            text: 'Sepertinya ada yang tidak beres...',
                            showConfirmButton: true,
                            timer: 1000
                        });
                    }
                }
            });
            e.preventDefault();
        });
    </script>
    @if (session('error'))
        <script>
            swal.fire({
                icon: "error",
                title: 'Gagal !',
                text: "{{ session('error') }}",
                showConfirmButton: true,
                timer: 900
            });
        </script>
    @endif
</body>

</html>

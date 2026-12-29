<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="{{ URL::asset('images/favicon.ico') }}">

    <title> Log in </title>

    <!-- Minimal Critical CSS (replaces 70+ @import admin template stylesheets) -->
    <link rel="stylesheet" href="{{ url('assets/vendor_components/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.css') }}">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #172B4C;
            color: #172b4c;
        }
        .h-p100 { height: 100% !important; }
        .rounded30 { border-radius: 30px; }
        .p-20 { padding: 20px !important; }
        .p-40 { padding: 40px !important; }
        .pb-0 { padding-bottom: 0 !important; }
        .mt-20 { margin-top: 20px !important; }
        .content-top-agile { text-align: center; position: relative; }
        .content-top-agile img.h-100 { height: 100px !important; width: auto; max-width: 100%; object-fit: contain; }
        .input-group-text {
            border-color: #d1d5db;
            color: #4b5563;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
        }
        .form-control {
            height: 100%;
            border-color: #d1d5db;
        }
        .form-control:focus {
            border-color: #172B4C;
            box-shadow: 0 0 0 0.15rem rgba(23, 43, 76, 0.15);
        }
        #login_enter {
            height: 44px;
            border-radius: 6px;
            font-weight: 600;
            transition: opacity 0.2s ease;
        }
        #login_enter:hover { opacity: 0.92; }
        .sso-divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 16px 0;
            color: #6c757d;
            font-size: 0.85rem;
        }
        .sso-divider::before,
        .sso-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        .sso-divider span {
            padding: 0 10px;
        }
        .btn-google-sso {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 44px;
            border-radius: 6px;
            background: #ffffff;
            color: #1f2937 !important;
            font-weight: 600;
            font-size: 0.94rem;
            text-decoration: none !important;
            border: 1px solid #d1d5db;
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-google-sso:hover {
            background: #f8fafc;
            box-shadow: 0 4px 12px rgba(23, 43, 76, 0.12);
            color: #111827 !important;
        }
        .sso-hint {
            text-align: center;
            font-size: 11.5px;
            color: #6c757d;
            margin-top: 8px;
        }
    </style>
</head>

<body class="hold-transition theme-primary bg-img" style="background-color: #172B4C;">
    {{-- <body class="hold-transition theme-primary bg-img"
    style="background-image: url(../imageup45/up45covercoklat.jpg);background-repeat: no-repeat;background-size: 100% 100%;"> --}}

    <div class="container h-p100">
        <div class="row align-items-center justify-content-md-center h-p100">

            <div class="col-12">
                <div class="row justify-content-center no-gutters">
                    <div class="col-lg-5 col-md-5 col-12">
                        <div class="bg-white rounded30 shadow-lg">
                            <div class="content-top-agile p-20 pb-0">
                                <img src="{{ url('images/logo_siedom_login.png') }}" alt="User Image"
                                    class="h-100 align-self-end"><br><br>
                                {{-- <b class="mb-0">UNIVERSITAS MUHAMMADIYAH KARANGANYAR</b>
                                <h2 style="color: #172B4C;">Kuisioner Evaluasi</h2> --}}
                            </div>
                            <div class="p-40">
                                {{-- <form method="post"> --}}
                                <div class="notiferror">
                                    @if(session('sso_error') || session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <strong>Gagal Login!</strong><br>
                                            {{ session('sso_error') ?: session('error') }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <div class="input-group mb-3" style="height: 50px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-transparent">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" name="username" id="username"
                                            autocomplete="username" placeholder="Username">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group mb-3" style="height: 50px;">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-transparent">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                            </span>
                                        </div>
                                        <input type="password" class="form-control" name="password" id="password"
                                            autocomplete="current-password" placeholder="Password">
                                    </div>
                                </div>
                                <div class="row">
                                    {{-- <div class="col-6">
										  <div class="checkbox">
											<input type="checkbox" id="basic_checkbox_1" >
											<label for="basic_checkbox_1">Remember Me</label>
										  </div>
										</div>
										<!-- /.col -->
										<div class="col-6">
										 <div class="fog-pwd text-right">
											<a href="javascript:void(0)" class="hover-warning"><i class="ion ion-locked"></i> Forgot pwd?</a><br>
										  </div>
										</div> --}}
                                    <!-- /.col -->
                                    <div class="col-12 text-center">
                                        <button type="button" id="login_enter" onclick="aksilogin();" class="btn"
                                            style="width: 100%;background-color:#172B4C;color:#fff;">Login</button>
                                    </div>
                                    @if(config('services.google.client_id'))
                                        <div class="col-12">
                                            <div class="sso-divider"><span>atau</span></div>
                                            <a href="{{ route('auth.google.redirect') }}" class="btn-google-sso" id="btn-google-sso">
                                                <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                                                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                                                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                                                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                                                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                                                </svg>
                                                <span>Masuk dengan Google UMUKA</span>
                                            </a>
                                            <div class="sso-hint">
                                                Gunakan akun <code>@umuka.ac.id</code> atau <code>@student.umuka.ac.id</code>
                                            </div>
                                        </div>
                                    @endif
                                    <!-- /.col -->
                                    {{-- <a href="http://up45.ac.id">UP45</a>
                                    © 2023 --}}
                                </div>

                                {{-- </form> --}}
                                {{-- <div class="text-center">
									<p class="mt-15 mb-0">Don't have an account? <a href="auth_register.html" class="text-warning ml-5">Sign Up</a></p>
								</div> --}}
                            </div>
                        </div>
                        <br>
                        <div class="text-center">
                            <p><a class="mt-20 text-white" href="http://sia.umuka.ac.id">UMUKA © 2024</a></p>
                        </div>
                        {{-- <div class="text-center">
						  <p class="mt-20 text-white">- Sign With -</p>
						  <p class="gap-items-2 mb-20">
							  <a class="btn btn-social-icon btn-round btn-facebook" href="#"><i class="fa fa-facebook"></i></a>
							  <a class="btn btn-social-icon btn-round btn-twitter" href="#"><i class="fa fa-twitter"></i></a>
							  <a class="btn btn-social-icon btn-round btn-instagram" href="#"><i class="fa fa-instagram"></i></a>
							</p>	
						</div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Vendor JS (only what login needs) -->
    <script src="{{ url('semidark/js/vendors.min.js') }}"></script>
    <script src="{{ url('assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js') }}"></script>
    <script>
        // $("#password").keypress(function(event) {
        //     if (event.keyCode === 13) {
        //         $("#login_enter").click();
        //     }
        // });
        function showToastr(type, title, message) {
            let body;
            $.toast({
                heading: title,
                text: message,
                position: 'top-right',
                loaderBg: '#ff6849',
                icon: type,
                hideAfter: 3500,
                stack: 6
            });
        }


        $(document).keypress(function(event) {
            var keycode = (event.keyCode ? event.keyCode : event.which);
            if (keycode == '13') {
                $("#login_enter").click();
            }
        });

        function startSpinner() {
            $("#login_enter").prop("disabled", true);
            $("#login_enter").html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
            );
        }

        function stopSpinner() {
            $("#login_enter").prop("disabled", false);
            $("#login_enter").html('Login');
        }


        function aksilogin() {
            var username = $("input[name=username]").val();
            var password = $("input[name=password]").val();
            startSpinner();
            $.ajax({
                type: 'POST',
                url: "{{ config('setting.second_url') }}auth-login",
                data: {
                    username: username,
                    password: password
                },
                success: function(result) {
                    if (result.success == 'Pegawai') {
                         console.log(result.data);
                        $.ajax({
                            type: 'GET',
                            url: "{{ url('makesession-pegawai') }}",
                            data: {
                                username: username,
                                nama: result.data.nama,
                                jabatan: result.data.jabatan,
                                nm_module: result.data.nm_module,
                                kode_fakultas: result.data.kode_fakultas,
                                semester: result.smtta[0].semester,
                                tahun: result.smtta[0].tahun,
                                tahun_ajaran: result.smtta[0].tahun_ajaran,
                                token: result.token,
                                id_mreg: result.smtta[0].id_mreg
                            },
                            success: function(result) {
                                showToastr('success', 'Berhasil!', 'Berhasil Login');
                                document.location.href = "{{ url('/admin/dashboard') }}";
                            }
                        })
                    } else if (result.success == 'Mahasiswa') {
                        $.ajax({
                            type: 'GET',
                            url: "{{ url('makesession-mahasiswa') }}",
                            data: {
                                username: username,

                                id_mhs: result.data.id_mhs,
                                id_mreg: result.smtta[0].id_mreg,

                                nama: result.data.nama_mahasiswa,
                                gender: result.data.jenis_kelamin,
                                nim: result.data.nim,
                                kode_program_studi: result.data.kode_program_studi,
                                semester: result.smtta[0].semester,
                                tahun: result.smtta[0].tahun,
                                tahun_ajaran: result.smtta[0].tahun_ajaran,
                                token: result.token
                            },
                            success: function(result) {
                                showToastr('success', 'Berhasil!', 'Berhasil Login');
                                console.log(result);
                                document.location.href = "{{ route('dashboard') }}";
                            }
                        })

                    } else if (result.success == 'Dosen') {
                        $.ajax({
                            type: 'GET',
                            url: "{{ url('makesession-dosen') }}",
                            data: {
                                username: result.data.email_login,
                                // userlogin: result.data.email_login,
                                nama: result.data.nama_dosen,
                                kode_program_studi: result.data.kode_prodi,
                                dosen_wali: result.data.dosen_wali,
                                id_pegawai: result.data.id_pegawai,
                                semester: result.smtta[0].semester,
                                kaprodi: result.data.pimpinan_prodi,
                                tahun: result.smtta[0].tahun,
                                tahun_ajaran: result.smtta[0].tahun_ajaran,
                                token: result.token,
                                id_mreg: result.smtta[0].id_mreg,
                            },
                            success: function(result) {
                                console.log(result);
                                document.location.href = "{{ route('dosen.dashboard') }}";
                            }
                        })

                    } else {
                        // notif({
                        // 	msg: result.message + ", Silahkan coba lagi!!",
                        // 	type: "error",
                        // 	position: "center",
                        // 	fade: true
                        // });
                        // console.log(result.error);
                        $(".notiferror").html(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Gagal Login!! </strong><br> ' +
                            result.error +
                            '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                        );
                        // showToastr('error', 'Error!', result.error);
                    }
                    // console.log(result);
                    stopSpinner();
                },
                error: function() {
                    $(".notiferror").html(
                        '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Gagal Login!</strong><br>Tidak dapat terhubung ke server autentikasi. Silakan coba lagi.<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>'
                    );
                    stopSpinner();
                }
            })
        }

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });
    </script>

</body>

</html>

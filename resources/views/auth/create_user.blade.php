<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>M-TUGAS | Login</title>
    <link rel="icon" type="image/png" href="{{ asset('sbadmin2/img/task.png') }}">

    <!-- Custom fonts for this template-->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container d-flex align-items-center justify-content-center vh-100">

        <!-- Outer Row -->
        <div class="row justify-content-center w-100">

            <div class="col-xl-6 col-lg-7 col-md-9">

                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">
                                            <i class="fas fa-tasks mr-2"></i>
                                            M-TUGAS | Create Account
                                        </h1>
                                    </div>

                                    <form class="user" method="POST" action="{{ route('createStore') }}">
                                        @csrf

                                        <div class="form-group">
                                            <label class="form-label">
                                                <span class="text-danger">*</span>
                                                Nama Lengkap :
                                            </label>
                                            <input type="text" class="form-control form-control-user @error('nama')
                                            is-invalid
                                            @enderror"
                                                placeholder="Input Nama Lengkap" name="nama" value="{{ old('nama') }}">
                                            @error('nama')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">
                                                <span class="text-danger">*</span>
                                                Email :
                                            </label>
                                            <input type="text" class="form-control form-control-user @error('jabatan')
                                            is-invalid
                                            @enderror"
                                                placeholder="Input Email Address" name="email" value="{{ old('email') }}">
                                            @error('email')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">
                                                <span class="text-danger">*</span>
                                                Jabatan :
                                            </label>
                                            <select name="jabatan" class="form-control custom-select @error('jabatan') is-invalid @enderror">
                                                <option selected disabled>-- Pilih Jabatan --</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Karyawan">Karyawan</option>
                                            </select>

                                            @error('jabatan')
                                                <small class="text-danger">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span> Password :</label>
                                            <input type="password"
                                                    name="password"
                                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                                    placeholder="Input Password">
                                            @error('password')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label"><span class="text-danger">*</span> Password Konfirmasi :</label>
                                            <input type="password"
                                                    name="password_confirmation"   {{-- <— WAJIB pakai nama ini persis --}}
                                                    class="form-control form-control-user"
                                                    placeholder="Konfirmasi Password">
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Create
                                        </button>
                                    </form>

                                    <hr>
                                    <div class="text-center">
                                        <small>
                                            Sudah Punya Account ?
                                            <a href="{{ route('login') }}">Login Disini !</a>
                                        </small>
                                    </div>
                                    <div class="text-center">
                                        <small>
                                            Kembali Ke Beranda ?
                                            <a href="{{ route('welcome') }}">Klik Disini !</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>

    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    @session('success')
        <script>
            Swal.fire({
                title: "Success !",
                text: "{{ session('success') }}",
                icon: "success"
            });
        </script>    
    @endsession

    @session('error')
        <script>
            Swal.fire({
                title: "Failed !",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>    
    @endsession


</body>

</html>
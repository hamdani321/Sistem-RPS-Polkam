<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem RPS Polkam</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('/assets-web/img/polkam.png') }}" />
    <link rel="stylesheet" href="/assets/css/styles.min.css" />
</head>

<body>

    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <div
            class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-6 col-lg-4 col-xxl-3">
                       <div class="card mb-0" style="
                       min-height: 200px;
                       background: rgba(255, 255, 255, 0.7);
                       backdrop-filter: blur(10px);-webkit-backdrop-filter: blur(10px);
                       border-radius: 18px;border: 1px solid rgba(255, 255, 255, 0.2); /* garis tipis kaca */">
                       <style>

                    body {
            height: 100%;
            margin: 0;
        }

        body {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
        }

        input.form-control {
    background-color: rgba(206, 145, 54, 0.15); /* ganti sesuai selera */
    color: #000; /* warna teks input */
    border: 1px solid rgba(210, 137, 27, 0.23);
}
        /* Background blur */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                /* linear-gradient(rgba(0, 0, 0, 0.45),
                    rgba(0, 0, 0, 0.45)), */
                url("/assets/images/polkam-ai.jpeg");
            background-size: contain;
            background-position: center;
            filter: blur(3px);
            transform: scale(1.1);
            z-index: -1;
        }

        /* Card Glass Effect */
        .card {
            border: none;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(8px);
        }

        .card h4 {
            font-weight: 600;
        }

        .role-option {
            border: 2px solid #e0e0e0;
            border-radius: 14px;
            padding: 22px 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fff;
        }

        .role-option:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .role-option.active {
            border-color: #2575fc;
            background: linear-gradient(135deg, #e9f1ff, #f5f9ff);
            box-shadow: 0 8px 20px rgba(37, 117, 252, 0.3);
        }

        .icon {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .btn-primary {
            border-radius: 10px;
            padding: 12px;
            font-weight: 500;
        }

        /* Mobile optimization */
        @media (max-width: 576px) {
            body::before {
                filter: blur(8px);
            }
        }
    </style>
                           
                           <div class="card-body">
                                <a href="/login" class="text-nowrap logo-img text-center d-block py-0 w-100">
                                    <img src="{{ asset('/assets-web/img/logo.png') }}" class="w-50 h-50 mb-3"
                                        alt="">
                                    <h6>Selamat Datang Di Repository Perangkat Mengajar</h6>

                                </a>
                                {{-- <p class="text-center">Selamat Datang Di Sistem RPS</p> --}}
                                @if (session('failed'))
                                    <div class="alert alert-danger">
                                        {{ session('failed') }}
                                    </div>
                                @endif
                                <form action="{{ url('/auth') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Email</label>
                                        <input type="text" name="email" class="form-control"
                                            id="exampleInputEmail1" aria-describedby="emailHelp">
                                    </div>
                                    <div class="mb-4">
                                        <label for="exampleInputPassword1" class="form-label">Password</label>
                                        <input type="password" id="password" name="password" class="form-control"
                                            id="exampleInputPassword1">
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input primary"
                                                onchange="SetPasswordVisibility(event)" type="checkbox" value=""
                                                id="flexCheckChecked">
                                            <label class="form-check-label text-dark" for="flexCheckChecked">
                                                Lihat Password
                                            </label>
                                        </div>
                                        {{-- <a class="text-primary fw-bold" href="./index.html">Forgot Password ?</a> --}}
                                    </div>
                                    <button style="background-color: rgb(223, 108, 0);"
                                        class="btn w-100 py-8 fs-4 mb-4 rounded-2 t text-white">Login</button>
                                    {{-- <div class="d-flex align-items-center justify-content-center">
                                        <p class="fs-4 mb-0 fw-bold">New to Modernize?</p>
                                        <a class="text-primary fw-bold ms-2"
                                            href="./authentication-register.html">Create an account</a>
                                    </div> --}}
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        function SetPasswordVisibility(event) {

            if ($("#password").attr('type') == "text") {

                $('#password').attr('type', "password");

            } else {
                $('#password').attr('type', "text");
            }
        }
    </script>

</body>

</html>
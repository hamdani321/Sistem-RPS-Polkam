<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html,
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
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card p-4 shadow-lg">

                    <h4 class="text-center mb-2">Pilih Role Masuk Sistem</h4>
                    <p class="text-center text-muted mb-4">
                        Silahkan pilih satu role untuk melanjutkan
                    </p>

                    <form action="/auth/role" method="POST">
                        @csrf

                        <div class="row justify-content-center">

                            @foreach ($role as $item)
                                <div class="col-md-4 col-6 mb-3">
                                    <div class="role-option text-center" onclick="selectRole(this)">
                                        <input type="checkbox" name="role" value="{{ $item->role_id }}"
                                            class="form-check-input d-none">

                                        <div class="icon">👨‍💼</div>
                                        <h6 class="mb-0">{{ $item->role->nama }}</h6>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary" id="btnSubmit" disabled>
                                Lanjutkan Login
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(element) {
            document.querySelectorAll('.role-option').forEach(el => {
                el.classList.remove('active');
                el.querySelector('input').checked = false;
            });

            element.classList.add('active');
            element.querySelector('input').checked = true;
            document.getElementById('btnSubmit').disabled = false;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>







{{-- <!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .role-option {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: 0.3s;
        }

        .role-option:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            transform: translateY(-5px);
        }

        .role-option.active {
            border-color: #2575fc;
            background: #f0f7ff;
        }

        .icon {
            font-size: 40px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card p-4 shadow-lg">

                    <h4 class="text-center mb-3">Pilih Role Masuk Sistem</h4>
                    <p class="text-center text-muted">
                        Silakan pilih satu role untuk melanjutkan
                    </p>

                    <form action="/auth/role" method="POST">
                        <!-- Jika Laravel -->
                        @csrf

                        <div class="row d-flex justify-content-center">

                            @foreach ($role as $item)
                                <div class="col-md-4 mb-3">
                                    <div class="role-option text-center" onclick="selectRole(this)">
                                        <input type="checkbox" name="role" value="{{ $item->role_id }}"
                                            class="form-check-input d-none">
                                        <div class="icon">👨‍💼</div>
                                        <h6>{{ $item->role->nama }}</h6>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-primary" id="btnSubmit" disabled>
                                Lanjutkan Login
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(element) {
            // reset semua
            document.querySelectorAll('.role-option').forEach(el => {
                el.classList.remove('active');
                el.querySelector('input').checked = false;
            });

            // set yang dipilih
            element.classList.add('active');
            element.querySelector('input').checked = true;

            // aktifkan tombol
            document.getElementById('btnSubmit').disabled = false;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html> --}}

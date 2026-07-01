@extends('web.index2')


@section('content')
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet"> --}}

    <style>
        .floating-section {
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
            padding: 80px 0;
        }

        .floating-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.1);
            transition: all 0.35s ease;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .floating-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
        }

        .icon-bubble {
            width: 60px;
            height: 60px;
            background: #0d6efd;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 12px;
            font-size: 28px;
        }

        .section-title {
            font-weight: 900;
            color: #0d47a1;
            font-size: 2.5rem;
        }

        .prodi {
            font-weight: 900;
            color: #0d47a1;
            font-size: 1.7rem;
        }

        #deskripsi {
            text-align: justify;
        }
    </style>

    <section class="floating-section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="text-center mb-5">
                <h2 class="fw-bold">SEJARAH</h2>
                <h4 class="fw-bold">POLITEKNIK KAMPAR</h4>
                {{-- <p class="text-muted">Dengan desain modern & clean yang melayang</p> --}}
            </div>

            <div class="row g-4 d-flex justify-content-center">

                <img class="w-50 h-50" src="{{ asset('/assets-web/img/sejarah.jpeg') }}" alt="">

            </div>

            <div class="row mt-3">
                <p id="deskripsi">Politeknik Kampar merupakan salah satu Perguruan Tinggi bidang sawit yang
                    menyelenggarakan pendidikan
                    vokasi di Indonesia. Politeknik Kampar menyediakan Program Studi yang mengarah ke Industri Kelapa Sawit
                    mulai dari hilir hingga ke hulu dan berkomitmen menyediakan SDM kelapa sawit yang professional dan
                    kompeten. Tahun 2022 Politeknik Kampar telah masuk kedalam 34 Perguruan Tinggi Vokasi Se-Indonesia dalam
                    Kategori Klaster Utama. Politeknik Kampar juga merupakan salah satu Perguruan Tinggi penerima Beasiswa
                    SDM Sawit dari Badan Pengelola Dana Perkebunan Kelapa Sawit (BPDPKS).</p>
            </div>

        </div>
    </section>
@endsection

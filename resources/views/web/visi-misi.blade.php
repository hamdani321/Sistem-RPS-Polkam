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
    </style>

    <section class="floating-section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="text-center mb-5">
                <h2 class="section-title">VISI & MISI</h2>
                <h4 class="prodi">POLITEKNIK KAMPAR</h4>
                {{-- <p class="text-muted">Dengan desain modern & clean yang melayang</p> --}}
            </div>

            <div class="row g-4">

                <!-- VISI -->
                <div class="col-md-6">
                    <div class="floating-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-bubble me-3">
                                <i class="bi bi-stars"></i>
                            </div>
                            <h4 class="fw-bold mb-0">VISI</h4>
                        </div>
                        <p class="text-secondary">
                            "Terwujudnya Politeknik yang Unggul, Inovatif dan Terkemuka Berbasis Teknologi Terapan pada
                            Tahun 2032"
                        </p>
                    </div>
                </div>

                <!-- MISI -->
                <div class="col-md-6">
                    <div class="floating-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-bubble me-3">
                                <i class="bi bi-diagram-3"></i>
                            </div>
                            <h4 class="fw-bold mb-0">MISI</h4>
                        </div>
                        <ul class="text-secondary mb-0">
                            <li>Menyelenggarakan Pendidikan vokasional untuk mencetak tenaga kerja yang berkualitas</li>
                            <li>Mengembangkan teknologi terapan melalui penelitian untuk mendukung perkembangan industri,
                                khususnya industri sawit</li>
                            <li>Berperan aktif memecahkan permasalahan masyarakat melalui pengabdian kepada masyarakat</li>
                            <li>Menjalin kolaborasi dengan dunia usaha dan industri untuk menghadapi persaingan global</li>
                            {{-- <li>Menghadirkan solusi digital inovatif.</li>
                            <li>Meningkatkan efisiensi dan kualitas layanan.</li>
                            <li>Mengembangkan SDM kreatif dan profesional.</li>
                            <li>Menciptakan pengalaman pelanggan yang luar biasa.</li>
                            <li>Mendorong pertumbuhan organisasi yang berkelanjutan.</li> --}}
                        </ul>
                    </div>
                </div>

            </div>

        </div>
    </section>









    {{-- <section class="section-bg">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="text-white fw-bold">Visi & Misi Perusahaan</h2>
                <p class="text-secondary">Arah strategis & komitmen perusahaan dalam jangka panjang</p>
            </div>

            <div class="row g-4">

                <!-- VISI -->
                <div class="col-md-6">
                    <div class="corporate-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-eye text-primary fs-1 me-3"></i>
                            <h4 class="corporate-title mb-0">Visi</h4>
                        </div>
                        <p>
                            Menjadi perusahaan terdepan yang menghadirkan solusi inovatif dan bernilai tinggi,
                            serta memberikan dampak positif yang berkelanjutan bagi masyarakat dan pemangku kepentingan.
                        </p>
                    </div>
                </div>

                <!-- MISI -->
                <div class="col-md-6">
                    <div class="corporate-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-flag text-primary fs-1 me-3"></i>
                            <h4 class="corporate-title mb-0">Misi</h4>
                        </div>
                        <ul class="mb-0">
                            <li>Menyediakan produk dan layanan berkualitas tinggi kepada pelanggan.</li>
                            <li>Mendorong inovasi dalam setiap lini bisnis.</li>
                            <li>Membangun budaya kerja profesional, efektif, dan berintegritas.</li>
                            <li>Mengembangkan SDM yang kompeten dan berdaya saing global.</li>
                            <li>Menciptakan nilai tambah bagi pemegang saham dan masyarakat.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section> --}}

    {{-- <section id="visi-misi">


        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary">Visi & Misi</h2>
                <p class="text-muted">Tujuan dan arah pengembangan organisasi</p>
            </div>

            <div class="row g-4">

                <!-- VISI -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-bullseye text-primary fs-1 me-3"></i>
                                <h4 class="mb-0 fw-bold">Visi</h4>
                            </div>
                            <p class="text-secondary">
                                Menjadi organisasi yang unggul, inovatif, dan berkelanjutan dalam memberikan layanan terbaik
                                kepada masyarakat.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- MISI -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-list-check text-success fs-1 me-3"></i>
                                <h4 class="mb-0 fw-bold">Misi</h4>
                            </div>
                            <ul class="text-secondary">
                                <li>Menyediakan layanan berkualitas dan dapat diandalkan.</li>
                                <li>Mendorong inovasi dalam setiap proses.</li>
                                <li>Membangun sistem kerja yang efektif dan efisien.</li>
                                <li>Meningkatkan kompetensi sumber daya manusia.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>



    </section> --}}
@endsection

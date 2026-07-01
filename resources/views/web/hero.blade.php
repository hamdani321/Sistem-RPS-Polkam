@extends('web.index2')

@section('content')
    <style>
        #hero {
            background: linear-gradient(to bottom, #f57e00, #fa7916);

        }
    </style>


    <!-- Hero Section -->
    <section id="hero" class="hero section bg-primary">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row align-items-center gy-5">
                <div class="col-lg-7 justify-content-center">
                    <h1 class="fw-bold text-white text-center">KURIKULUM & RPS <br> POLITEKNIK KAMPAR</h1>
                    {{-- <div class="hero-card shadow-sm" data-aos="fade-right" data-aos-delay="150">
                        <div class="eyebrow d-inline-flex align-items-center mb-3">
                            <i class="bi bi-stars me-2"></i>
                            <span>Lorem ipsum vivamus dictum</span>
                        </div>
                        <div class="content">
                            <h1>Kurikulum & RPS Politeknik Kampar</h1>
                            <img class="w-100 h-100" src="{{ asset('/assets-web/img/logo.png') }}" alt="">
                            <h2 class="display-5 fw-bold mb-3">POLITEKNIK KAMPAR</h2>
                            <p class="lead mb-4">Unggul, Inovatif, Terkemuka</p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="#about" class="btn btn-primary-ghost">
                                    <span>Explore Now</span>
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </a>
                                <a href="https://youtu.be/WND4vDWNujk?si=zxDizKP7_mJY_Zmf"
                                    class="glightbox btn-video d-inline-flex align-items-center">
                                    <span class="play-icon d-inline-flex align-items-center justify-content-center me-2">
                                        <i class="bi bi-play-fill"></i>
                                    </span>
                                    <span>Lihat Profile</span>
                                </a>
                            </div>
                            <div class="mini-stats d-flex flex-wrap gap-4 mt-4" data-aos="zoom-in" data-aos-delay="250">
                                <div class="stat d-flex align-items-center">
                                    <i class="bi bi-lightning-charge me-2"></i>
                                    <span>Fusce aptent interdum</span>
                                </div>
                                <div class="stat d-flex align-items-center">
                                    <i class="bi bi-shield-check me-2"></i>
                                    <span>Quam nunc tempor</span>
                                </div>
                                <div class="stat d-flex align-items-center">
                                    <i class="bi bi-people me-2"></i>
                                    <span>Ultricies porta lectus</span>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>

                <div class="col-lg-5">
                    <video class="w-100 h-100" autoplay muted loop>
                        <source src="{{ asset('/assets-web/video/profile-kampus.mp4') }}" type="video/mp4">
                        Browser kamu tidak mendukung video.
                    </video>
                    {{-- <iframe width="560" height="315"
                        src="https://www.youtube.com/embed/k-kVJu3iXnU?si=8SKFi1OqrK7wyJ_l" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe> --}}
                    {{-- <div class="media-stack" data-aos="zoom-in" data-aos-delay="200">
                        <figure class="media primary shadow-sm">
                            <img src="/assets-web/img/illustration/illustration-8.webp" class="img-fluid" alt="Hero visual">
                        </figure>
                        <figure class="media secondary shadow-sm">
                            <img src="/assets-web/img/illustration/illustration-15.webp" class="img-fluid"
                                alt="Supporting visual">
                        </figure>
                        <div class="floating-badge d-flex align-items-center shadow-sm" data-aos="fade-down"
                            data-aos-delay="300">
                            <i class="bi bi-award me-2"></i>
                            <span>Curabitur congue pretium</span>
                        </div>
                    </div> --}}
                </div>
            </div>

        </div>

    </section><!-- /Hero Section -->
@endsection

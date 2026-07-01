<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Website RPS Politeknik Kampar</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('/assets-web/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('/assets-web/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('/assets-web/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets-web/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets-web/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets-web/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('/assets-web/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('/assets-web/css/main.css') }}" rel="stylesheet">

    <style>
        #navigasi {
            background: linear-gradient(to bottom, #fa7916, #f57e00);

        }
    </style>

    @stack('css')


</head>

<body class="index-page">

    <header id="header" class="header sticky-top">
        <div class="container-fluid container-xl position-relative bg-white">

            <div class="top-row d-flex align-items-center justify-content-between">
                <a href="index.html" class="logo d-flex align-items-center">
                    <!-- Uncomment the line below if you also wish to use an image logo -->
                    <img src="/assets-web/img/logo.png" alt="">
                    {{-- <h1 class="sitename text-white">Kurikulum & RPS Politeknik Kampar</h1> --}}
                </a>

                <div class="d-flex align-items-center">
                    <div class="social-links">
                        <a target="_blank"
                            href="https://www.tiktok.com/@politeknikkamparofficial?is_from_webapp=1&sender_device=pc"
                            class="facebook text-black"><i class="bi bi-tiktok"></i></a>
                        <a target="_blank" href="https://youtube.com/@politeknikkampar1963?si=32kKe-27udyN6SOB"
                            class="twitter text-black"><i class="bi bi-youtube"></i></a>
                        <a target="_blank"
                            href="https://www.instagram.com/politeknikkampar.id?igsh=MXM4eXZ6dm14ZjgxdA=="
                            class="instagram text-black"><i class="bi bi-instagram"></i></a>
                    </div>

                    {{-- <form class="search-form ms-4">
                        <input type="text" placeholder="Search..." class="form-control bg-white">
                        <button type="submit" class="btn"><i class="bi bi-search"></i></button>
                    </form> --}}
                </div>
            </div>

        </div>

        <div class="nav-wrap" id="navigasi">
            <div class="container d-flex justify-content-center position-relative">
                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="{{ url('/') }}/#hero" class="active text-white">Beranda</a></li>
                        {{-- <li><a href="#about">About</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#portfolio">Portfolio</a></li> --}}
                        {{-- <li><a href="#team">Profil</a></li> --}}
                        <li class="dropdown"><a href="#"><span class="text-white">Profile</span> <i
                                    class="bi bi-chevron-down toggle-dropdown text-white"></i></a>
                            <ul>
                                <li><a href="{{ url('/profile/sejarah') }}" class="text-white">Sejarah</a></li>
                                <li><a href="{{ url('/profile/visi-misi') }}" class="text-white">VISI & MISI</a></li>
                                <li class="dropdown">
                                    <a href="#" class="text-white">VISI & MISI PRODI <i
                                            class="bi bi-chevron-down toggle-dropdown text-white"></i></a>

                                    <ul>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/1') }}"
                                                class="text-white">Teknik
                                                Pengolahan Sawit</a></li>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/2') }}"
                                                class="text-white">Perawatan & Perbaikan Mesin</a></li>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/3') }}"
                                                class="text-white">Teknik
                                                Informatika</a></li>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/4') }}"
                                                class="text-white">Administrasi Bisnis Internasional</a>
                                        </li>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/5') }}"
                                                class="text-white">Teknik
                                                Pengolahan Kelapa Sawit</a></li>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/6') }}"
                                                class="text-white">Teknologi Rekayasa Logistik</a></li>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/7') }}"
                                                class="text-white">Manajemen Agribisnis</a></li>
                                        <li><a href="{{ url('/akademik/visi-misi/prodi/8') }}"
                                                class="text-white">Pengelolaan Perkebunan</a></li>
                                    </ul>
                                </li>

                                {{-- <li class="dropdown">
                                    <a href="#" class="text-white">
                                        <span>Deep Dropdown</span>
                                        <i class="bi bi-chevron-down toggle-dropdown"></i>
                                    </a>
                                    <ul>
                                        <li class="dropdown">
                                            <a href="" class="text-white">Visi Misi</a>
                                        </li>
                                        <li><a href="#" class="text-white">Deep Dropdown 2</a></li>
                                        <li><a href="#" class="text-white">Deep Dropdown 3</a></li>
                                        <li><a href="#" class="text-white">Deep Dropdown 4</a></li>
                                        <li><a href="#" class="text-white">Deep Dropdown 5</a></li>
                                    </ul>
                                </li> --}}

                                {{-- <li><a href="#" class="text-white">DOSEN PRODI</a></li> --}}

                            </ul>
                        </li>
                        <li class="dropdown"><a href="#"><span class="text-white">Akademik</span> <i
                                    class="bi bi-chevron-down toggle-dropdown text-white"></i></a>
                            <ul>
                                <li><a href="{{ url('/akademik/kalender-akademik') }}" class="text-white">Kalender
                                        Akademik</a></li>
                                <li class="dropdown">
                                    <a href="#" class="text-white">
                                        <span>Kurikulum & RPS</span>
                                        <i class="bi bi-chevron-down toggle-dropdown"></i>
                                    </a>
                                    <ul>
                                        {{-- <li class="dropdown">
                                            <a href="#" class="text-white">
                                                <span>Deep Dropdown 1</span>
                                                <i class="bi bi-chevron-down toggle-dropdown"></i>
                                            </a>
                                            <ul>
                                                <li><a href="#" class="text-white">Deep Dropdown 3</a></li>
                                            </ul>
                                        </li> --}}
                                        <li><a href="{{ url('/akademik/rps/prodi/1') }}" class="text-white">Teknik
                                                Pengolahan Sawit</a></li>
                                        <li><a href="{{ url('/akademik/rps/prodi/2') }}" class="text-white">Perawatan
                                                & Perbaikan Mesin</a></li>
                                        <li><a href="{{ url('/akademik/rps/prodi/3') }}" class="text-white">Teknik
                                                Informatika</a></li>
                                        <li><a href="{{ url('/akademik/rps/prodi/4') }}"
                                                class="text-white">Administrasi Bisnis Internasional</a>
                                        </li>
                                        <li><a href="{{ url('/akademik/rps/prodi/5') }}" class="text-white">Teknik
                                                Pengolahan Kelapa Sawit</a>
                                        </li>
                                        <li><a href="{{ url('/akademik/rps/prodi/6') }}" class="text-white">Teknologi
                                                Rekayasa Logistik</a></li>
                                        <li><a href="{{ url('/akademik/rps/prodi/7') }}" class="text-white">Manajemen
                                                Agribisnis</a></li>
                                        <li><a href="{{ url('/akademik/rps/prodi/8') }}"
                                                class="text-white">Pengelolaan Perkebunan</a></li>
                                    </ul>
                                </li>
                                {{-- <li><a href="#" class="text-white">KRS</a></li> --}}
                                {{-- <li><a href="#" class="text-white">Dropdown 3</a></li>
                                <li><a href="#" class="text-white">Dropdown 4</a></li> --}}
                            </ul>
                        </li>

                        <li><a href="{{ url('/login') }}" class="active text-white">Login</a></li>
                        {{-- <li><a href="#contact">Contact</a></li> --}}
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>
            </div>
        </div>

    </header>

    <main class="main">

        @yield('content')

    </main>

    <footer id="footer" class="footer position-relative">

        <div class="container">
            <div class="row gy-5">

                <div class="col-lg-4">
                    <div class="footer-brand">
                        <a href="index.html" class="logo d-flex align-items-center mb-3">
                            <span class="sitename">POLITEKNIK KAMPAR</span>
                        </a>
                        <p class="tagline">Jl. Tengku Muhammad KM.2, Batu Belah, Kec. Bangkinang, Kabupaten Kampar,
                            Riau 28463</p>

                        <div class="social-links mt-4">
                            <a href="https://www.facebook.com/share/17VQV72AHh/" aria-label="Facebook"><i
                                    class="bi bi-facebook"></i></a>
                            <a href="https://www.instagram.com/politeknikkampar.id?igsh=MXM4eXZ6dm14ZjgxdA=="
                                aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="https://www.tiktok.com/@politeknikkamparofficial?is_from_webapp=1&sender_device=pc"
                                aria-label="Instagram"><i class="bi bi-tiktok"></i></a>
                            <a href="https://youtube.com/@politeknikkampar1963?si=32kKe-27udyN6SOB"
                                aria-label="Instagram"><i class="bi bi-youtube"></i></a>
                            {{-- <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a> --}}
                            {{-- <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a> --}}
                            {{-- <a href="#" aria-label="Dribbble"><i class="bi bi-dribbble"></i></a> --}}
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="footer-links-grid">
                        <div class="row">
                            {{-- <div class="col-6 col-md-4">
                                <h5>Company</h5>
                                <ul class="list-unstyled">
                                    <li><a href="#">About Us</a></li>
                                    <li><a href="#">Our Team</a></li>
                                    <li><a href="#">Careers</a></li>
                                    <li><a href="#">Newsroom</a></li>
                                </ul>
                            </div> --}}
                            {{-- <div class="col-6 col-md-4">
                                <h5>Services</h5>
                                <ul class="list-unstyled">
                                    <li><a href="#">Web Development</a></li>
                                    <li><a href="#">UI/UX Design</a></li>
                                    <li><a href="#">Digital Strategy</a></li>
                                    <li><a href="#">Branding</a></li>
                                </ul>
                            </div>
                            <div class="col-6 col-md-4">
                                <h5>Support</h5>
                                <ul class="list-unstyled">
                                    <li><a href="#">Help Center</a></li>
                                    <li><a href="#">Contact Us</a></li>
                                    <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Terms of Service</a></li>
                                </ul>
                            </div> --}}
                        </div>
                    </div>
                </div>

                {{-- <div class="col-lg-2">
                    <div class="footer-cta">
                        <h5>Let's Connect</h5>
                        <a href="contact.html" class="btn btn-outline">Get in Touch</a>
                    </div>
                </div> --}}

            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="footer-bottom-content">
                            {{-- <p class="mb-0">© <span class="sitename">Myebsite</span>. All rights reserved.</p>
                            <div class="credits">
                                <!-- All the links in the footer should remain intact. -->
                                <!-- You can delete the links only if you've purchased the pro version. -->
                                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                                <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
                                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('/assets-web/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('/assets-web/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('/assets-web/js/main.js') }}"></script>

</body>

</html>

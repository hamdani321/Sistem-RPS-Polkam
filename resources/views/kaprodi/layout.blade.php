<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem RPS Polkam</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('/assets-web/img/polkam.png') }}" />
    <link rel="stylesheet" href="{{ asset('/assets/css/styles.min.css') }}" />
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="{{ url('/kaprodi/dashboard') }}" class="text-nowrap logo-img">
                        <img src="{{ asset('/assets-web/img/logo.png') }}" class="w-100 h-100" alt="" />

                        {{-- <img src="{{ asset('/assets/images/logos/dark-logo.svg') }}" width="180" alt="" /> --}}
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-8"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu"></span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ url('/kaprodi/dashboard') }}" aria-expanded="false">
                                <span>
                                    <i class="ti ti-layout-dashboard"></i>
                                </span>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="{{ url('/kaprodi/perangkat-mengajar') }}"
                                aria-expanded="false">
                                <span>
                                    <i class="ti ti-layout-dashboard"></i>
                                </span>
                                <span class="hide-menu">Perangkat Mengajar</span>
                            </a>
                        </li>


                        {{-- <li class="sidebar-item">
                            <a class="sidebar-link" href="/kaprodi/repositories" aria-expanded="false">
                                <span>
                                    <i class="ti ti-layout-dashboard"></i>
                                </span>
                                <span class="hide-menu">Repositories</span>
                            </a>
                        </li> --}}


                    </ul>

                </nav>
                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse"
                                href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                        {{-- <li class="nav-item">
                            <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                                <i class="ti ti-bell-ringing"></i>
                                <div class="notification bg-primary rounded-circle"></div>
                            </a>
                        </li> --}}
                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                         <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">


                            <li class="nav-item dropdown me-3">
                                <button class="btn btn-light position-relative" data-bs-toggle="dropdown">
                                    <i class="bi bi-bell fs-5"></i>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">
                                        <path
                                            d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2m.995-14.901a1 1 0 1 0-1.99 0A5 5 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901" />
                                    </svg>
                                    @if ($notifikasi->count() > 0)
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $notifikasi->count() }}
                                        </span>
                                    @endif

                                </button>

                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-0"
                                    style="width: 420px; max-height: 450px; overflow-y: auto;">

                                    <!-- Header -->
                                    <li
                                        class="dropdown-header d-flex justify-content-between align-items-center px-3 py-2 bg-light">
                                        <span class="fw-semibold">Notifikasi</span>
                                        <span class="badge bg-primary">{{ $notifikasi->count() }}</span>
                                    </li>

                                    @forelse ($notifikasi as $item)
                                        <li>
                                            <a href="#" class="dropdown-item py-3 px-3 border-bottom">
                                                <div class="d-flex align-items-start gap-3">
                                                    <div class="flex-shrink-0">
                                                        <span
                                                            class="badge bg-primary-subtle text-primary rounded-circle p-2">
                                                            <i class="bi bi-info-circle fs-6"></i>
                                                        </span>
                                                    </div>

                                                    <div class="flex-grow-1">
                                                        <div class="fw-semibold text-dark">
                                                            {{ $item->subjek }}
                                                        </div>
                                                        <div class="text-muted small">
                                                            {{ $item->deskripsi }}
                                                        </div>
                                                        <div class="text-muted small mt-1">
                                                            <i class="bi bi-clock"></i>
                                                            {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('j F Y H:i') }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    @empty
                                        <li class="text-center py-4 text-muted">
                                            <i class="bi bi-bell-slash fs-4"></i>
                                            <div class="small mt-2">Tidak ada notifikasi</div>
                                        </li>
                                    @endforelse

                                    <!-- Footer -->
                                    {{-- <li>
                                        <a href="#" class="dropdown-item text-center fw-semibold py-2 bg-light">
                                            Lihat Semua Notifikasi
                                        </a>
                                    </li> --}}
                                </ul>
                            </li>


                            {{-- <li class="nav-item dropdown me-3">
                                <div class="dropdown">
                                    <button class="btn btn-light position-relative" data-bs-toggle="dropdown">
                                        <i class="bi bi-bell fs-5"></i>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">
                                            <path
                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2m.995-14.901a1 1 0 1 0-1.99 0A5 5 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901" />
                                        </svg>
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $notifikasi->count() }}
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow" style="width:500px">
                                        <li class="dropdown-header">Notifikasi</li>

                                        @foreach ($notifikasi as $item)
                                            <li>
                                                <a class="dropdown-item d-flex align-items-start" href="#">
                                                    <i class="bi bi-info-circle text-primary me-2"></i>
                                                    <div>
                                                        <small class="fw-bold">{{ $item->subjek }}</small><br>
                                                        {{ $item->deskripsi }}
                                                    </div>
                                                    {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('j F Y H:i') }}
                                                </a>
                                            </li>
                                        @endforeach

                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-center" href="#">
                                                Lihat semua
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}

                            <li class="nav-item dropdown">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ asset('/assets/images/profile/user-1.jpg') }}" alt=""
                                        width="35" height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">{{ session('username') }}</p>
                                        </a>

                                        <a href="{{ url('/logout') }}"
                                            class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <!-- <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">

                            <li class="nav-item dropdown me-3">
                                <div class="dropdown">
                                    <button class="btn btn-light position-relative" data-bs-toggle="dropdown">
                                        <i class="bi bi-bell fs-5"></i>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">
                                            <path
                                                d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2m.995-14.901a1 1 0 1 0-1.99 0A5 5 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901" />
                                        </svg>
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $notifikasi->count() }}
                                        </span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow" style="width:500px">
                                        <li class="dropdown-header">Notifikasi</li>
                                        @foreach ($notifikasi as $item)
                                            <li>
                                                <a class="dropdown-item d-flex align-items-start" href="#">
                                                    <i class="bi bi-info-circle text-primary me-2"></i>
                                                    <div>
                                                        <small class="fw-bold">{{ $item->subjek }}</small><br>
                                                        {{ $item->deskripsi }}
                                                    </div>
                                                    {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('j F Y H:i') }}

                                                </a>
                                            </li>
                                        @endforeach
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <a class="dropdown-item text-center" href="#">
                                                Lihat semua
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>




                            <li class="nav-item dropdown">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ asset('/assets/images/profile/user-1.jpg') }}" alt=""
                                        width="35" height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">{{ session('username') }}</p>
                                        </a>

                                        <a href="{{ url('/logout') }}"
                                            class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                                    </div>
                                </div>
                            </li>
                        </ul> -->
                    </div>
                </nav>
            </header>
            <!--  Header End -->
            <div class="container-fluid">
                <!--  Row 1 -->

                @yield('content')

                
            </div>
        </div>
    </div>
    <script src="{{ asset('/assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('/assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('/assets/js/app.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('/assets/libs/simplebar/dist/simplebar.js') }}"></script>
    <script src="{{ asset('/assets/js/dashboard.js') }}"></script>
</body>

</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'UKEL')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo-pendidikan (2).jpg') }}">

</head>

<body class="bg-white">

    @if (Auth::check())
        <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
            <div class="container">

                {{-- Brand --}}
                <a class="navbar-brand d-flex align-items-center gap-2 text-dark fw-medium text-decoration-none" href="#"
                    style="font-size: 0.9rem; letter-spacing: 0.01em;">
                    <div class="border rounded-2 d-flex align-items-center justify-content-center bg-dark"
                        style="width: 28px; height: 28px; flex-shrink: 0;">
                        <i class="bi bi-box-seam text-white" style="font-size: 0.75rem;"></i>
                    </div>
                    UKEL
                </a>

                {{-- Toggler --}}
                <button class="navbar-toggler border-0 shadow-none p-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-list text-dark" style="font-size: 1.25rem;"></i>
                </button>

                {{-- Nav Items --}}
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">

                        @if(Auth::user()->role === 'GUEST')
                            <li class="nav-item">
                                <a class="nav-link text-secondary px-3 py-2 rounded-2" href="{{ url('/') }}"
                                    style="font-size: 0.825rem;">
                                    <i class="bi bi-house me-1"></i> Home
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-secondary px-3 py-2 rounded-2" href="{{ route('report.index') }}"
                                    style="font-size: 0.825rem;">
                                    <i class="bi bi-list-ul me-1"></i> Daftar Laporan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-secondary px-3 py-2 rounded-2" href="{{ route('report.monitor') }}"
                                    style="font-size: 0.825rem;">
                                    <i class="bi bi-display me-1"></i> Monitoring
                                </a>
                            </li>
                        @endif

                        @if(Auth::user()->role === 'STAFF')
                            <li class="nav-item">
                                <a class="nav-link text-secondary px-3 py-2 rounded-2" href="{{ route('response') }}"
                                    style="font-size: 0.825rem;">
                                    <i class="bi bi-reply me-1"></i> Response
                                </a>
                            </li>
                        @endif

                        @if(Auth::user()->role === 'HEAD_STAFF')
                            <li class="nav-item">
                                <a class="nav-link text-secondary px-3 py-2 rounded-2" href="{{ route('home.akun') }}"
                                    style="font-size: 0.825rem;">
                                    <i class="bi bi-people me-1"></i> Kelola Akun
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-secondary px-3 py-2 rounded-2" href="{{ route('chart') }}"
                                    style="font-size: 0.825rem;">
                                    <i class="bi bi-bar-chart me-1"></i> Chart
                                </a>
                            </li>
                        @endif

                        {{-- Divider --}}
                        <li class="nav-item d-none d-lg-block">
                            <div class="border-start mx-2" style="height: 20px;"></div>
                        </li>

                        {{-- User badge --}}
                        <li class="nav-item">
                            <span class="badge border text-secondary fw-normal px-3 py-2 rounded-pill"
                                style="font-size: 0.7rem; letter-spacing: 0.04em;">
                                {{ Auth::user()->name }}
                            </span>
                        </li>

                        {{-- Logout --}}
                        <li class="nav-item">
                            <a class="btn btn-light border rounded-3 px-3 py-2 text-secondary" href="{{ route('logout') }}"
                                style="font-size: 0.8rem;">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>
    @endif

    {{-- Page Content --}}
    <div>
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer class="border-top mt-5">
        <div class="container py-4">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="border rounded-2 d-flex align-items-center justify-content-center bg-dark"
                        style="width: 22px; height: 22px; flex-shrink: 0;">
                        <i class="bi bi-box-seam text-white" style="font-size: 0.6rem;"></i>
                    </div>
                    <span class="text-dark fw-medium" style="font-size: 0.825rem;">UKEL</span>
                </div>
                <p class="text-secondary mb-0" style="font-size: 0.75rem;">
                    © {{ date('Y') }} UKEL. Seluruh hak dilindungi.
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>

    @stack('style')
    @stack('script')
</body>

</html>
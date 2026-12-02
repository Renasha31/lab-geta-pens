<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>@yield('title', 'GETA Laboratorium')</title>

    <style>
        #toast-success {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 9px;
            background: #198754;
            color: white;
            padding: 9px 13px;
            border-radius: 6px;
            font-size: 13px;
            box-shadow: 0 3px 10px #00000020;
            animation: masuk 0.5s ease forwards;
        }

        #toast-success button {
            background: none;
            border: none;
            color: white;
            font-size: 17px;
            cursor: pointer;
        }

        #toast-success.hide {
            animation: keluar 0.5s ease forwards;
        }

        @keyframes masuk {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes keluar {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(20px);
            }
        }

        .research-detail {
            font-family: sans-serif;
            scrollbar-gutter: stable;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1050;
            background: white;
            min-height: 90px;
            padding: 10px 70px;
            border-bottom: 1px solid #e5e5e5;
            transition: box-shadow 0.4s ease;
        }

        .navbar .brand {
            transition: box-shadow 0.4s ease;
        }

        .navbar.navbar-small {
            min-height: 60px;
            padding: 5px 70px !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .navbar.navbar-small .brand {
            display: none;
        }

        .navbar.navbar-small .navbar-nav .nav-link:hover,
        .navbar.navbar-small .navbar-nav .nav-link:active {
            background-color: transparent !important;
            color: #333 !important;
        }

        @media (min-width: 992px) {
            .navbar.navbar-small .container-fluid {
                display: block;
                padding: 0;
            }

            .navbar.navbar-small .navbar-collapse {
                width: 100%;
            }

            .navbar.navbar-small .navbar-nav {
                display: flex;
                flex-direction: row;
                width: 100%;
                margin: 0 !important;
            }

            .navbar.navbar-small .navbar-nav li {
                flex: 1;
                text-align: center;
            }

            .navbar.navbar-small .navbar-nav .nav-link {
                padding: 18px 10px;
                border-radius: 0 !important;
            }
        }

        @media (max-width: 991px) {
            .navbar {
                padding: 10px 20px;
            }

            .navbar.navbar-small {
                padding: 5px 20px !important;
            }

            .navbar-nav .nav-link {
                padding: 14px 10px;
                border-bottom: 1px solid #ddd;
            }
        }
    </style>
</head>

<body class="research-detail">

    <!-- alert login -->
    @if (session('success'))
        <div id="toast-success">
            <span style="font-size: 15px; font-weight: bold;">✓</span>
            <span>{{ session('success') }}</span>
            <button onclick="closeToast()">×</button>
        </div>
    @endif

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">

            <div class="brand">
                <a href="/" style="text-decoration: none">
                    <h2 style="font-size: 30px; font-weight: bold; color: #222; letter-spacing: 2px; margin: 0;"
                        class="mt-2">
                        GETA LAB
                    </h2>
                </a>
                <p style="font-size: 15px">{{ __('messages.Tagline') }}</p>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu" style="font-size: 13px; color: #333;">
                <ul class="navbar-nav ms-auto gap-lg-1 fw-bold">

                    <li>
                        <a href="/akses" class="nav-link px-3 rounded-pill" style="transition: 0.2s;"
                            onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                            onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';"
                            onmousedown="this.style.backgroundColor='#4298d5';">
                            {{ __('messages.Access') }}
                        </a>
                    </li>

                    @if (session()->has('key'))
                        <li>
                            <a href="/penelitian" class="nav-link px-3 rounded-pill" style="transition: 0.2s;"
                                onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';">
                                {{ __('messages.Researches') }}
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="/depanp" class="nav-link px-3 rounded-pill" style="transition: 0.2s;"
                                onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';">
                                {{ __('messages.Researches') }}
                            </a>
                        </li>
                    @endif

                    @if (session()->has('key'))
                        <li>
                            <a href="/anggota" class="nav-link px-3 rounded-pill" style="transition: 0.2s;"
                                onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';">
                                {{ __('messages.Member') }}
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="/adepan" class="nav-link px-3 rounded-pill" style="transition: 0.2s;"
                                onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';">
                                {{ __('messages.Member') }}
                            </a>
                        </li>
                    @endif

                    @if (session()->has('key'))
                        <li>
                            <a href="/berita" class="nav-link px-3 rounded-pill" style="transition: 0.2s;"
                                onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';">
                                {{ __('messages.News') }}
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="/depanb" class="nav-link px-3 rounded-pill" style="transition: 0.2s;"
                                onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                                onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';">
                                {{ __('messages.News') }}
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="/info" class="nav-link px-3 rounded-pill text-nowrap" style="transition: 0.2s;"
                            onmouseover="this.style.backgroundColor='#6bb5e8'; this.style.color='#08345c';"
                            onmouseout="this.style.backgroundColor='transparent'; this.style.color='#333';">
                            {{ __('messages.Lab Information') }}
                        </a>
                    </li>

                    {{-- PILIHAN BAHASA --}}
                    <li class="nav-item d-flex align-items-center justify-content-center gap-2 ms-lg-3 py-2 py-lg-0">
                        <a href="{{ url('/language/id') }}"
                            title="Bahasa Indonesia"
                            style="font-size: 25px; text-decoration: none; opacity: {{ app()->getLocale() == 'id' ? '1' : '.45' }};">
                            🇮🇩
                        </a>

                        <a href="{{ url('/language/en') }}"
                            title="English"
                            style="font-size: 25px; text-decoration: none; opacity: {{ app()->getLocale() == 'en' ? '1' : '.45' }};">
                            🇬🇧
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    {{--  @if (View::hasSection('page-title'))
        <div style="background-color: #367fb5; color: white; text-align: center; padding: 25px; width: 100%;">
            <h2>@yield('page-title')</h2>
        </div>
    @endif  --}}

    @if (View::hasSection('page-title'))
        <div style="background-color: #367fb5; color: white; text-align: center; padding: 25px; width: 100%;">
            <h2>
                @if (app()->getLocale() == 'en')
                    {{ \Illuminate\Support\Facades\Cache::remember(
                        'page_title_' . request()->path(),
                        now()->addDays(30),
                        function () {
                            try {
                                $translator = new \Stichoza\GoogleTranslate\GoogleTranslate('en');
                                return $translator->translate(View::yieldContent('page-title'));
                            } catch (\Throwable $e) {
                                return View::yieldContent('page-title');
                            }
                        }
                    ) }}
                @else
                    @yield('page-title')
                @endif
            </h2>
        </div>
    @endif

    <div style="padding: 5px 80px; border-bottom: 1px solid #eee; display: flex; gap: 5px; font-size: 12px;">
        <p style="margin: 0">
            <i class="bi bi-house-fill"></i>
            <a href="/" style="color: darkgray; text-decoration: none">{{ __('messages.Home') }} /</a>
        </p>

        <p style="margin: 0">
            @if (session()->has('key'))
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit"
                        style="color: #222; text-decoration: none; background: none; border: none; padding: 0; cursor: pointer;">
                        {{ __('messages.Logout') }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" style="color: #222; text-decoration: none;">
                    {{ __('messages.Login') }}
                </a>
            @endif
        </p>
    </div>

    <div class="container">
        @yield('top-content')

        @if (request()->is('penelitian*', 'anggota*', 'berita', 'berita/*', 'login'))
            @yield('content')
        @else
            <div class="row">
                <div class="col-lg-8">
                    @yield('content')
                </div>

                <div class="col-lg-4 mt-3">
                    @include('sidebar')
                </div>
            </div>
            <footer style="background: #f8f8f8; border-top: 2px solid #2878c8; padding: 25px; text-align: center; color: #333; font-size: 12px; margin-top: 50px;">
                <p style="margin-bottom: 15px;">
                    Copyright © {{ date('Y') }} GETA LAB. All Rights Reserved.
                </p>
                <p style="margin-bottom: 0;">
                    Powered by <a href="/" style="color: #2878c8; text-decoration: underline;">GETA LAB</a> | Laboratory Research & Development
                </p>
            </footer>

        @endif
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <script>
        const navbar = document.querySelector('.navbar');
        let navbarKecil = false;

        window.addEventListener('scroll', function () {
            const posisi = window.scrollY;

            if (!navbarKecil && posisi > 150) {
                navbar.classList.add('navbar-small');
                navbarKecil = true;
            } else if (navbarKecil && posisi < 50) {
                navbar.classList.remove('navbar-small');
                navbarKecil = false;
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function closeToast() {
            let toast = document.getElementById('toast-success');
            if (toast) {
                toast.classList.add('hide');
                setTimeout(() => toast.remove(), 500);
            }
        }

        setTimeout(closeToast, 3500);
    </script>

</body>

</html>

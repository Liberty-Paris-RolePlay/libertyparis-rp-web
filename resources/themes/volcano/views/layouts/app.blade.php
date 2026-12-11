<!DOCTYPE html>
@include('elements.base')
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', setting('description', ''))">
    <meta name="theme-color" content="#E83000">
    <meta name="author" content="Captain34 & Sloyni">

    <meta property="og:title" content="@yield('title')">
    <meta property="og:type" content="@yield('type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ favicon() }}">
    <meta property="og:description" content="@yield('description', setting('description', ''))">
    <meta property="og:site_name" content="{{ site_name() }}">
    @stack('meta')

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ site_name() }}</title>

    <link rel="shortcut icon" href="{{ favicon() }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Rubik:400,700,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- Styles -->
    <link href="{{ asset('css/base.css') }}" rel="stylesheet">
    @include('elements.theme-color', ['color' => "#E83000"])
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ theme_asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')

    <!-- Scripts -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('vendor/axios/axios.min.js') }}" defer></script>
    <script src="{{ asset('js/script.js') }}" defer></script>
    <script src="{{ theme_asset('js/navigation.js') }}" defer></script>
    @stack('scripts')
</head>

<body data-bs-theme="dark">

    @include('elements.navbar')

    <div class="container">
        @include('elements.session-alerts')
    </div>

    <main id="go-to-bottom-div" class="@if (!Route::is('home')) pt-5 @endif">
        @if (!Route::is('home'))
            <div class="container pb-5">
                @yield('content')
            </div>
        @else
            @yield('content')
        @endif
    </main>

    <!-- ========================================================
         FOOTER
    ======================================================== -->
    <footer class="footer">
        <div class="footer-lava-line"></div>

        <div class="footer-top">
            <div class="container">
                <div class="row g-4">

                    <!-- About -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-block">
                            <img src="{{ site_logo() }}" alt="{{ site_name() }}" class="footer-logo">
                            <h4 class="footer-title">{{ site_name() }}</h4>
                            <p class="footer-desc">{{ theme_config('footer_description') }}</p>
                        </div>
                    </div>

                    <!-- Links -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-block">
                            <h4 class="footer-title">{{ trans('theme::theme.footer_links_title') }}</h4>
                            <ul class="footer-links-list">
                                @foreach (theme_config('footer_links') ?? [] as $link)
                                    <li>
                                        <a href="{{ $link['value'] }}">
                                            <i class="bi-chevron-right"></i> {{ $link['name'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Socials -->
                    <div class="col-lg-4 col-md-12">
                        <div class="footer-block">
                            <h4 class="footer-title">{{ trans('theme::theme.socials_title') }}</h4>
                            <div class="footer-socials">
                                @foreach (social_links() as $link)
                                    <a href="{{ $link->value }}" target="_blank" rel="noopener noreferrer"
                                        class="footer-social-btn" title="{{ $link->title }}">
                                        <i class="{{ $link->icon }}"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
                <p class="mb-0">{{ setting('copyright') }} &nbsp;|&nbsp; @lang('messages.copyright')</p>
                <p class="mb-0 footer-credit">
                    Designed with <i class="bi-heart-fill" style="color:#E83000;"></i> by Captain34 &amp; Sloyni
                </p>
            </div>
        </div>
    </footer>

    @stack('footer-scripts')
</body>

</html>
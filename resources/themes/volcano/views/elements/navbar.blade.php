{{-- ========================================================
     VOLCANO HEADER / NAVBAR
======================================================== --}}
<div class="header-nav @if (!Route::is('home')) small-header @endif" id="header"
    @if (Route::is('home'))
    style="background: url('{{ setting('background') ? image_url(setting('background')) : '' }}') center top / cover no-repeat;"
    @endif>

    {{-- TOP LAVA ACCENT BAR --}}
    <div class="header-lava-top"></div>

    {{-- ---- DESKTOP NAVIGATION ---- --}}
    <nav class="header-nav-top navigation" id="desktop-nav">
        <div class="container navigation-content">

            {{-- Left links --}}
            <ul class="header-nav-top-left mb-0">
                @foreach ($navbar as $element)
                    @if ($loop->index < $loop->count / 2)
                        @if (!$element->isDropdown())
                            <li class="item @if ($element->isCurrent()) active @endif">
                                <a href="{{ $element->getLink() }}"
                                    @if ($element->new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    @if ($element->icon)<i class="{{ $element->icon }} me-1"></i>@endif
                                    {{ Str::replace('<i class="'.$element->icon.'"></i>', '', $element->getRawNameAttribute()) }}
                                </a>
                            </li>
                        @else
                            <li class="dropdown item">
                                <a class="nav-link dropdown-toggle" href="#"
                                    id="navDrop{{ $element->id }}" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    @if ($element->icon)<i class="{{ $element->icon }} me-1"></i>@endif
                                    {{ Str::replace('<i class="'.$element->icon.'"></i>', '', $element->getRawNameAttribute()) }}
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navDrop{{ $element->id }}">
                                    @foreach ($element->elements as $child)
                                        <a class="dropdown-item @if ($child->isCurrent()) active @endif"
                                            href="{{ $child->getLink() }}"
                                            @if ($child->new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                            {{ $child->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </li>
                        @endif
                    @endif
                @endforeach
            </ul>

            {{-- Center logo --}}
            <div class="header-nav-top-mid">
                <a href="{{ route('home') }}" class="item">
                    <img src="{{ site_logo() }}" alt="{{ site_name() }}">
                </a>
            </div>

            {{-- Right links --}}
            <ul class="header-nav-top-right mb-0">
                @foreach ($navbar as $element)
                    @if ($loop->index >= $loop->count / 2)
                        @if (!$element->isDropdown())
                            <li class="item @if ($element->isCurrent()) active @endif">
                                <a href="{{ $element->getLink() }}"
                                    @if ($element->new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    @if ($element->icon)<i class="{{ $element->icon }} me-1"></i>@endif
                                    {{ Str::replace('<i class="'.$element->icon.'"></i>', '', $element->getRawNameAttribute()) }}
                                </a>
                            </li>
                        @else
                            <li class="dropdown item">
                                <a class="nav-link dropdown-toggle" href="#"
                                    id="navDropR{{ $element->id }}" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    @if ($element->icon)<i class="{{ $element->icon }} me-1"></i>@endif
                                    {{ Str::replace('<i class="'.$element->icon.'"></i>', '', $element->getRawNameAttribute()) }}
                                </a>
                                <div class="dropdown-menu" aria-labelledby="navDropR{{ $element->id }}">
                                    @foreach ($element->elements as $child)
                                        <a class="dropdown-item @if ($child->isCurrent()) active @endif"
                                            href="{{ $child->getLink() }}"
                                            @if ($child->new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                            {{ $child->name }}
                                        </a>
                                    @endforeach
                                </div>
                            </li>
                        @endif
                    @endif
                @endforeach
            </ul>
        </div>
    </nav>

    {{-- ---- SUB NAV (server IP + user links) ---- --}}
    <div class="header-nav-bottom sub-navigation">
        <div class="container d-flex align-items-center justify-content-between">

            {{-- Server info --}}
            <ul class="header-nav-bottom-left mb-0 d-flex align-items-center gap-3">
                @if (!$servers->isEmpty())
                    @foreach ($servers as $server)
                        @if ($server->joinUrl())
                            <li class="item">
                                <a href="{{ $server->joinUrl() }}" class="sub-nav-btn sub-nav-btn-join">
                                    <i class="bi-power me-1"></i> {{ trans('messages.server.join') }}
                                </a>
                            </li>
                        @else
                            <li class="item d-flex align-items-center gap-2">
                                <span class="sub-nav-ip">
                                    <i class="bi-hdd-network me-1"></i>{{ $server->fullAddress() }}
                                </span>
                                @if ($server->isOnline())
                                    <span class="sub-nav-online">
                                        <i class="bi-circle-fill"></i>
                                        {{ $server->getOnlinePlayers() }}/{{ $server->getMaxPlayers() }}
                                    </span>
                                @else
                                    <span class="sub-nav-offline">
                                        <i class="bi-circle-fill"></i> offline
                                    </span>
                                @endif
                            </li>
                        @endif
                    @endforeach
                @endif
            </ul>

            {{-- User links --}}
            <ul class="header-nav-bottom-right mb-0 d-flex align-items-center gap-2">
                @guest
                    <li class="item">
                        <a href="{{ route('login') }}" class="sub-nav-btn">
                            <i class="bi-box-arrow-in-right me-1"></i>{{ trans('auth.login') }}
                        </a>
                    </li>
                    @if (Route::has('register'))
                        <li class="item">
                            <a href="{{ route('register') }}" class="sub-nav-btn sub-nav-btn-register">
                                <i class="bi-person-plus me-1"></i>{{ trans('auth.register') }}
                            </a>
                        </li>
                    @endif
                @else
                    {{-- Notifications --}}
                    <li class="item dropdown">
                        <a class="nav-link sub-nav-icon-btn" href="#" id="notifDrop"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi-bell-fill"></i>
                            @if (!$notifications->isEmpty())
                                <span class="badge bg-danger notif-badge">{{ $notifications->count() }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end notif-dropdown" aria-labelledby="notifDrop">
                            <h6 class="dropdown-header">
                                <i class="bi-bell me-1"></i> {{ trans('messages.notifications.notifications') }}
                            </h6>
                            @if (!$notifications->isEmpty())
                                <div id="notifications">
                                    @foreach ($notifications as $notification)
                                        <a href="#" class="dropdown-item d-flex align-items-start gap-2 py-2">
                                            <div class="rounded-circle bg-{{ $notification->level }} p-1 d-flex" style="min-width:28px;height:28px;align-items:center;justify-content:center;">
                                                <i class="bi-{{ $notification->icon() }} text-white" style="font-size:12px;"></i>
                                            </div>
                                            <div>
                                                <div class="small text-muted">{{ format_date($notification->created_at, true) }}</div>
                                                <div style="font-size:13px;">{{ $notification->content }}</div>
                                            </div>
                                        </a>
                                    @endforeach
                                    <a href="{{ route('notifications.read.all') }}" id="readNotifications"
                                        class="dropdown-item text-center small py-2">
                                        <span class="d-none spinner-border spinner-border-sm load-spinner" role="status"></span>
                                        {{ trans('messages.notifications.read') }}
                                    </a>
                                </div>
                            @endif
                            <div id="noNotificationsLabel"
                                class="dropdown-item text-center small py-2 @if (!$notifications->isEmpty()) d-none @endif">
                                <i class="bi-check-lg text-success me-1"></i> {{ trans('messages.notifications.empty') }}
                            </div>
                        </div>
                    </li>

                    {{-- User dropdown --}}
                    <li class="item dropdown">
                        <a class="nav-link sub-nav-user-btn dropdown-toggle" href="#"
                            id="userDrop" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ Auth::user()->getAvatar() }}" alt="{{ Auth::user()->name }}" class="sub-nav-avatar">
                            <span class="ms-1">{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userDrop">
                            <a class="dropdown-item" href="{{ route('profile.index') }}">
                                <i class="bi-person me-2"></i>{{ trans('messages.nav.profile') }}
                            </a>
                            @foreach (plugins()->getUserNavItems() ?? [] as $navId => $navItem)
                                <a class="dropdown-item" href="{{ route($navItem['route']) }}">
                                    {{ trans($navItem['name']) }}
                                </a>
                            @endforeach
                            @if (Auth::user()->hasAdminAccess())
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="bi-gear me-2"></i>{{ trans('messages.nav.admin') }}
                                </a>
                            @endif
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}" id="logoutLink"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="bi-box-arrow-right me-2"></i>{{ trans('auth.logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>

    {{-- ---- HERO CONTENT (home only) ---- --}}
    @if (Route::is('home'))
        <div class="header-content">
            <div class="header-hero">
                <h1 class="header-hero-title">{{ site_name() }}</h1>
                @if (theme_config('subtitle'))
                    <p class="header-hero-sub">{{ theme_config('subtitle') }}</p>
                @endif
                <div class="header-hero-actions">
                    @if (!$servers->isEmpty())
                        @foreach ($servers as $server)
                            @if ($server->joinUrl())
                                <a href="{{ $server->joinUrl() }}" class="btn-volcano btn-volcano-primary">
                                    <i class="bi-play-fill me-1"></i> {{ trans('messages.server.join') }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                    @guest
                        <a href="{{ route('register') }}" class="btn-volcano btn-volcano-outline">
                            <i class="bi-person-plus me-1"></i> {{ trans('auth.register') }}
                        </a>
                    @endguest
                </div>
            </div>
            <div class="go-to-button" id="go-to-bottom">
                <i class="bi-chevron-double-down"></i>
            </div>
        </div>
    @endif
</div>

{{-- ========================================================
     MOBILE NAV
======================================================== --}}
<div class="header-mobile-nav" id="mobile-nav-wrapper">
    <button class="mobile-btn" id="mobile-btn" aria-label="Menu">
        <i class="bi-list" id="nav-btn-icon"></i>
    </button>
    <a href="{{ route('home') }}" class="mobile-logo">
        <img src="{{ site_logo() }}" alt="{{ site_name() }}">
    </a>
</div>

<div class="mobile-menu-overlay" id="mobile-overlay"></div>

<nav class="mobile-menu" id="mobile-menu" aria-hidden="true">
    <div class="mobile-menu-header">
        <img src="{{ site_logo() }}" alt="{{ site_name() }}" class="mobile-menu-logo">
        <button class="mobile-menu-close" id="mobile-close" aria-label="Fermer">
            <i class="bi-x-lg"></i>
        </button>
    </div>
    <ul class="mobile-menu-nav">
        @foreach ($navbar as $element)
            @if (!$element->isDropdown())
                <li class="@if ($element->isCurrent()) active @endif">
                    <a href="{{ $element->getLink() }}"
                        @if ($element->new_tab) target="_blank" rel="noopener noreferrer" @endif>
                        @if ($element->icon)<i class="{{ $element->icon }} me-2"></i>@endif
                        {{ Str::replace('<i class="'.$element->icon.'"></i>', '', $element->getRawNameAttribute()) }}
                    </a>
                </li>
            @else
                <li class="has-dropdown">
                    <button class="mobile-dropdown-toggle" aria-expanded="false">
                        @if ($element->icon)<i class="{{ $element->icon }} me-2"></i>@endif
                        {{ Str::replace('<i class="'.$element->icon.'"></i>', '', $element->getRawNameAttribute()) }}
                        <i class="bi-chevron-down ms-auto mobile-arrow"></i>
                    </button>
                    <ul class="mobile-submenu">
                        @foreach ($element->elements as $child)
                            <li class="@if ($child->isCurrent()) active @endif">
                                <a href="{{ $child->getLink() }}"
                                    @if ($child->new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ $child->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endif
        @endforeach
    </ul>
    <div class="mobile-menu-footer">
        @guest
            <a href="{{ route('login') }}" class="btn-volcano btn-volcano-outline w-100 mb-2">
                <i class="bi-box-arrow-in-right me-1"></i> {{ trans('auth.login') }}
            </a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-volcano btn-volcano-primary w-100">
                    <i class="bi-person-plus me-1"></i> {{ trans('auth.register') }}
                </a>
            @endif
        @else
            <div class="d-flex align-items-center gap-2 mb-3">
                <img src="{{ Auth::user()->getAvatar() }}" alt="{{ Auth::user()->name }}" class="sub-nav-avatar">
                <span class="fw-bold">{{ Auth::user()->name }}</span>
            </div>
            <a href="{{ route('profile.index') }}" class="btn-volcano btn-volcano-outline w-100 mb-2">
                <i class="bi-person me-1"></i> {{ trans('messages.nav.profile') }}
            </a>
            @if (Auth::user()->hasAdminAccess())
                <a href="{{ route('admin.dashboard') }}" class="btn-volcano btn-volcano-outline w-100 mb-2">
                    <i class="bi-gear me-1"></i> {{ trans('messages.nav.admin') }}
                </a>
            @endif
            <a href="{{ route('logout') }}" class="btn-volcano btn-volcano-danger w-100"
                onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                <i class="bi-box-arrow-right me-1"></i> {{ trans('auth.logout') }}
            </a>
            <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        @endguest
    </div>
</nav>

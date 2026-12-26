@extends('layouts.base')

@section('title', trans('messages.home'))

@section('app')
    <header class="header">
        @include('elements.navbar')
    </header>

    @if(session('error'))
        <div class="container pt-3">
            @include('elements.session-alerts')
        </div>
    @endif

    @php
        $background = setting('background');
        $paris = basename((string) $background) === 'banniere.png';
        $hero = $paris ? asset('libertyparis/media/paris-1536-v1.webp') : ($background ? image_url($background) : null);
    @endphp
    @if($paris)
        @push('preload')
            <link rel="preload" as="image" fetchpriority="high" media="(max-width: 767px)" href="{{ asset('libertyparis/media/paris-768-v1.webp') }}">
            <link rel="preload" as="image" fetchpriority="high" media="(min-width: 768px)" href="{{ $hero }}">
        @endpush
    @endif
    <div class="home-header z-3">
        @if($hero)
            <picture>
                @if($paris)
                    <source media="(max-width: 767px)" srcset="{{ asset('libertyparis/media/paris-768-v1.webp') }}">
                @endif
                <img src="{{ $hero }}" fetchpriority="high" width="1536" height="1024" alt=""
                     class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" style="object-position: top">
            </picture>
        @endif
        <div class="container h-100">
            <div class="h-100 row align-items-center justify-content-center">
                <div class="col-md-5 z-3 text-center">
                    <h1 class="text-primary fw-bold">{{ site_name() }}</h1>
                    <p class="h5 text-light">{{ str_replace('La magie de paris', 'La magie de Paris', theme_config('subtitle') ?? '') }}</p>
                </div>
            </div>
        </div>
    </div>

    <main class="container content">
        @if($message)
            <div class="card mb-5">
                <div class="card-body">
                    {{ $message }}
                </div>
            </div>
        @endif

        @if(! $servers->isEmpty())
            @push('styles')
                <link rel="stylesheet" href="{{ asset('libertyparis/servers.css?v=4') }}">
            @endpush

            <section class="lp-servers mx-auto mb-5" aria-labelledby="servers-title">
                <h2 id="servers-title" class="text-center text-uppercase mb-4">
                    {{ trans('messages.servers') }}
                </h2>

                @foreach($servers as $server)
                    <div class="lp-dashboard mb-5" data-url="{{ route('servers.activity', $server) }}">
                        @php
                            $online = $server->isOnline();
                            $players = $online ? $server->getOnlinePlayers() : 0;
                            $capacity = $online ? $server->getMaxPlayers() : 0;
                            $available = max(0, $capacity - $players);
                        @endphp
                        <article class="lp-server mb-3">
                            <div class="lp-server-photo">
                                <img src="{{ asset('libertyparis/media/banque-512-v1.webp') }}"
                                     srcset="{{ asset('libertyparis/media/banque-512-v1.webp') }} 512w, {{ asset('libertyparis/media/banque-1024-v1.webp') }} 1024w"
                                     sizes="(max-width: 767px) 112vw, 512px"
                                     width="512" height="288" loading="lazy" decoding="async" alt="">
                                <span data-online="{{ trans('theme::theme.server.online') }}" data-offline="{{ trans('messages.server.offline') }}"
                                      class="lp-server-status {{ $online ? 'is-online' : '' }}">
                                    {{ $online ? trans('theme::theme.server.online') : trans('messages.server.offline') }}
                                </span>
                            </div>

                            <div class="p-4 p-lg-5 align-self-center">
                                <div class="lp-server-game mb-2">
                                    <i class="bi bi-controller me-1" aria-hidden="true"></i> Garry’s Mod · DarkRP
                                </div>
                                <h3 class="fw-bold mb-2">{{ $server->name }}</h3>
                                <p class="lp-server-description mb-4">{{ trans('theme::theme.server.description') }}</p>

                                <div data-population @if(! $online) hidden @endif>
                                    <div class="d-flex flex-wrap justify-content-between gap-2 small">
                                        <span>
                                            <i class="bi bi-people-fill me-1" aria-hidden="true"></i>
                                            {{ trans('theme::theme.server.players') }}
                                        </span>
                                        <strong data-count>{{ $players }}@if($capacity > 0) / {{ $capacity }}@endif</strong>
                                    </div>
                                    <div data-capacity @if(! $capacity) hidden @endif>
                                        <div class="progress my-2" aria-hidden="true">
                                            <div class="progress-bar" style="width: {{ $server->getPlayersPercents() }}%"></div>
                                        </div>
                                        <div class="small lp-server-description" data-free>
                                            {{ trans_choice('theme::theme.server.available', $available, ['count' => $available]) }}
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2 mt-4">
                                    @if($server->joinUrl())
                                        <a href="{{ $server->joinUrl() }}" class="btn btn-primary px-4">
                                            <i class="bi bi-play-fill me-1" aria-hidden="true"></i>
                                            {{ trans('messages.server.join') }}
                                        </a>
                                    @endif
                                    <button type="button" class="btn lp-server-copy" hidden
                                            data-copied="{{ trans('theme::theme.server.copied') }}">
                                        <i class="bi bi-clipboard me-1" aria-hidden="true"></i>
                                        <span aria-live="polite">{{ trans('theme::theme.server.copy') }}</span>
                                    </button>
                                    <samp class="align-self-center user-select-all">{{ $server->fullAddress() }}</samp>
                                </div>
                            </div>
                        </article>
                        <div class="lp-activity" hidden>
                            <div class="lp-metrics mb-3" data-collecting="{{ trans('theme::theme.server.collecting') }}">
                                @foreach(['unique' => 'people', 'record' => 'trophy', 'registered' => 'person-vcard', 'new' => 'person-plus'] as $key => $icon)
                                    <div class="lp-metric" @if($key === 'new') title="{{ trans('theme::theme.server.new_hint') }}" @endif>
                                        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                                        <strong data-stat="{{ $key }}">—</strong>
                                        <span>{{ trans('theme::theme.server.'.$key) }}</span>
                                        @if($key === 'registered')
                                            <span hidden>{{ trans('theme::theme.server.peak') }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="lp-chart p-3 p-md-4">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                    <h4 class="h5 mb-0">{{ trans('theme::theme.server.activity') }}</h4>
                                    <div class="d-flex gap-1">
                                        @foreach([1 => 'day', 7 => 'week', 30 => 'month'] as $days => $label)
                                            <button class="btn btn-sm px-3" type="button" data-days="{{ $days }}" aria-pressed="{{ $days === 1 ? 'true' : 'false' }}">
                                                {{ trans('theme::theme.server.'.$label) }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="lp-plot">
                                    <canvas role="img" aria-label="{{ trans('theme::theme.server.players') }}"></canvas>
                                    <p class="text-body-secondary m-auto" hidden>{{ trans('theme::theme.server.empty') }}</p>
                                </div>
                                <small class="d-flex flex-wrap justify-content-between gap-2 text-body-secondary">
                                    <span data-range></span>
                                    <span>{{ trans('theme::theme.server.samples') }}</span>
                                </small>
                                <small class="text-body-secondary" data-gaps hidden>{{ trans('theme::theme.server.gaps') }}</small>
                            </div>
                        </div>
                        <small class="text-body-secondary" data-stale hidden>{{ trans('theme::theme.server.stale') }}</small>
                    </div>
                @endforeach
            </section>

            @push('footer-scripts')
                <script defer src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
                <script defer src="{{ asset('libertyparis/servers.js?v=5') }}"></script>
                <script>
                    document.querySelectorAll('.lp-server-copy').forEach(button => {
                        if (!navigator.clipboard) return;

                        const address = button.nextElementSibling;
                        const label = button.querySelector('span');
                        const original = label.textContent;
                        let timer;

                        button.hidden = false;
                        address.hidden = true;
                        button.addEventListener('click', async () => {
                            try {
                                await navigator.clipboard.writeText(address.textContent.trim());
                                label.textContent = button.dataset.copied;
                                clearTimeout(timer);
                                timer = setTimeout(() => label.textContent = original, 2000);
                            } catch {
                                button.hidden = true;
                                address.hidden = false;
                            }
                        });
                    });
                </script>
            @endpush
        @endif

        <section class="mb-5" aria-labelledby="guides-title">
            <h2 id="guides-title">Tes premiers pas sur Liberty Paris</h2>
            <p>Sur notre serveur français Garry’s Mod en Semi-Serious RP, chaque rencontre peut lancer une histoire. Conduis un taxi, ouvre un commerce ou rejoins les secours. Ces guides t’aident à préparer ton arrivée en ville.</p>
            <div class="row g-3">
                @foreach(config('liberty-guides') as $path => $guide)
                    <div class="col-md-6">
                        <article class="card card-body h-100 position-relative">
                            <h3 class="h5"><a class="stretched-link" href="{{ route('guides.'.$path) }}">{{ $guide['title'] }}</a></h3>
                            <p class="mb-0">{{ $guide['description'] }}</p>
                        </article>
                    </div>
                @endforeach
            </div>
        </section>

        @if($posts->isNotEmpty())
        <h2 class="text-center text-uppercase mb-3">
            {{ trans('theme::theme.news.title') }}
        </h2>

            <div class="row gy-3">
                @foreach($posts as $post)
                    <div class="col-md-6">
                        <div class="card mb-4">
                            @if($post->hasImage())
                                <a href="{{ route('posts.show', $post->slug) }}">
                                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="card-img-top" loading="lazy" decoding="async">

                                    <div class="card-body">
                                        <h3 class="card-title">{{ $post->title }}</h3>

                                        <div class="text-end">
                                            <a class="btn btn-primary" href="{{ route('posts.show', $post->slug) }}">
                                                {{ trans('messages.posts.read') }} <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            @else
                                <div class="card-body">
                                    <h3 class="card-title">{{ $post->title }}</h3>
                                    <h4 class="card-subtitle">
                                        {{ format_date($post->published_at) }}
                                    </h4>

                                    <hr>

                                    <p class="card-text">
                                        {{ Str::limit(strip_tags($post->content), 400) }}
                                    </p>
                                    <div class="text-end">
                                        <a class="btn btn-primary" href="{{ route('posts.show', $post->slug) }}">
                                            {{ trans('messages.posts.read') }} <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
@endsection

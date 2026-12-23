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

    <div class="home-header z-3" style="background: url('{{ setting('background') ? image_url(setting('background')) : 'https://via.placeholder.com/2000x500' }}') top / cover no-repeat">
        <div class="container h-100">
            <div class="h-100 row align-items-center justify-content-center">
                <div class="col-md-5 z-3 text-center">
                    <h1 class="text-primary fw-bold">{{ site_name() }}</h1>
                    <p class="h5 text-light">{{ theme_config('subtitle') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container content">
        @if($message)
            <div class="card mb-5">
                <div class="card-body">
                    {{ $message }}
                </div>
            </div>
        @endif

        @if(! $servers->isEmpty())
            @push('styles')
                <link rel="stylesheet" href="{{ asset('libertyparis/servers.css?v=2') }}">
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
                                <img src="{{ asset('libertyparis/banque-de-paris.jpg') }}" loading="lazy" alt="">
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
                            <div class="lp-metrics mb-3">
                                @foreach(['players' => 'people', 'record' => 'trophy', 'peak' => 'graph-up-arrow', 'average' => 'calendar-week'] as $key => $icon)
                                    <div class="lp-metric">
                                        <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                                        <strong data-stat="{{ $key }}">—</strong>
                                        <span>{{ trans('theme::theme.server.'.$key) }}</span>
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
                            <div class="lp-city mt-3 p-3 p-md-4" hidden>
                                <h4 class="h5 mb-3">{{ trans('theme::theme.server.live') }}</h4>
                                <dl class="d-flex gap-4 flex-wrap justify-content-between mb-0">
                                    @foreach(['police', 'fire', 'transport', 'map', 'uptime'] as $key)
                                        <div>
                                            <dt class="small text-body-secondary">{{ trans('theme::theme.server.'.$key) }}</dt>
                                            <dd class="mb-0 fw-bold" data-city="{{ $key }}"></dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        </div>
                        <small class="text-body-secondary" data-stale hidden>{{ trans('theme::theme.server.stale') }}</small>
                    </div>
                @endforeach
            </section>

            @push('footer-scripts')
                <script defer src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
                <script defer src="{{ asset('libertyparis/servers.js?v=2') }}"></script>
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

        <h2 class="text-center text-uppercase mb-3">
            {{ trans('theme::theme.news.title') }}
        </h2>

        @if($posts->isNotEmpty())
            <div class="row gy-3">
                @foreach($posts as $post)
                    <div class="col-md-6">
                        <div class="card mb-4">
                            @if($post->hasImage())
                                <a href="{{ route('posts.show', $post->slug) }}">
                                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="card-img-top">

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
        @else
            <p class="text-center text-body-secondary">{{ trans('theme::theme.news.empty') }}</p>
        @endif
    </div>
@endsection

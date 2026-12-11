@extends('layouts.app')

@section('title', trans('messages.home'))

@section('content')

    {{-- ========================================================
         NEWS / POSTS SECTION (first)
    ======================================================== --}}
    @if (theme_config('use_news') === 'on')
        <section class="volcano-section volcano-section-news">
            <div class="container">
                <h2 class="page-container-title">
                    <i class="bi-newspaper"></i> {{ trans('theme::theme.news_title') }}
                </h2>

                @if ($posts->isEmpty())
                    <div class="volcano-posts-empty">
                        <i class="bi-newspaper"></i>
                        <p>{{ trans('theme::theme.posts_empty') }}</p>
                    </div>
                @else
                    <div class="posts row g-4">
                        @foreach ($posts as $post)
                            <div class="col-md-6 col-lg-4">
                                <div class="post">
                                    @if ($post->hasImage())
                                        <a href="{{ route('posts.show', $post) }}">
                                            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="post-img">
                                        </a>
                                    @endif
                                    <div class="post-body">
                                        <div class="post-meta">
                                            <i class="bi-calendar3"></i>
                                            {{ format_date($post->published_at) }}
                                        </div>
                                        <h3 class="post-title">
                                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                        </h3>
                                        <p class="post-text">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                                        <a class="post-link" href="{{ route('posts.show', $post) }}">
                                            {{ trans('messages.posts.read') }}
                                            <i class="bi-arrow-right-short"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ========================================================
         STATS BAR
    ======================================================== --}}
    @if (theme_config('use_stats') === 'on')
        <section class="volcano-stats-section">
            <div class="container">
                <div class="stats-group">
                    <div class="stats">
                        <p class="stats-number">
                            @if ($server && $server->isOnline())
                                {{ $server->getOnlinePlayers() }}
                            @else
                                0
                            @endif
                        </p>
                        <p class="stats-text">
                            @if ($server && $server->isOnline() && $server->getOnlinePlayers() > 1)
                                {{ trans('theme::theme.online_players') }}
                            @else
                                {{ trans('theme::theme.online_player') }}
                            @endif
                        </p>
                    </div>
                    @if (theme_config('stats_unique_players'))
                        <div class="stats">
                            <p class="stats-number">{{ theme_config('stats_unique_players') }}</p>
                            <p class="stats-text">{{ trans('theme::theme.unique_players') }}</p>
                        </div>
                    @endif
                    @if (theme_config('stats_record_players'))
                        <div class="stats">
                            <p class="stats-number">{{ theme_config('stats_record_players') }}</p>
                            <p class="stats-text">{{ trans('theme::theme.record_players') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================
         PRESENTATION SECTION
    ======================================================== --}}
    @if (theme_config('use_presentation') === 'on')
        <section class="volcano-section volcano-section-presentation">
            <div class="container">
                <h2 class="page-container-title">
                    <i class="bi-fire"></i> {{ trans('theme::theme.presentation_title') }}
                </h2>
                <div class="about-group">
                    @if (theme_config('trailler_yt_link'))
                        <div class="about-video row justify-content-center mb-5">
                            <div class="col-lg-8">
                                <div class="volcano-video-wrapper">
                                    <iframe
                                        src="{{ str_replace('watch?v=', 'embed/', theme_config('trailler_yt_link')) }}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (theme_config('home_description'))
                        <div class="about-text">
                            <p class="text-description">{{ theme_config('home_description') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================
         FEATURES SECTION
    ======================================================== --}}
    @if (theme_config('use_features') === 'on')
        <section class="volcano-section volcano-section-features">
            <div class="container">
                @if (theme_config('features_title'))
                    <h2 class="page-container-title">{{ theme_config('features_title') }}</h2>
                @endif
                <div class="features-group">
                    @foreach ([1,2,3] as $i)
                        @if (theme_config('features_'.$i.'_title'))
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="bi-{{ theme_config('features_'.$i.'_icon') ?? 'star' }}"></i>
                                </div>
                                <h3 class="feature-title">{{ theme_config('features_'.$i.'_title') }}</h3>
                                <p class="feature-text">{{ theme_config('features_'.$i.'_text') }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection

@extends('admin.layouts.admin')

@section('footer_description', 'Volcano Theme Config')

@push('footer-scripts')
    <script>
        function addLinkListener(el) {
            el.addEventListener('click', function() {
                el.parentNode.parentNode.parentNode.parentNode.remove();
            });
        }
        document.querySelectorAll('.link-remove').forEach(el => addLinkListener(el));

        document.getElementById('addLinkButton').addEventListener('click', function() {
            let input = '<div class="row"><div class="form-group col-md-6">';
            input += '<input type="text" class="form-control" name="footer_links[{index}][name]" placeholder="{{ trans('messages.fields.name') }}"></div>';
            input += '<div class="form-group col-md-6"><div class="input-group">';
            input += '<input type="url" class="form-control" name="footer_links[{index}][value]" placeholder="{{ trans('messages.fields.link') }}">';
            input += '<div class="input-group-append"><button class="btn btn-outline-danger link-remove" type="button"><i class="bi bi-x-lg"></i></button></div></div></div></div>';
            const el = document.createElement('div');
            el.innerHTML = input;
            addLinkListener(el.querySelector('.link-remove'));
            document.getElementById('links').appendChild(el);
        });

        document.getElementById('configForm').addEventListener('submit', function() {
            let i = 0;
            document.getElementById('links').querySelectorAll('.row').forEach(function(row) {
                row.querySelectorAll('input').forEach(function(input) {
                    input.name = input.name.replace('{index}', i.toString());
                });
                i++;
            });
        });
    </script>
@endpush

@section('content')
    <style>.form-group { margin-bottom: 12px; }</style>

    <form action="{{ route('admin.themes.config', $theme) }}" method="POST" id="configForm">
        @csrf

        {{-- HEADER --}}
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Header</div>
            <div class="card-body">
                <div class="form-group">
                    <label for="subtitleInput">{{ trans('theme::theme.config.subtitle') }}</label>
                    <input type="text" class="form-control @error('subtitle') is-invalid @enderror"
                        id="subtitleInput" name="subtitle"
                        value="{{ old('subtitle', theme_config('subtitle')) }}">
                    @error('subtitle')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                </div>
            </div>
        </div>

        {{-- STATS --}}
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">{{ trans('theme::theme.config.use_stats') }}</div>
            <div class="card-body">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="use_stats" name="use_stats"
                        value="on" @if (theme_config('use_stats') === 'on') checked @endif>
                    <label class="form-check-label" for="use_stats">{{ trans('theme::theme.config.use_stats') }}</label>
                </div>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label>{{ trans('theme::theme.config.stats_unique_players') }}</label>
                        <input type="text" class="form-control" name="stats_unique_players"
                            value="{{ old('stats_unique_players', theme_config('stats_unique_players')) }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label>{{ trans('theme::theme.config.stats_record_players') }}</label>
                        <input type="text" class="form-control" name="stats_record_players"
                            value="{{ old('stats_record_players', theme_config('stats_record_players')) }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- PRESENTATION --}}
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">{{ trans('theme::theme.config.use_presentation') }}</div>
            <div class="card-body">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="use_presentation" name="use_presentation"
                        value="on" @if (theme_config('use_presentation') === 'on') checked @endif>
                    <label class="form-check-label" for="use_presentation">{{ trans('theme::theme.config.use_presentation') }}</label>
                </div>
                <div class="form-group">
                    <label>{{ trans('theme::theme.config.home_description') }}</label>
                    <textarea class="form-control" name="home_description" rows="4">{{ old('home_description', theme_config('home_description')) }}</textarea>
                </div>
                <div class="form-group mt-2">
                    <label>{{ trans('theme::theme.config.trailler_yt_link') }}</label>
                    <input type="text" class="form-control" name="trailler_yt_link"
                        value="{{ old('trailler_yt_link', theme_config('trailler_yt_link')) }}"
                        placeholder="https://www.youtube.com/watch?v=...">
                </div>
            </div>
        </div>

        {{-- FEATURES --}}
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">{{ trans('theme::theme.config.use_features') }}</div>
            <div class="card-body">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="use_features" name="use_features"
                        value="on" @if (theme_config('use_features') === 'on') checked @endif>
                    <label class="form-check-label" for="use_features">{{ trans('theme::theme.config.use_features') }}</label>
                </div>
                <div class="form-group">
                    <label>{{ trans('theme::theme.config.features_title') }}</label>
                    <input type="text" class="form-control" name="features_title"
                        value="{{ old('features_title', theme_config('features_title')) }}">
                </div>
                @foreach ([1,2,3] as $i)
                    <hr>
                    <div class="row mt-2">
                        <div class="col-md-4 form-group">
                            <label>{{ trans('theme::theme.config.features_'.$i.'_icon') }}</label>
                            <input type="text" class="form-control" name="features_{{ $i }}_icon"
                                value="{{ old('features_'.$i.'_icon', theme_config('features_'.$i.'_icon')) }}"
                                placeholder="fire">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>{{ trans('theme::theme.config.features_'.$i.'_title') }}</label>
                            <input type="text" class="form-control" name="features_{{ $i }}_title"
                                value="{{ old('features_'.$i.'_title', theme_config('features_'.$i.'_title')) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>{{ trans('theme::theme.config.features_'.$i.'_text') }}</label>
                            <input type="text" class="form-control" name="features_{{ $i }}_text"
                                value="{{ old('features_'.$i.'_text', theme_config('features_'.$i.'_text')) }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- NEWS --}}
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">{{ trans('theme::theme.config.use_news') }}</div>
            <div class="card-body">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="use_news" name="use_news"
                        value="on" @if (theme_config('use_news') === 'on') checked @endif>
                    <label class="form-check-label" for="use_news">{{ trans('theme::theme.config.use_news') }}</label>
                </div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">Footer</div>
            <div class="card-body">
                <div class="form-group">
                    <label>{{ trans('theme::theme.config.footer_description') }}</label>
                    <input type="text" class="form-control @error('footer_description') is-invalid @enderror"
                        name="footer_description"
                        value="{{ old('footer_description', theme_config('footer_description')) }}">
                    @error('footer_description')<span class="invalid-feedback"><strong>{{ $message }}</strong></span>@enderror
                </div>

                <label class="mt-2">{{ trans('theme::theme.config.footer_links') }}</label>
                <div id="links">
                    @foreach (theme_config('footer_links') ?? [] as $link)
                        <div class="row mt-1">
                            <div class="form-group col-md-6">
                                <input type="text" class="form-control" name="footer_links[{index}][name]"
                                    placeholder="{{ trans('messages.fields.name') }}" value="{{ $link['name'] }}">
                            </div>
                            <div class="form-group col-md-6">
                                <div class="input-group">
                                    <input type="url" class="form-control" name="footer_links[{index}][value]"
                                        placeholder="{{ trans('messages.fields.link') }}" value="{{ $link['value'] }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-danger link-remove" type="button">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2">
                    <button type="button" id="addLinkButton" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-lg"></i> {{ trans('messages.actions.add') }}
                    </button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> {{ trans('messages.actions.save') }}
        </button>
    </form>
@endsection
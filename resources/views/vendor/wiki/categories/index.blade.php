@extends('layouts.app')

@section('title', trans('wiki::messages.title'))

@section('content')
    @include('wiki::partials._header', ['title' => trans('wiki::messages.title')])

    <section class="mb-4">
        <h2>Débuter sur Liberty Paris</h2>
        <p>Pour ta première connexion, commence par le guide d’installation. Une fois en ville, découvre les métiers et prépare une scène avec les autres joueurs. Consulte aussi le <a href="{{ url('/reglement') }}">règlement du serveur</a>.</p>
        <ul>
            @foreach(config('liberty-guides') as $path => $guide)
                <li><a href="{{ route('guides.'.$path) }}">{{ $guide['title'] }}</a></li>
            @endforeach
        </ul>
    </section>
    <div class="row" id="wiki">
        @foreach($categories as $category)
            <div class="col-md-3 gy-3">
                <a href="{{ route('wiki.show', $category) }}">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="{{ $category->icon ?? 'bi bi-book' }} fs-1 mb-3 text-primary"></i>

                            <h2>{{ $category->name }}</h2>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
@endsection

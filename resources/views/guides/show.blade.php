@extends('layouts.app')

@section('title', $guide['title'])
@section('description', $guide['description'])

@section('content')
    <article class="col-lg-9 mx-auto">
        <h1>{{ $guide['title'] }}</h1>
        <p class="lead">{{ $guide['description'] }}</p>
        @foreach($guide['sections'] as $heading => $text)
            <h2 class="h4 mt-4">{{ $heading }}</h2>
            <p>{{ $text }}</p>
            @if($slug === 'rejoindre' && $loop->iteration === 2)
                <p><code>connect play.libertyparis-rp.fr:27015</code></p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary" href="steam://connect/play.libertyparis-rp.fr:27015">Rejoindre via Steam</a>
                    <a class="btn btn-outline-primary" href="https://workshop.libertyparis-rp.fr/">Collection Workshop</a>
                </div>
            @endif
        @endforeach
        <p><a href="{{ url('/reglement') }}">Lire le règlement</a> · <a href="https://discord.libertyparis-rp.fr/">Rejoindre Discord</a></p>
        <nav class="mt-4 border-top pt-3" aria-label="Autres guides">
            @foreach(config('liberty-guides') as $path => $other)
                @if($slug !== $path)
                    <a class="d-block py-2" href="{{ route('guides.'.$path) }}">{{ $other['title'] }}</a>
                @endif
            @endforeach
        </nav>
    </article>
@endsection

@extends('layouts.app')

@section('title', trans('gallery::messages.title'))

@section('content')
    <h1>{{ trans('gallery::messages.title') }}</h1>
    <style>.gallery-image{margin-bottom: 23px;}</style>
    @foreach($datas as $category)
        @if(!$category->links->isEmpty())
            <h2 class="mb-3">{{ $category->name }}</h2>
            
            <div class="card mb-4">
                <div class="card-body text-center position-relative">
                    <div class="container">
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3">
                            @foreach($category->links as $link)
                            <div class="col gallery-image">
                                @php($thumb = \Azuriom\Support\Thumbnail::for('img', $link->image->file))
                                <a href="{{ $link->image->url() }}">
                                    <img src="{{ $thumb['url'] }}" @if($thumb['width']) width="{{ $thumb['width'] }}" height="{{ $thumb['height'] }}" @endif class="img-small img-fluid rounded" alt="{{ $link->image->name }}" loading="lazy" decoding="async">
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection

@extends('admin.layouts.admin')

@section('title', trans('contactform::admin.home.title'))

@section('content')


<style>

.card-flag {
  position: absolute;
  font-size: 0.7rem;
  padding: 0.3rem 0.5rem;
  line-height: 1;
}

.card-flag-dark {
  background-color: rgba(33, 40, 50, 0.7);
  color: #fff;
}

.card-flag-light {
  background-color: rgba(255, 255, 255, 0.7);
  color: #69707a;
}

.card-flag-lg {
  font-size: 0.9rem;
  padding: 0.5rem 0.65rem;
}

.card-flag-top-right {
  border-top-left-radius: 0.25rem;
  border-bottom-left-radius: 0.25rem;
  top: 0.5rem;
  right: 0;
}

.card-flag-top-left {
  border-top-right-radius: 0.25rem;
  border-bottom-right-radius: 0.25rem;
  top: 0.5rem;
  left: 0;
}

.card-flag-bottom-right {
  border-top-left-radius: 0.25rem;
  border-bottom-left-radius: 0.25rem;
  bottom: 0.5rem;
  right: 0;
}

.card-flag-bottom-left {
  border-top-right-radius: 0.25rem;
  border-bottom-right-radius: 0.25rem;
  bottom: 0.5rem;
  left: 0;
}


</style>


<!-- Modal -->
<div class="modal fade" id="support" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title" id="staticBackdropLabel">RiekMedia {{ trans('contactform::admin.home.support') }}</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
      {{ trans('contactform::admin.home.support1') }}
        <br>
        <i style="color:red;" class="bi bi-heart-fill"></i>
        <br>
        {{ trans('contactform::admin.home.support2') }}
        <hr>
        <img class="text-center" src="https://riekmedia.dev/storage/img/logo.png" width="500">

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
        <a class="btn btn-danger" href="https://market.azuriom.com/resources/116" target="_blank">
            <i class="bi bi-star-fill"></i> Like
        </a>
      </div>
    </div>
  </div>
</div>


<div class="col-xl-12 col-lg-3 col-md-2 mb-2">
  <div class="card">

  <table class="table table-borderless">
    <tr>
      <td>
    
      <img src="{{ plugin_asset('contactform', 'img/logo2.png') }}" width="220">
    
      </td>
      <td class="text-end">

          <a class="btn btn-primary" href="https://riekmedia.dev/" target="_blank">
              <i class="bi bi-browser-edge"></i> {{ trans('contactform::admin.home.website') }}
          </a>
        
          
          <a class="btn btn-primary" href="https://dc.riekmedia.dev" target="_blank">
              <i class="bi bi-headset"></i> {{ trans('contactform::admin.home.discord') }}
          </a>

          <a class="btn btn-primary" href="https://riekmedia.dev/support/tickets/create" target="_blank">
              <i class="bi bi-ticket"></i> {{ trans('contactform::admin.home.ticket') }}
          </a>
    
          
          <button data-bs-toggle="modal" data-bs-target="#support" class="btn btn-danger fw-bold">{{ trans('contactform::admin.home.support') }} RiekMedia <i class="bi bi-heart-fill"></i></button>
      </td>
      </tr>
  </table>

  </div>
</div>


<div class="card card-body">
<h4><b  class="text-primary">RiekMedia Development Plugins</b></h4>
</div>


<div class="row">
@foreach($plugins as $value)

{{--{{dd($plugins)}}--}}

@if($value->author->name == "RiekMedia")




<div class="col-xl-2 col-lg-3 col-md-6 mb-5">
    <div class="card lift h-100">
        <div class="card-flag card-flag-dark card-flag-top-right card-flag-lg">
        <b>
        @if($value->premium == 1)
            {{$value->price}} / One time
        @else
            Free Download
        @endif
        </b>
        </div>
        <img class="card-img-top" src="https://riekmedia.dev/storage/img/sleader-dark2.png" alt="...">
        <div class="card-body p-3">
            <h3><b><i class="bi bi-plugin"></i> {{$value->name}} Plugin</b></h3>
            <div class="card-title small mb-0">{{$value->short_description}}</div>
            <br>
            <div class="text-xs text-gray-500"><i class="bi bi-cloud-download"></i> <b>{{$value->downloads}}</b> Downloads</div>
            <div class="text-xs text-gray-500"><i class="bi bi-star" style="color:red;"></i> <b>{{$value->likes}}</b> Community Likes</div>
            <hr>
            <div class="text-center">
            @if($value->premium == 1)
                <a class="btn btn-primary" href="{{$value->info_url}}" target="_blank">
                Plugin Details
                </a>
                <a class="btn btn-danger" href="{{$value->info_url}}" target="_blank">
                <i class="bi bi-star-fill"></i> Like
                </a>
            @else
            <a class="btn btn-primary" href="{{$value->info_url}}" target="_blank">
                Plugin Details
                </a> 
                <a class="btn btn-danger" href="{{$value->info_url}}" target="_blank">
                <i class="bi bi-star-fill"></i> Like
                </a>
            @endif
            </div>
        </div>
    </div>
</div>

    @endif
@endforeach
</div>


@endsection

@extends('layouts.app')

@section('title', trans('contactform::messages.title'))

@section('content')





<h1>{{ trans('contactform::messages.title') }}</h1>





<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                
            <form action="{{ route('contactform.contact.store') }}" method="POST" id="captcha-form">
            @csrf
 
            

                <div class="mb-3">
                    <label class="form-label" for="nameInput">{{ trans('contactform::messages.name') }}</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="emailInput">{{ trans('contactform::messages.email') }}</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="subjectInput">{{ trans('contactform::messages.subject') }}</label>
                    <input type="text" class="form-control @error('subject') is-invalid @enderror" name="subject" value="{{ old('subject') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="messageInput">{{ trans('contactform::messages.message') }}</label>
                    <textarea  class="form-control  @error('message') is-invalid @enderror" id="default-editor" name="message" rows="13" required>{{ old('message') }}</textarea>
                </div>

                <div class="mb-3">
                    @include('elements.captcha', ['center' => false])
                </div>

            </div>
        </div>
    </div>
    

    

    <div class="tab-pane fade show active" id="stats-tab-pane" role="tabpanel" aria-labelledby="stats-tab" tabindex="0">
        <div class="pagination-outer">
            <div class="col-lg-12">
              
            </div>
        </div>
    </div>


<br>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
        <button type="submit" class="btn btn-primary">
            <i class="ms-2 bi bi-send-fill"></i> {{ trans('messages.actions.send') }}
        </button>
    </div>
</form>

    {{-- Das Copyright darf nicht entfernt werden --}}
    <div style="text-align:center;"><a href="https://riekmedia.dev/news/300720231239" class="btn btn-gradient btn-hover-icon btn-sm mt-2 mb-2" target="_blank">{{ $copy }}</a></div>
    {{-- Das Copyright darf nicht entfernt werden --}}

</div>





@endsection

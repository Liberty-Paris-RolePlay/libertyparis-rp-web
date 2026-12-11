@extends('admin.layouts.admin')

@section('title', trans('contactform::admin.settings.title'))

@section('content')



<div class="card">
    <div class="card-body">
        <form action="{{ route('contactform.admin.settings.save') }}" method="POST">
            @csrf
            <div class="row g-3">

                <div class="col-md-12 mb-3">
                    <label class="form-label" for="receiver">{{ trans('contactform::admin.settings.receiver') }}</label>
                    <input type="email" class="form-control @error('receiver') is-invalid @enderror" id="receiver" name="receiver" value="{{ old('receiver', $receiver) }}" required>
                    @error('receiver')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                <label class="form-label" for="login">{{ trans('contactform::admin.settings.login') }}</label>
                    <div class="input-group @error('login') has-validation @enderror">
                        <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input @error('login') is-invalid @enderror" id="login" name="login" value="on" {{ ($login == "on") ? "checked" : "" }} >
                        <label class="form-label" for="login">{{ trans('contactform::admin.settings.logintext') }}</label><br>
                        </div>
                        @error('login')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

            </div>
            <br>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> {{ trans('messages.actions.save') }}
            </button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.auth')
@section('title', 'Forgot Password')

@section('content')
<div class="text-center mb-4">
    <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
        style="width:48px;height:48px;background:rgba(26,60,110,.1)">
        <i class="bi bi-shield-lock-fill" style="color:#1a3c6e;font-size:1.3rem"></i>
    </div>
    <h4 class="fw-bold mb-1" style="font-size:1.2rem"> Forgot Password? </h4>
    <p class="text-muted mb-0" style="font-size:.78rem">Enter your email and we'll send you a link to reset your password.</p>
</div>


@if (session('status'))
<div class="alert alert-success small border-0 shadow-sm mb-4" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
</div>
@endif

<form action="{{ route('forget.save') }}" method="POST">
    @csrf
    <div class="mb-4 text-start">
        <label class="form-label small fw-bold text-secondary">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>
            @error('email')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        </div>
    </div>


    <button type="submit" class="btn btn-auth w-100 mb-3">
        <i class="bi bi-box-arrow-in-right me-2"></i>Send Reset Link
    </button>
    <div class="text-center">
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color:#1a3c6e">
            Back to Login
        </a>

    </div>
</form>
@endsection
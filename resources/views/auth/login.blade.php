@extends('layouts.auth')
@section('title', 'Login')

@section('content')

{{-- Header --}}
<div class="text-center mb-4">
  <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
       style="width:48px;height:48px;background:rgba(26,60,110,.1)">
    <i class="bi bi-shield-lock-fill" style="color:#1a3c6e;font-size:1.3rem"></i>
  </div>
  <h4 class="fw-bold mb-1" style="font-size:1.2rem">Welcome Back 👋</h4>
  <p class="text-muted mb-0" style="font-size:.78rem">Sign in to your PeopleCore dashboard</p>
</div>



<form action="{{ route('login') }}" method="POST">
  @csrf

  {{-- Email --}}
  <div class="mb-3">
    <label class="form-label">Email Address</label>
    <div class="input-wrap">
      <i class="bi bi-envelope bi-icon"></i>
      <input type="email" name="email"
             class="form-control @error('email') is-invalid @enderror"
             placeholder="you@company.com"
             value="{{ old('email') }}" required/>
      @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>
  </div>

  {{-- Password --}}
  <div class="mb-2">
    <label class="form-label">Password</label>
    <div class="input-wrap">
      <i class="bi bi-lock bi-icon"></i>
      <input type="password" name="password" id="login-pw"
             class="form-control pe-5 @error('password') is-invalid @enderror"
             placeholder="Enter your password" required/>
      <span class="pw-eye" data-pw-toggle="#login-pw"><i class="bi bi-eye"></i></span>
      @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>
  </div>

  {{-- Forgot password --}}
  <div class="text-end mb-4">
    <a href="{{ route('forgate.password') }}"
       class="text-decoration-none fw-semibold"
       style="font-size:.75rem;color:#1a3c6e">
      Forgot Password?
    </a>
  </div>

  {{-- Submit --}}
  <button type="submit" class="btn btn-auth w-100 mb-3">
    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
  </button>

  {{-- Divider --}}
  <div class="d-flex align-items-center gap-2 mb-3">
    <div style="flex:1;height:1px;background:#e2e8f0"></div>
    <span style="font-size:.7rem;color:#94a3b8;font-weight:600">OR</span>
    <div style="flex:1;height:1px;background:#e2e8f0"></div>
  </div>

  {{-- Register link --}}
  <p class="text-center mb-0" style="font-size:.78rem;color:#64748b">
    New here?
    <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color:#1a3c6e">
      Create an Account
    </a>
  </p>

</form>

@endsection
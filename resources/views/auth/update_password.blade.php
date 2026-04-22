@extends('layouts.auth')
@section('title', 'Reset Password')

@section('content')
{{-- Header --}}
<div class="text-center mb-4">
  <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
       style="width:48px;height:48px;background:rgba(26,60,110,.1)">
    <i class="bi bi-shield-lock-fill" style="color:#1a3c6e;font-size:1.3rem"></i>
  </div>
  <h4 class="fw-bold mb-1" style="font-size:1.2rem">Set New Password</h4>
  <p class="text-muted mb-0" style="font-size:.78rem">Almost done! Create a secure password for your account.</p>
</div>

<form action="{{ route('updatepass.save') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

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

   {{-- Confirm Password --}}
  <div class="mb-4 mt-2">
    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
    <div class="input-wrap">
      <i class="bi bi-lock-fill bi-icon"></i>
      <input type="password" name="password_confirmation" id="reg-pw-c"
             class="form-control pe-5"
             placeholder="Re-enter password"/>
      <span class="pw-eye" data-pw-toggle="#reg-pw-c"><i class="bi bi-eye"></i></span>
    </div>
    <div id="pw-match" style="font-size:.68rem;margin-top:3px"></div>
  </div>

{{-- Submit --}}
  <button type="submit" class="btn btn-auth w-100 mb-3">
    <i class="bi bi-person-check me-2"></i>Update Password
  </button>

    <!-- <div class="mb-3 text-start">
        <label class="form-label small fw-bold text-secondary">Email Address</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $email ?? old('email') }}">
        @error('email')
            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
        @enderror
    </div>

    <div class="mb-3 text-start">
        <label class="form-label small fw-bold text-secondary">New Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 characters" required autofocus>
        @error('password')
            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
        @enderror
    </div>

    <div class="mb-4 text-start">
        <label class="form-label small fw-bold text-secondary">Confirm New Password</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
        Update Password
    </button> -->
</form>
@endsection
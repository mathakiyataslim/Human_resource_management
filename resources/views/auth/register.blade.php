@extends('layouts.auth')
@section('title', 'Register')

@section('content')

{{-- Header --}}
<div class="text-center mb-4">
  <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3"
       style="width:48px;height:48px;background:rgba(26,60,110,.1)">
    <i class="bi bi-person-plus-fill" style="color:#1a3c6e;font-size:1.3rem"></i>
  </div>
  <h4 class="fw-bold mb-1" style="font-size:1.2rem">Join PeopleCore 🎉</h4>
  <p class="text-muted mb-0" style="font-size:.78rem">Create your account in seconds</p>
</div>

<form action="{{ route('register') }}" method="POST">
  @csrf

  {{-- Name row --}}
  <div class="row g-2 mb-3">
    <div class="col-6">
      <label class="form-label">First Name <span class="text-danger">*</span></label>
      <div class="input-wrap">
        <i class="bi bi-person bi-icon"></i>
        <input type="text" name="first_name"
               class="form-control @error('first_name') is-invalid @enderror"
               
               value="{{ old('first_name') }}" required/>
        @error('first_name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>
    <div class="col-6">
      <label class="form-label">Last Name</label>
      <div class="input-wrap">
        <i class="bi bi-person bi-icon"></i>
        <input type="text" name="last_name"
               class="form-control @error('last_name') is-invalid @enderror"
             
               value="{{ old('last_name') }}"/>
        @error('last_name')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
    </div>
  </div>

  {{-- Email --}}
  <div class="mb-3">
    <label class="form-label">Email Address <span class="text-danger">*</span></label>
    <div class="input-wrap">
      <i class="bi bi-envelope bi-icon"></i>
      <input type="email" name="email"
             class="form-control @error('email') is-invalid @enderror"
            
             value="{{ old('email') }}"/>
      @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>
  </div>

  {{-- Password --}}
  <div class="mb-3">
    <label class="form-label">Password <span class="text-danger">*</span></label>
    <div class="input-wrap">
      <i class="bi bi-lock bi-icon"></i>
      <input type="password" name="password" id="reg-pw"
             class="form-control pe-5 @error('password') is-invalid @enderror"
            />
      <span class="pw-eye" data-pw-toggle="#reg-pw"><i class="bi bi-eye"></i></span>
      @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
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
    <i class="bi bi-person-check me-2"></i>Create Account
  </button>

  {{-- Divider --}}
  <div class="d-flex align-items-center gap-2 mb-3">
    <div style="flex:1;height:1px;background:#e2e8f0"></div>
    <span style="font-size:.7rem;color:#94a3b8;font-weight:600">OR</span>
    <div style="flex:1;height:1px;background:#e2e8f0"></div>
  </div>

  {{-- Login link --}}
  <p class="text-center mb-0" style="font-size:.78rem;color:#64748b">
    Already registered?
    <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color:#1a3c6e">
      Sign In
    </a>
  </p>

</form>


@endsection
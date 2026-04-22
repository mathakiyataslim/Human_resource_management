@extends('layouts.app')
@section('title', 'Edit Role')
@section('page_title', 'Edit Role')
@section('content')

{{-- Breadcrumb --}}
<nav class="mb-3">
  <ol class="breadcrumb mb-0" style="font-size:.73rem;">
    <li class="breadcrumb-item">
      <a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('role.index') }}" class="text-decoration-none text-muted">Roles</a>
    </li>
    <li class="breadcrumb-item active fw-semibold" style="color:#12316a;">Edit</li>
  </ol>
</nav>

{{-- Hero --}}
<div class="rounded-3 p-3 p-md-4 mb-4 position-relative overflow-hidden"
     style="background:linear-gradient(135deg,#0a1a3c,#12316a,#1a4d9e);">
  <div class="position-relative" style="z-index:1;">
    <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2">
      <i class="bi bi-shield-plus-fill"></i> Edit New Role
    </h5>
    <p class="mb-0 small" style="color:rgba(255,255,255,.6);">Define a role and assign permissions</p>
  </div>
</div>

<div class="row justify-content-center">
  <div class="col-12 col-lg-9 col-xl-8">

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">

      {{-- Card Header --}}
      <div class="card-header bg-light border-bottom d-flex align-items-center gap-2 py-3">
        <div class="rounded-2 d-flex align-items-center justify-content-center"
             style="width:34px;height:34px;background:linear-gradient(135deg,#eef2fb,#dde8ff);color:#12316a;flex-shrink:0;">
          <i class="bi bi-shield-plus"></i>
        </div>
        <div>
          <div class="fw-bold" style="font-size:.84rem;color:#1e293b;">Role Details</div>
          <div class="text-muted" style="font-size:.68rem;">Enter role name and select permissions</div>
        </div>
      </div>

      <form action="{{ route('role.update',$role->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body p-4">

          {{-- Role Name --}}
          <div class="mb-4">
            <label class="form-label text-uppercase fw-bold text-muted d-flex align-items-center gap-1"
                   style="font-size:.67rem;letter-spacing:.07em;">
              <i class="bi bi-tag-fill text-primary" style="font-size:.72rem;"></i>
              Role Name <span class="text-danger ms-1">*</span>
            </label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name',$role->name) }}"  >
            @error('name')
              <div class="invalid-feedback d-flex align-items-center gap-1">
                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
              </div>
            @enderror
          </div>

          {{-- Permissions --}}
          @if($permissions->count() > 0)
            <hr class="my-3">

            <label class="form-label text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2"
                   style="font-size:.67rem;letter-spacing:.07em;">
              <i class="bi bi-key-fill text-primary" style="font-size:.72rem;"></i>
              Assign Permissions
            </label>

            {{-- Select All / Clear --}}
            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
              <button type="button" class="btn btn-sm btn-outline-primary py-1 px-3"
                      style="font-size:.7rem;border-radius:7px;" onclick="selAll()">
                Select All
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-3"
                      style="font-size:.7rem;border-radius:7px;" onclick="clrAll()">
                Clear All
              </button>
              <span class="ms-auto text-muted" style="font-size:.7rem;">
                <b id="cnt" class="text-dark">0</b> selected
              </span>
            </div>

            {{-- Grid --}}
            <div class="row g-2">
              @foreach($permissions as $perm)

              @php 
              $chk = in_array($perm->name, old('permissions', $rolepermissions));
              @endphp
              <div class="col-6 col-md-4">
                <label class="perm-label w-100 {{ $chk ? 'on' : '' }}">
                  <input type="checkbox"
                         name="permissions[]"
                         value="{{ $perm->name }}"
                         {{ $chk ? 'checked' : '' }}
                         onchange="toggle(this)">
                  <span class="p-box">&#10003;</span>
                  <span class="p-name">{{ $perm->name }}</span>
                </label>
              </div>
              @endforeach
            </div>
          @endif

        </div>

        {{-- Footer --}}
        <div class="card-footer bg-light border-top d-flex align-items-center gap-2 flex-wrap py-3 px-4">
          <button type="submit"
                  class="btn btn-sm fw-bold text-white d-flex align-items-center gap-1"
                  style="background:linear-gradient(135deg,#12316a,#1a4d9e);border:none;border-radius:8px;padding:8px 20px;">
            <i class="bi bi-shield-check"></i> Edit Role
          </button>
          <a href="{{ route('role.index') }}"
             class="btn btn-sm btn-light border d-flex align-items-center gap-1"
             style="border-radius:8px;font-size:.78rem;padding:8px 16px;">
            <i class="bi bi-arrow-left"></i> Back
          </a>
        </div>

      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
  function toggle(input) {
    input.closest('.perm-label').classList.toggle('on', input.checked);
    recount();
  }
  function selAll() {
    document.querySelectorAll('.perm-label input').forEach(i => {
      i.checked = true; i.closest('.perm-label').classList.add('on');
    });
    recount();
  }
  function clrAll() {
    document.querySelectorAll('.perm-label input').forEach(i => {
      i.checked = false; i.closest('.perm-label').classList.remove('on');
    });
    recount();
  }
  function recount() {
    document.getElementById('cnt').textContent =
      document.querySelectorAll('.perm-label input:checked').length;
  }
  recount();
</script>
@endpush

@endsection
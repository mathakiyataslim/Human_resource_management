@extends('layouts.app')
@section('title', 'Mark Attendance')
@section('page_title', 'Mark Attendance')

@push('styles')
<style>
  .hero-att {
    background: linear-gradient(135deg, #0a1a3c, #12316a, #1a4d9e);
    border-radius: 14px; padding: 18px 22px;
    position: relative; overflow: hidden;
  }
  .hero-att::before {
    content: ''; position: absolute;
    width: 180px; height: 180px;
    background: rgba(255,255,255,.05); border-radius: 50%;
    top: -70px; right: -30px;
  }
  .form-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
  .fc-hd {
    background: #f8fafd; padding: 12px 16px;
    border-bottom: 1px solid #f0f4fb;
    display: flex; align-items: center; gap: 10px;
  }
  .fc-ic {
    width: 32px; height: 32px; border-radius: 8px;
    background: linear-gradient(135deg,#eef2fb,#dde8ff);
    display: flex; align-items: center; justify-content: center;
    color: #12316a; flex-shrink: 0;
  }

  .status-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 8px; }
  .status-opt { display: none; }
  .status-lbl {
    border: 1.5px solid #e2e8f0; border-radius: 9px;
    padding: 10px 8px; text-align: center; cursor: pointer;
    transition: .15s; font-size: .74rem; font-weight: 600; color: #374151;
  }
  .status-lbl:hover { border-color: #93c5fd; background: #f0f9ff; }
  .status-opt:checked + .status-lbl { border-color: #3b82f6; background: #eff6ff; color: #1d4ed8; }

  .btn-save {
    background: linear-gradient(135deg,#12316a,#1a4d9e);
    color: #fff; border: none; padding: 9px 22px;
    border-radius: 9px; font-size: .8rem; font-weight: 700;
    display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
  }
  .btn-save:hover { background: linear-gradient(135deg,#0a1a3c,#12316a); }
  @media(max-width:576px){ .status-grid{ grid-template-columns:1fr 1fr; } }
</style>
@endpush

@section('content')

<nav class="mb-3">
  <ol class="breadcrumb mb-0" style="font-size:.73rem;">
    <li class="breadcrumb-item"><a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('attendance.index') }}" class="text-decoration-none text-muted">Attendance</a></li>
    <li class="breadcrumb-item active fw-semibold" style="color:#12316a;">Mark</li>
  </ol>
</nav>

<div class="hero-att mb-4">
  <div class="position-relative" style="z-index:1;">
    <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2">
      <i class="bi bi-calendar-plus-fill"></i> Mark Attendance
    </h5>
    <p class="mb-0" style="font-size:.73rem;color:rgba(255,255,255,.6);">Record today's attendance for an employee</p>
  </div>
</div>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8">
    <div class="form-card">
      <div class="fc-hd">
        <div class="fc-ic"><i class="bi bi-calendar-check"></i></div>
        <div>
          <div class="fw-bold" style="font-size:.84rem;color:#1e293b;">Attendance Details</div>
          <div class="text-muted" style="font-size:.68rem;">Fill in check-in / check-out details</div>
        </div>
      </div>

      <form action="{{ route('attendance.store') }}" method="POST">
        @csrf
        <div class="card-body p-4">

          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label class="form-label fw-semibold text-uppercase text-muted" style="font-size:.65rem;letter-spacing:.06em;">
                Employee <span class="text-danger">*</span>
              </label>
              <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                <option value="">— Select Employee —</option>
                @foreach($users as $user)
                  <option value="{{ $user->id }}" {{ old('user_id')==$user->id ? 'selected' : '' }}>
                    {{ $user->first_name }} {{ $user->last_name }}
                  </option>
                @endforeach
              </select>
              @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
              <label class="form-label fw-semibold text-uppercase text-muted" style="font-size:.65rem;letter-spacing:.06em;">
                Date <span class="text-danger">*</span>
              </label>
              <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                     value="{{ old('date', date('Y-m-d')) }}">
              @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label class="form-label fw-semibold text-uppercase text-muted" style="font-size:.65rem;letter-spacing:.06em;">Check In Time</label>
              <input type="time" name="check_in" class="form-control @error('check_in') is-invalid @enderror"
                     value="{{ old('check_in') }}">
              @error('check_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
              <label class="form-label fw-semibold text-uppercase text-muted" style="font-size:.65rem;letter-spacing:.06em;">Check Out Time</label>
              <input type="time" name="check_out" class="form-control @error('check_out') is-invalid @enderror"
                     value="{{ old('check_out') }}">
              @error('check_out')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>

          {{-- Status --}}
          <div class="mb-3">
            <label class="form-label fw-semibold text-uppercase text-muted d-block mb-2" style="font-size:.65rem;letter-spacing:.06em;">
              Status <span class="text-danger">*</span>
            </label>
            <div class="status-grid">
              @foreach(['Present'=>'✅','Absent'=>'❌','Late'=>'⏰','On Leave'=>'🌴'] as $val => $icon)
              <div>
                <input type="radio" name="status" value="{{ $val }}" id="s_{{ $val }}"
                       class="status-opt" {{ old('status','Present')==$val ? 'checked' : '' }}>
                <label for="s_{{ $val }}" class="status-lbl w-100">
                  <span style="font-size:1.1rem;display:block;margin-bottom:3px;">{{ $icon }}</span>
                  {{ $val }}
                </label>
              </div>
              @endforeach
            </div>
            @error('status')<div class="text-danger mt-1" style="font-size:.72rem;">{{ $message }}</div>@enderror
          </div>
<!-- 
          <div class="mb-3">
            <label class="form-label fw-semibold text-uppercase text-muted" style="font-size:.65rem;letter-spacing:.06em;">Note</label>
            <textarea name="note" class="form-control" rows="3"
                      placeholder="Optional note...">{{ old('note') }}</textarea>
          </div> -->

        </div>

        <div class="card-footer bg-light border-top d-flex align-items-center gap-2 p-3">
          <button type="submit" class="btn-save">
            <i class="bi bi-check-circle-fill"></i> Save Attendance
          </button>
          <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-light border" style="border-radius:8px;font-size:.78rem;padding:8px 16px;">
            <i class="bi bi-arrow-left me-1"></i>Back
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
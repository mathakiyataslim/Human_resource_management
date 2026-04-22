@extends('layouts.app')
@section('title', 'Add Designation')
@section('page_title', 'Add Designation')


@section('content')

{{-- Breadcrumb --}}
<nav class="mb-3" style="font-size:.75rem">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('designation.index') }}" class="text-decoration-none text-muted">Designations</a></li>
    <li class="breadcrumb-item active fw-semibold" style="color:#1a3c6e">Add New</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-12 col-lg-8 col-xl-7 fade-up">
    <div class="bg-white rounded-4 overflow-hidden"
         style="border:1px solid #e2e8f0;box-shadow:0 4px 24px rgba(15,32,68,.10)">

      {{-- Header --}}
      <div class="px-4 py-4 position-relative overflow-hidden"
           style="background:linear-gradient(135deg,#0f2044 0%,#1e4d8c 55%,#2563b0 100%)">
        <div class="position-absolute rounded-circle"
             style="width:180px;height:180px;background:rgba(255,255,255,.05);top:-60px;right:-40px;pointer-events:none"></div>
        <div class="d-flex align-items-center gap-3 position-relative">
          <div class="d-flex align-items-center justify-content-center rounded-3"
               style="width:44px;height:44px;background:rgba(255,255,255,.15)">
            <i class="bi bi-award-fill text-white" style="font-size:1.2rem"></i>
          </div>
          <div>
            <div class="fw-bold text-white" style="font-size:1rem">Add New Designation</div>
            <div style="font-size:.73rem;color:rgba(255,255,255,.6)">Define a job title and link it to a department</div>
          </div>
        </div>
      </div>
     

      <div class="p-4">
        <form action="{{ route('designation.update', $designation->id) }}" method="POST">
          @csrf
          @method('PUT')

          {{-- Basic --}}
          <div class="sec-div">
            <div class="si"><i class="bi bi-info-circle-fill" style="color:#1a3c6e;font-size:.72rem"></i></div>
            <span>Basic Information</span>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-12">
              <label class="form-label">Designation Title <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-award bi-icon"></i>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       
                       value="{{ old('name', $designation->name) }}" />
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
           
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Department <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-diagram-3 bi-icon"></i>
                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror" >
                  <option value="">Select Department…</option>
                  @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ old('department_id', $designation->department_id) == $dept->id ? 'selected' : '' }}>
                      {{ $dept->name }}
                    </option>
                  @endforeach
                </select>
                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Status <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-toggle-on bi-icon"></i>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                  <option value="1"   {{ old('status',$designation->status) == '1'   ? 'selected':'' }}>Active</option>
                  <option value="0" {{ old('status',$designation->status) == '0'          ? 'selected':'' }}>Inactive</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
          </div>

    
          <hr style="border-color:#f1f5fb;margin:0 0 20px">

          <div class="d-flex gap-2">
            <button type="submit"
                    class="btn fw-bold py-2 rounded-3 text-white flex-grow-1"
                    style="background:#1a3c6e;font-size:.85rem">
              <i class="bi bi-check-lg me-1"></i>Create Designation
            </button>
            <a href="{{ route('designation.index') }}"
               class="btn rounded-3 fw-semibold"
               style="background:#f0f4fa;border:1px solid #e2e8f0;color:#64748b;font-size:.82rem;padding:10px 20px">
              Cancel
            </a>
          </div>
        </form>
      </div>

      <div class="px-4 py-3 d-flex align-items-center gap-2"
           style="background:#f8fafd;border-top:1px solid #f1f5fb">
        <i class="bi bi-info-circle text-muted" style="font-size:.8rem"></i>
        <span style="font-size:.7rem;color:#94a3b8">
          Designations are linked to departments. You can assign employees after creation.
        </span>
      </div>
    </div>
  </div>
</div>

@endsection
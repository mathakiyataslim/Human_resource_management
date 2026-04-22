@extends('layouts.app')
@section('title', 'Add Employee')
@section('content')

<nav class="mb-3" style="font-size:.75rem">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('user.index') }}" class="text-decoration-none text-muted">Employees</a></li>
    <li class="breadcrumb-item active fw-semibold" style="color:#1a3c6e">Add New</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-12 col-xl-9 fade-up">
    <div class="bg-white rounded-4 overflow-hidden"
      style="border:1px solid #e2e8f0;box-shadow:0 4px 24px rgba(15,32,68,.10)">

      {{-- Header --}}
      <div class="px-4 py-4 position-relative overflow-hidden"
        style="background:linear-gradient(135deg,#0f2044 0%,#1e4d8c 55%,#2563b0 100%)">
        <div class="position-absolute rounded-circle"
          style="width:220px;height:220px;background:rgba(255,255,255,.05);top:-70px;right:-50px;pointer-events:none"></div>
        <div class="d-flex align-items-center gap-3 position-relative">
          <div class="d-flex align-items-center justify-content-center rounded-3"
            style="width:44px;height:44px;background:rgba(255,255,255,.15)">
            <i class="bi bi-person-plus-fill text-white" style="font-size:1.2rem"></i>
          </div>
          <div>
            <div class="fw-bold text-white" style="font-size:1rem">Add New Employee</div>
            <div style="font-size:.73rem;color:rgba(255,255,255,.6)">Complete all required fields to onboard a team member</div>
          </div>
        </div>
      </div>

      <div class="p-4">
        <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          {{-- Personal Info --}}
          <div class="sec-div">
            <div class="si"><i class="bi bi-person-fill" style="color:#1a3c6e;font-size:.72rem"></i></div>
            <span>Personal Information</span>
          </div>

          <div class="row g-3 mb-3">

            <div class="col-md-12">
              <label class="form-label">Profile</label>
              <div class="input-wrap">
                <i class="bi bi-image bi-icon"></i>
                <input type="file" name="profile"
                  class="form-control @error('profile') is-invalid @enderror"
                  accept="image/*" />
                @error('profile')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">First Name <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-person bi-icon"></i>
                <input type="text" name="first_name"
                  class="form-control @error('first_name') is-invalid @enderror"
                  value="{{ old('first_name') }}" />
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Last Name <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-person bi-icon"></i>
                <input type="text" name="last_name"
                  class="form-control @error('last_name') is-invalid @enderror"
                  value="{{ old('last_name') }}" />
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Email Address <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-envelope bi-icon"></i>
                <input type="email" name="email"
                  class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email') }}" />
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone Number</label>
              <div class="input-wrap">
                <i class="bi bi-telephone bi-icon"></i>
                <input type="tel" name="phone"
                  class="form-control @error('phone') is-invalid @enderror"
                  placeholder="+91 98765 43210" value="{{ old('phone') }}" />
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Password <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-lock bi-icon"></i>
                <input type="password" name="password"
                  class="form-control @error('password') is-invalid @enderror" />
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-lock-fill bi-icon"></i>
                <input type="password" name="password_confirmation"
                  class="form-control @error('password_confirmation') is-invalid @enderror" />
                @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            {{-- Date of Birth, Gender, Marital Status --}}
            <div class="col-lg-4">
              <label class="form-label">Date of Birth</label>
              <div class="input-wrap">
                <i class="bi bi-calendar bi-icon"></i>
                <input type="date" name="dob"
                  class="form-control @error('dob') is-invalid @enderror"
                  value="{{ old('dob') }}" />
                @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-lg-4">
              <label class="form-label">Gender</label>
              <div class="input-wrap">
                <i class="bi bi-gender-ambiguous bi-icon"></i>
                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                  <option value="">Select…</option>
                  <option value="Male" {{ old('gender') == 'Male' ? 'selected':'' }}>Male</option>
                  <option value="Female" {{ old('gender') == 'Female' ? 'selected':'' }}>Female</option>
                  <option value="Other" {{ old('gender') == 'Other' ? 'selected':'' }}>Other</option>
                </select>
                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-lg-4">
              <label class="form-label">Marital Status</label>
              <div class="input-wrap">
                <i class="bi bi-heart bi-icon"></i>
                <select name="marital_status" class="form-select @error('marital_status') is-invalid @enderror">
                  <option value="">Select…</option>
                  <option value="Single" {{ old('marital_status') == 'Single' ? 'selected':'' }}>Single</option>
                  <option value="Married" {{ old('marital_status') == 'Married' ? 'selected':'' }}>Married</option>
                  <option value="Divorced" {{ old('marital_status') == 'Divorced' ? 'selected':'' }}>Divorced</option>
                </select>
                @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-md-12">
              <label class="form-label">Address</label>
              <div class="input-wrap">
                <i class="bi bi-geo-alt bi-icon" style="top:18px;transform:none"></i>
                <textarea name="address" rows="2"
                  class="form-control @error('address') is-invalid @enderror"
                  placeholder="Full residential address"
                  style="padding-left:37px;resize:none">{{ old('address') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

          </div>

          {{-- Employment Info --}}
          <div class="sec-div mt-3">
            <div class="si"><i class="bi bi-briefcase-fill" style="color:#1a3c6e;font-size:.72rem"></i></div>
            <span>Employment Details</span>
          </div>

          <div class="row g-3 mb-3">

            {{-- Department (triggers designation fetch) --}}
            <div class="col-md-4">
              <label class="form-label">Department <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-diagram-3 bi-icon"></i>
                <select name="department_id" id="departmentSelect"
                  class="form-select @error('department_id') is-invalid @enderror">
                  <option value="">Select Department…</option>
                  @foreach($departments as $dept)
                  <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                  </option>
                  @endforeach
                </select>
                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            {{-- Designation (dynamic based on department) --}}
            <div class="col-md-4">
              <label class="form-label">Designation <span class="text-danger">*</span></label>
              <div class="input-wrap position-relative">
                <i class="bi bi-award bi-icon"></i>
                <select name="designation_id" class="form-select @error('designation_id') is-invalid @enderror">
                  <option value="">Select Designation</option>
                  @foreach($designations as $desig)
                  <option value="{{ $desig->id }}"
                    {{ old('designation_id', $user->designation_id ?? '') == $desig->id ? 'selected' : '' }}>
                    {{ $desig->name }}
                  </option>
                  @endforeach
                </select>
                <span class="desig-loading" id="desigSpinner">
                  <span class="spinner-border spinner-border-sm text-primary" style="width:14px;height:14px"></span>
                </span>
                @error('designation_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
             
            </div>

            {{-- Roles (dynamic based on role) --}}
            <div class="col-md-4">
              <label class="form-label">Role <span class="text-danger">*</span></label>
              <div class="input-wrap position-relative">
                <i class="bi bi-award bi-icon"></i>
                <select name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                  <option value="">Select role</option>
                  @foreach($roles as $role)
                  <option value="{{ $role->id }}"
                    {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                    {{ $role->name }}
                  </option>
                  @endforeach
                </select>
                <span class="desig-loading" id="desigSpinner">
                  <span class="spinner-border spinner-border-sm text-primary" style="width:14px;height:14px"></span>
                </span>
                @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
             
            </div>


            <div class="col-md-6">
              <label class="form-label">Join Date <span class="text-danger">*</span></label>
              <div class="input-wrap">
                <i class="bi bi-calendar-event bi-icon"></i>
                <input type="date" name="join_date"
                  class="form-control @error('join_date') is-invalid @enderror"
                  value="{{ old('join_date', date('Y-m-d')) }}" />
                @error('join_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Status</label>
              <div class="input-wrap">
                <i class="bi bi-toggle-on bi-icon"></i>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                  <option value="1" {{ old('status','Active') == 'Active' ? 'selected':'' }}>Active</option>
                  <option value="0" {{ old('status') == 'Inactive' ? 'selected':'' }}>Inactive</option>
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
              <i class="bi bi-person-check me-2"></i>Create Employee
            </button>
            <a href="{{ route('user.index') }}"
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
          Employee will receive login credentials via email once the account is created.
        </span>
      </div>
    </div>
  </div>
</div>

@endsection
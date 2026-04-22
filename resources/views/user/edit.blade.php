@extends('layouts.app')
@section('title', 'edit user')
@section('content')

<nav class="mb-3" style="font-size:.75rem">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('user.index') }}" class="text-decoration-none text-muted">Employees</a></li>
        <li class="breadcrumb-item active fw-semibold" style="color:#1a3c6e">Edit User</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-12 col-xl-9 fade-up">
        <div class="bg-white rounded-4 overflow-hidden"
            style="border:1px solid #e2e8f0;box-shadow:0 4px 24px rgba(15,32,68,.10)">

            <!-- {{-- Header --}} -->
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
                        <div class="fw-bold text-white" style="font-size:1rem">Edit User</div>
                        <div style="font-size:.73rem;color:rgba(255,255,255,.6)">Update user information</div>
                    </div>
                </div>
            </div>


            <div class="p-4">
                <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!-- {{-- Personal Info --}} -->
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
                                    value="{{ old('first_name', $user->first_name) }}" />
                                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="bi bi-person bi-icon"></i>
                                <input type="text" name="last_name"
                                    class="form-control @error('last_name') is-invalid @enderror"
                                    value="{{ old('last_name', $user->last_name) }}" />
                                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="bi bi-envelope bi-icon"></i>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" />
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <div class="input-wrap">
                                <i class="bi bi-telephone bi-icon"></i>
                                <input type="tel" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder=" +91 98765 43210" value="{{ old('phone', $user?->phone ?? '')  }}" />
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Birth</label>
                            <div class="input-wrap">
                                <i class="bi bi-calendar bi-icon"></i>
                                <input type="date" name="dob"
                                    class="form-control @error('dob') is-invalid @enderror"
                                    value="{{ old('dob', $user->dob ?? '') }}" />
                                @error('dob')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <div class="input-wrap">
                                <i class="bi bi-gender-ambiguous bi-icon"></i>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                    <option value="">Select…</option>
                                    <option value="Male" {{old('gender' , $user->employee->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{old('gender', $user->employee->gender ?? '') == 'Female' ? 'selected' : ''}}>Female</option>

                                    <option value="Other" {{old('gender' , $user->employee->other ?? '') == 'Other' ? 'selected' : ''}}>Other</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div> -->
                        <div class="col-md-4">
                            <label class="form-label">Marital Status</label>
                            <div class="input-wrap">
                                <i class="bi bi-heart bi-icon"></i>
                                <select name="marital_status" class="form-select @error('marital_status') is-invalid @enderror">
                                    <option value="">Select…</option>
                                    <option value="Single" {{old('marital_status' , $user?->marital_status ?? '') == "Single" ? "selected" : "" }}>Single</option>
                                    <option value="Married" {{ old('marital_status' , $user?->marital_status ?? '') == "Married" ? "selected" : "" }}>Married</option>
                                    <option value="Divorced" {{ old('marital_status' , $user?->marital_status ?? '') == "Divorced" ? "selected" : "" }}>Divorced</option>
                                </select>
                                @error('marital_status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <div class="input-wrap">
                                <i class="bi bi-geo-alt bi-icon" style="top:18px;transform:none"></i>
                                <textarea name="address" rows="2"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Full residential address"
                                    style="padding-left:37px;resize:none">{{ old('address' , $user?->address ?? '') }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <!-- {{-- Employment Info --}} -->
                    <div class="sec-div mt-3">
                        <div class="si"><i class="bi bi-briefcase-fill" style="color:#1a3c6e;font-size:.72rem"></i></div>
                        <span>Employment Details</span>
                    </div>

                    <div class="row g-3 mb-3">

                        <!-- {{-- Department --}} -->
                        <div class="col-md-4">
                            <label class="form-label">Department <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="bi bi-diagram-3 bi-icon"></i>
                                @if(Auth::user()->hasRole('admin'))
                                <select name="department_id" id="departmentSelect" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">Select Department…</option>
                                    @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id', $user?->department_id) == $dept->id ? "selected" : "" }}>
                                        {{ $dept->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @else

                                <input type="text" class="form-control bg-light" value="{{ $user->department->name ?? 'N/A' }}" readonly>
                                <input type="hidden" name="department_id" value="{{ $user->department_id }}">
                                @endif

                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <!-- {{-- Designation  --}} -->
                        <div class="col-md-4">
                            <label class="form-label">Designation <span class="text-danger">*</span></label>
                            <div class="input-wrap position-relative">
                                <i class="bi bi-award bi-icon"></i>

                                @if(Auth::user()->hasRole('admin'))
                                
                                <select name="designation_id" class="form-select @error('designation_id') is-invalid @enderror">
                                    <option value="">Select Designation</option>
                                    @foreach($designations as $desig)
                                    <option value="{{ $desig->id }}"
                                        {{ old('designation_id', $user?->designation_id ?? '') == $desig->id ? 'selected' : '' }}>
                                        {{ $desig->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <span class="desig-loading" id="desigSpinner">
                                    <span class="spinner-border spinner-border-sm text-primary" style="width:14px;height:14px"></span>
                                </span>
                                @else
                                <input type="text" class="form-control bg-light"
                                    value="{{ $user->designation->name ?? 'N/A' }}" readonly
                                    style="padding-left: 35px;">
                                <input type="hidden" name="designation_id" value="{{ $user->designation_id }}">
                                @endif

                                @error('designation_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <!-- {{-- Roles  --}} -->
                       
                        <div class="col-md-4">
                            <label class="form-label">Role <span class="text-danger">*</span></label>
                            <div class="input-wrap position-relative">
                                <i class="bi bi-award bi-icon"></i>
                                @if(Auth::user()->hasRole('admin'))
                                <select name="role_id" class="form-select @error('role_id') is-invalid @enderror">
                                    <option value="">Select role</option>
                                    @foreach($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ old('role_id', $user->roles->first()?->id ?? '') == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @else
                                <input type="text" class="form-control bg-light" value="{{ $user->roles->first()?->name ?? 'User' }}" readonly style="padding-left: 35px;">
                                <input type="hidden" name="role_id" value="{{ $user->roles->first()?->id }}">
                                @endif
                                @error('role_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- {{-- Joining Date  --}} -->
                        <div class="col-md-6">
                            <label class="form-label">Joining Date <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <i class="bi bi-calendar-event bi-icon"></i>
                                @if(Auth::user()->hasRole('admin'))
                                <input type="date" name="joining_date" class="form-control @error('joining_date') is-invalid @enderror"
                                    value="{{ old('joining_date', $user?->joining_date ?? date('Y-m-d')) }}" />
                                @else
                                <input type="text" class="form-control bg-light" value="{{ \Carbon\Carbon::parse($user->joining_date)->format('d-m-Y') }}" readonly style="padding-left: 35px;">
                                <input type="hidden" name="joining_date" value="{{ $user->joining_date }}">
                                @endif
                                @error('joining_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- {{-- Status --}} -->
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div class="input-wrap">
                                @if(Auth::user()->hasRole('admin'))
                                @php $status = old('status', $user?->status ?? ''); @endphp
                                <select name="status" class="form-select">
                                    <option value="1" {{ $status == 1 ? 'selected':'' }}>Active</option>
                                    <option value="0" {{ $status == 0 ? 'selected':'' }}>Inactive</option>
                                </select>
                                @else
                                <input type="text" class="form-control bg-light" value="{{ $user->status == 1 ? 'Active' : 'Inactive' }}" readonly>
                                <input type="hidden" name="status" value="{{ $user->status }}">
                                @endif
                            </div>
                            @error('status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <hr style="border-color:#f1f5fb;margin:0 0 20px">

                        <div class="d-flex gap-2">
                            <button type="submit"
                                class="btn fw-bold py-2 rounded-3 text-white  flex-grow-1"
                                style="background:#1a3c6e;font-size:.85rem">
                                <i class="bi bi-person-check me-2"></i> Employee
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
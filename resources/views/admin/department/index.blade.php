@extends('layouts.app')
@section('title', 'Departments')
@section('page_title', 'Departments')

@section('content')

{{-- Breadcrumb --}}
<nav class="mb-3" style="font-size:.75rem">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a></li>
    <li class="breadcrumb-item active fw-semibold" style="color:#1a3c6e">Departments</li>
  </ol>
</nav>

{{-- Page Header --}}
<div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4 fade-up">
  <div>
    <h5 class="fw-bold mb-1" style="font-size:1.08rem">All Departments</h5>
    <p class="text-muted mb-0" style="font-size:.75rem">Manage your organisation's departments and teams</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('department.create') }}"
      class="btn btn-sm px-3 rounded-3 fw-semibold text-white"
      style="background:#1a3c6e;font-size:.77rem">
      <i class="bi bi-plus-lg me-1"></i>Add Department
    </a>
  </div>
</div>

{{-- Table Card --}}
<div class="bg-white rounded-4 overflow-hidden fade-up"
  style="border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(15,32,68,.07)">

  {{-- Search Toolbar --}}
{{-- Search Toolbar --}}
<div class="px-4 py-3" style="border-bottom:1px solid #e2e8f0; background:#f9fafb;">
    
    <form action="{{route('department.index')}}" method="get" style="max-width:320px;">
        
        <div class="d-flex align-items-center px-3 py-2 rounded-3"
             style="background:#fff; border:1px solid #e2e8f0; transition:0.3s;">

            <!-- Search Icon -->
            <i class="bi bi-search text-muted me-2" style="font-size:0.9rem;"></i>

            <!-- Input -->
            <input type="text" 
                   id="deptSearch" 
                   name="search" 
                   placeholder="Search departments..." 
                   value="{{request('search')}}"
                   class="border-0 w-100"
                   style="font-size:0.9rem; outline:none; background:transparent;">

        </div>

    </form>

</div>

  <div class="table-responsive">
    <table class="table pc-table align-middle mb-0 w-100" id="deptTable">
      <thead>
        <tr>
          <th style="width:70px">ID</th>
          <th>Department Name</th>
          <th>Status</th>
          <th class="text-end pe-4">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($departments as $dept)
        <tr>
          <td style="font-family:monospace; color:#94a3b8">#{{ $dept->id }}</td>
          <td>
            <div class="d-flex align-items-center gap-3">

              {{-- Icon Circle --}}
              <div class="d-flex align-items-center justify-content-center rounded-circle"
                style="width:40px; height:40px; background:rgba(26,60,110,.1); flex-shrink:0;">
                <i class="bi bi-building" style="color:#1a3c6e; font-size:1rem;"></i>
                
              </div>

              {{-- Designation Name --}}
              <div class="d-flex flex-column">
                <span style="font-size:.85rem; font-weight:600; color:#0f172a;">{{ $dept->name }}</span>
               
              </div>

            </div>
          </td>
          <td>
            @if($dept->status == 1)
            <span class="pc-pill" style="background:rgba(16,185,129,.1);color:#10b981">
              <i class="bi bi-circle-fill" style="font-size:.4rem"></i>Active
            </span>
            @else
            <span class="pc-pill" style="background:rgba(239,68,68,.1);color:#ef4444">
              <i class="bi bi-circle-fill" style="font-size:.4rem"></i>Inactive
            </span>
            @endif
          </td>
          {{-- Actions --}}
          <td class="text-end pe-4">
            <div class="d-flex gap-2 justify-content-end">
              <a href="{{ route('department.edit', $dept->id) }}" class="action-btn" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form action="{{ route('department.destroy', $dept->id) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this department?')">
                @csrf @method('DELETE')
                <button type="submit" class="action-btn delete" title="Delete">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4" class="text-center py-5">
            <p class="text-muted mb-0">No departments found.</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
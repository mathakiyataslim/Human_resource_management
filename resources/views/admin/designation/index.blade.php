@extends('layouts.app')
@section('title', 'Designations')
@section('page_title', 'Designations')
@section('content')

{{-- Breadcrumb --}}
<nav class="mb-3" style="font-size:.75rem">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a></li>
    <li class="breadcrumb-item active fw-semibold" style="color:#1a3c6e">Designations</li>
  </ol>
</nav>

{{-- Page Header --}}
<div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4 fade-up">
  <div>
    <h5 class="fw-bold mb-1" style="font-size:1.08rem">All Designations</h5>
    <p class="text-muted mb-0" style="font-size:.75rem">Manage job titles and designations across your organisation</p>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-sm px-3 rounded-3 fw-semibold"
      style="background:#f0f4fa;border:1px solid #e2e8f0;color:#1a3c6e;font-size:.77rem">
      <i class="bi bi-download me-1"></i>Export
    </button>
    <a href="{{ route('designation.create') }}"
      class="btn btn-sm px-3 rounded-3 fw-semibold text-white"
      style="background:#1a3c6e;font-size:.77rem">
      <i class="bi bi-plus-lg me-1"></i>Add Designation
    </a>
  </div>
</div>

{{-- Table Card --}}
<div class="bg-white rounded-4 overflow-hidden fade-up d2"
  style="border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(15,32,68,.07)">

  {{-- Toolbar --}}
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-3"
    style="border-bottom:1px solid #f1f5fb;background:#fafbfd">
    <!-- searchBar -->
    <form action="{{ route('designation.index') }}" method="GET"
      class="d-flex align-items-center gap-2 rounded-3 px-3 py-2 flex-grow-1"
      style="background:#fff;border:1.5px solid #e2e8f0;max-width:300px">

      <i class="bi bi-search text-muted" style="font-size:.8rem"></i>

      <input type="text" id="desigSearch" name="search"
        placeholder="Search designations…"
        class="border-0 bg-transparent w-100"
        style="font-size:.8rem;outline:none" />

    </form>

  </div>

  {{-- Table --}}
  <div class="table-responsive">
    <table class="table pc-table align-middle mb-0 w-100" id="desigTable">
      <thead>
        <tr>
          <th style="width:50px">#</th>
          <th>Designation</th>
          <th class="d-none d-md-table-cell">Department</th>

          <th class="d-none d-lg-table-cell">Employees</th>
          <th class="d-none d-lg-table-cell">Created</th>
          <th>Status</th>
          <th class="text-end pe-4">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($designations as $desig)
        <tr>
          <td style="font-size:.7rem;color:#94a3b8;font-family:monospace">
            {{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }}
          </td>
          <td>
            <div class="d-flex align-items-center gap-3">

              {{-- Icon Circle --}}
              <div class="d-flex align-items-center justify-content-center rounded-circle"
                style="width:40px; height:40px; background:rgba(26,60,110,.1); flex-shrink:0;">
                <i class="bi bi-award-fill" style="color:#1a3c6e; font-size:1rem;"></i>
              </div>

              {{-- Designation Name --}}
              <div class="d-flex flex-column">
                <span style="font-size:.85rem; font-weight:600; color:#0f172a;">{{ $desig->name }}</span>
                <span style="font-size:.72rem; color:#64748b;">
                  {{ $desig->short_name ?? strtoupper(substr($desig->name,0,3)) }}
                </span>
              </div>

            </div>
          </td>
          <td class="d-none d-md-table-cell">
            <span class="pc-pill" style="background:rgba(26,60,110,.08);color:#1a3c6e">
              <i class="bi bi-building" style="font-size:.6rem"></i>
              {{$desig->department->name}}
            </span>
          </td>

          <td class="d-none d-lg-table-cell">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill"
              style="background:rgba(26,60,110,.08);">

              {{-- Icon --}}
              <i class="bi bi-people-fill" style="font-size:.8rem;color:#1a3c6e;"></i>

              {{-- Count --}}
              <span class="fw-semibold" style="font-size:.8rem;color:#1a3c6e;">
                {{ $desig->employees_count ?? 0 }}
              </span>

              {{-- Text --}}
              <span class="text-muted" style="font-size:.7rem;">
                staff
              </span>

            </div>
          </td>

          <td class="d-none d-lg-table-cell" style="font-size:.78rem;color:#64748b">
            {{ $desig->created_at ? $desig->created_at->format('d M Y') : '—' }}
          </td>

          {{-- Status --}}
          <td class="d-none d-md-table-cell">
            @if($desig->status === 1 )
            <span class="pc-pill status-cell" style="background:rgba(16,185,129,.1);color:#10b981;">
               <i class="bi bi-circle-fill" style="font-size:.4rem"></i> Active
            </span>
            @else
            <span class="pc-pill status-cell" style="background:rgba(239,68,68,.1);color:#ef4444;">
              <i class="bi bi-circle-fill" style="font-size:.4rem"></i> Inactive
            </span>
            @endif
          </td>

          {{-- Edit-Delete --}}
          <td class="text-end pe-4">
            <div class="d-flex gap-1 justify-content-end">
              <a href="{{ route('designation.edit', $desig->id) }}" class="action-btn" title="Edit">
                <i class="bi bi-pencil"></i>

              </a>
              <form action="{{ route('designation.destroy', $desig->id) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this designation?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="action-btn del" title="Delete">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center py-5">
            <div class="d-flex flex-column align-items-center gap-2">
              <div class="d-flex align-items-center justify-content-center rounded-3 mb-1"
                style="width:52px;height:52px;background:#f0f4fa">
                <i class="bi bi-award" style="color:#94a3b8;font-size:1.5rem"></i>
              </div>
              <div class="fw-semibold" style="font-size:.85rem;color:#64748b">No designations found</div>

              <div style="font-size:.75rem;color:#94a3b8">Create your first designation to get started</div>
              <a href="{{ route('designation.create') }}"
                class="btn btn-sm rounded-3 text-white mt-1"
                style="background:#1a3c6e;font-size:.75rem;padding:6px 16px">
                <i class="bi bi-plus me-1"></i>Add Designation
              </a>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Footer --}}
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-3"
    style="border-top:1px solid #f1f5fb">
    <span class="text-muted" style="font-size:.73rem">

    </span>

  </div>
</div>

@endsection
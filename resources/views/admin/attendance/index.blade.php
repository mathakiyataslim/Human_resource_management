@extends('layouts.app')
@section('title', 'Attendance')
@section('page_title', 'Attendance Management')

@push('styles')
<style>
 </style>
@endpush

@section('content')

<nav class="mb-3">
  <ol class="breadcrumb mb-0" style="font-size:.73rem;">
    <li class="breadcrumb-item"><a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a></li>
    <li class="breadcrumb-item active fw-semibold" style="color:#12316a;">Attendance</li>
  </ol>
</nav>

{{-- Hero --}}
<div class="hero-att mb-4">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 position-relative" style="z-index:1;">
    <div>
      <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2">
        <i class="bi bi-calendar-check-fill"></i> Attendance Management
      </h5>
      <p class="mb-0" style="font-size:.73rem;color:rgba(255,255,255,.6);">
        {{ now()->format('l, d F Y') }} · Daily attendance log
      </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
      <a href="{{ route('attendance.create') }}"
         class="btn btn-sm text-white fw-semibold"
         style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:8px;font-size:.74rem;">
        <i class="bi bi-plus-lg me-1"></i>Mark Attendance
      </a>
      <a href="#"
         class="btn btn-sm text-white fw-semibold"
         style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:8px;font-size:.74rem;">
        <i class="bi bi-download me-1"></i>Export CSV
      </a>
    </div>
  </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-ic" style="background:#f0fdf4;">
        <i class="bi bi-check-circle-fill" style="color:#10b981;"></i>
      </div>
      <div>
        <div class="stat-lbl">Present</div>
        <div class="stat-val">{{ $present ?? 213 }}</div>
        <span class="spill" style="background:#d1fae5;color:#065f46;">86%</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-ic" style="background:#fff1f2;">
        <i class="bi bi-x-circle-fill" style="color:#dc2626;"></i>
      </div>
      <div>
        <div class="stat-lbl">Absent</div>
        <div class="stat-val">{{ $absent ?? 17 }}</div>
        <span class="spill" style="background:#fee2e2;color:#991b1b;">7%</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-ic" style="background:#fffbeb;">
        <i class="bi bi-tree-fill" style="color:#f59e0b;"></i>
      </div>
      <div>
        <div class="stat-lbl">On Leave</div>
        <div class="stat-val">{{ $onLeave ?? 18 }}</div>
        <span class="spill" style="background:#fef3c7;color:#92400e;">7%</span>
      </div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="stat-card">
      <div class="stat-ic" style="background:#f0f9ff;">
        <i class="bi bi-clock-fill" style="color:#0ea5e9;"></i>
      </div>
      <div>
        <div class="stat-lbl">Late Arrival</div>
        <div class="stat-val">{{ $late ?? 6 }}</div>
        <span class="spill" style="background:#e0f2fe;color:#0369a1;">2%</span>
      </div>
    </div>
  </div>
</div>

{{-- Filter + Table --}}
<div class="db-card">
 <div class="db-card-hd d-flex justify-content-between align-items-center flex-wrap gap-2">

  <h6 class="mb-0">
    <i class="bi bi-list-check me-1 text-primary"></i>Attendance Log
  </h6>

  <div class="d-flex gap-2 flex-wrap align-items-center">

    <input type="date" 
           class="form-control form-control-sm" 
           style="width:auto; font-size:.75rem;" 
           value="{{ date('Y-m-d') }}">

    <select class="form-select form-select-sm" 
            style="width:auto; font-size:.75rem;">
      <option>All Departments</option>
      <option>Engineering</option>
      <option>HR</option>
      <option>Sales</option>
    </select>

    <select class="form-select form-select-sm" 
            style="width:auto; font-size:.75rem;">
      <option>All Status</option>
      <option>Present</option>
      <option>Absent</option>
      <option>Late</option>
      <option>On Leave</option>
    </select>

  </div>

</div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" style="font-size:.78rem;">
      <thead class="table-light">
        <tr>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">#</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">Employee</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">Department</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">Date</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">Check In</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">Check Out</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">Hours</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.61rem;">Status</th>
          <th class="text-uppercase text-muted fw-semibold text-center" style="font-size:.61rem;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($attendances ?? [] as $att)
        <tr>
          <td class="text-muted fw-semibold" style="font-size:.7rem;">{{ str_pad($loop->iteration,2,'0',STR_PAD_LEFT) }}</td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                   style="width:28px;height:28px;background:#12316a;font-size:.65rem;flex-shrink:0;">
                {{ strtoupper(substr($att->employee->first_name,0,1)) }}
              </div>
              <div>
                <div class="fw-semibold" style="font-size:.78rem;">{{ $att->employee->first_name }} {{ $att->employee->last_name }}</div>
                <div class="text-muted" style="font-size:.65rem;">EMP-{{ str_pad($att->employee->id,4,'0',STR_PAD_LEFT) }}</div>
              </div>
            </div>
          </td>
          <td class="text-muted">{{ $att->employee->department->name ?? '—' }}</td>
          <td>{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</td>
          <td>{{ $att->check_in ? \Carbon\Carbon::parse($att->check_in)->format('h:i A') : '—' }}</td>
          <td>{{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('h:i A') : '—' }}</td>
          <td>
            @if($att->check_in && $att->check_out)
              @php $diff = \Carbon\Carbon::parse($att->check_in)->diff(\Carbon\Carbon::parse($att->check_out)); @endphp
              {{ $diff->h }}h {{ $diff->i }}m
            @else —
            @endif
          </td>
          <td>
            @php
              $colors = ['Present'=>['#d1fae5','#065f46'],'Absent'=>['#fee2e2','#991b1b'],'Late'=>['#fef3c7','#92400e'],'On Leave'=>['#dbeafe','#1e40af']];
              $c = $colors[$att->status] ?? ['#f1f5f9','#64748b'];
            @endphp
            <span style="font-size:.62rem;font-weight:600;padding:2px 9px;border-radius:20px;background:{{ $c[0] }};color:{{ $c[1] }};">
              {{ $att->status }}
            </span>
          </td>
          <td>
            <div class="d-flex align-items-center justify-content-center gap-1">
              <a href="{{ route('attendance.show', $att->id) }}" class="act-btn view" title="View"><i class="bi bi-eye-fill"></i></a>
              <a href="{{ route('attendance.edit', $att->id) }}" class="act-btn edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
              <form action="{{ route('attendance.destroy', $att->id) }}" method="POST" onsubmit="return confirm('Delete this record?')">
                @csrf @method('DELETE')
                <button type="submit" class="act-btn del" title="Delete"><i class="bi bi-trash-fill"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="text-center py-5 text-muted">
            <i class="bi bi-calendar-x d-block mb-2" style="font-size:2rem;"></i>
            <span style="font-size:.82rem;">No attendance records found.</span>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if(isset($attendances) && $attendances->hasPages())
  <div class="px-3 py-2 border-top bg-light d-flex justify-content-between align-items-center flex-wrap gap-2"
       style="font-size:.72rem;color:#94a3b8;">
    <span>Showing {{ $attendances->firstItem() }}–{{ $attendances->lastItem() }} of {{ $attendances->total() }}</span>
    {{ $attendances->links('pagination::bootstrap-5') }}
  </div>
  @endif
</div>

@endsection
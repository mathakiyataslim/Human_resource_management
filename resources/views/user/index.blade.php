@extends('layouts.app')
@section('title', 'PeopleCore — Total Employees')
@section('page_title', 'Employees')


@section('content')

{{-- ── Page Header ─────────────────────────────── --}}
<div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4 fade-up">
  <div>
    <div class="d-flex align-items-center gap-2 mb-1">
      <h5 class="fw-bold mb-0" style="font-size:1.08rem">Total Employees</h5>
      <span class="badge rounded-pill px-3"
        style="background:rgba(26,60,110,.1);color:#1a3c6e;font-size:.72rem;font-weight:700"
        id="total-badge">{{ $totaluser }}</span>
    </div>
    <p class="text-muted mb-0" style="font-size:.75rem">HR system me registered employees ka overview</p>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-sm px-3 rounded-3 fw-semibold"
      style="background:#f0f4fa;border:1px solid #e2e8f0;color:#1a3c6e;font-size:.77rem">
      <i class="bi bi-download me-1"></i>Export
    </button>
    <a href="{{ route('user.create') }}"
      class="btn btn-sm px-3 rounded-3 fw-semibold text-white"
      style="background:#1a3c6e;font-size:.77rem">
      <i class="bi bi-person-plus me-1"></i>Add Employee
    </a>
  </div>
</div>

{{-- ── Stat Cards ───────────────────────────────── --}}
<div class="row g-3 mb-4">

  <div class="col-6 col-lg-3 fade-up d1">
    <div class="bg-white rounded-4 p-3 h-100 position-relative overflow-hidden"
      style="border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(15,32,68,.07)">
      <div class="position-absolute bottom-0 start-0 end-0 stat-accent" style="background:#1a3c6e"></div>
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted fw-semibold text-uppercase" style="font-size:.62rem;letter-spacing:.8px">Total Employees</span>
        <div class="d-flex align-items-center justify-content-center rounded-3"
          style="width:38px;height:38px;background:rgba(26,60,110,.1)">
          <i class="bi bi-people-fill" style="color:#1a3c6e;font-size:1rem"></i>
        </div>
      </div>
      <div class="fw-bold" style="font-size:1.7rem;color:#0f172a;letter-spacing:-.5px" id="cnt-total">{{ $totaluser }}</div>
      <div style="font-size:.68rem;color:#10b981;font-weight:600;margin-top:3px">
        <i class="bi bi-arrow-up-short"></i>+6 this month
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3 fade-up d2">
    <div class="bg-white rounded-4 p-3 h-100 position-relative overflow-hidden"
      style="border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(15,32,68,.07)">
      <div class="position-absolute bottom-0 start-0 end-0 stat-accent" style="background:#10b981"></div>
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted fw-semibold text-uppercase" style="font-size:.62rem;letter-spacing:.8px">Active</span>
        <div class="d-flex align-items-center justify-content-center rounded-3"
          style="width:38px;height:38px;background:rgba(16,185,129,.1)">
          <i class="bi bi-person-check-fill" style="color:#10b981;font-size:1rem"></i>
        </div>
      </div>
      <div class="fw-bold" style="font-size:1.7rem;color:#0f172a;letter-spacing:-.5px"></div>
      <div style="font-size:.68rem;color:#10b981;font-weight:600;margin-top:3px">
        <i class="bi bi-arrow-up-short"></i>93.1% rate
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3 fade-up d3">
    <div class="bg-white rounded-4 p-3 h-100 position-relative overflow-hidden"
      style="border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(15,32,68,.07)">
      <div class="position-absolute bottom-0 start-0 end-0 stat-accent" style="background:#f59e0b"></div>
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted fw-semibold text-uppercase" style="font-size:.62rem;letter-spacing:.8px">On Leave</span>
        <div class="d-flex align-items-center justify-content-center rounded-3"
          style="width:38px;height:38px;background:rgba(245,158,11,.1)">
          <i class="bi bi-calendar-x-fill" style="color:#f59e0b;font-size:1rem"></i>
        </div>
      </div>
      <div class="fw-bold" style="font-size:1.7rem;color:#0f172a;letter-spacing:-.5px">22</div>
      <div style="font-size:.68rem;color:#f59e0b;font-weight:600;margin-top:3px">
        <i class="bi bi-clock"></i> 3 pending approval
      </div>
    </div>
  </div>

  <div class="col-6 col-lg-3 fade-up d4">
    <div class="bg-white rounded-4 p-3 h-100 position-relative overflow-hidden"
      style="border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(15,32,68,.07)">
      <div class="position-absolute bottom-0 start-0 end-0 stat-accent" style="background:#8b5cf6"></div>
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="text-muted fw-semibold text-uppercase" style="font-size:.62rem;letter-spacing:.8px">Departments</span>
        <div class="d-flex align-items-center justify-content-center rounded-3"
          style="width:38px;height:38px;background:rgba(139,92,246,.1)">
          <i class="bi bi-diagram-3-fill" style="color:#8b5cf6;font-size:1rem"></i>
        </div>
      </div>
      <div class="fw-bold" style="font-size:1.7rem;color:#0f172a;letter-spacing:-.5px">{{ $totalDepartment }}</div>
      <div style="font-size:.68rem;color:#8b5cf6;font-weight:600;margin-top:3px">
        <i class="bi bi-arrow-up-short"></i>2 new this quarter
      </div>
    </div>
  </div>

</div>

{{-- ── Employee Table Card ───────────────────────── --}}
<div class="bg-white rounded-4 overflow-hidden fade-up d2"
  style="border:1px solid #e2e8f0;box-shadow:0 2px 12px rgba(15,32,68,.07)">

  {{-- Table Header --}}
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-3"
    style="border-bottom:1px solid #f1f5fb;background:#fafbfd">

    {{-- Search --}}
    <div class="d-flex align-items-center gap-2 rounded-3 px-3 py-2 flex-grow-1"
      style="background:#fff;border:1.5px solid #e2e8f0;max-width:320px">
      <i class="bi bi-search text-muted" style="font-size:.8rem"></i>
      <form action="{{route('user.index')}}" method="get">

          <input type="text" id="customSearch" placeholder="Search employees…"
        class="border-0 bg-transparent w-100" name="search" 
        style="font-size:.8rem;font-family:inherit;outline:none" />
      </form>
    
    </div>

    {{-- Right controls --}}
    <div class="d-flex align-items-center gap-2">
      {{-- Filter dropdown --}}
      <div class="dropdown">
        <button class="btn btn-sm rounded-3 fw-semibold dropdown-toggle"
          style="background:#f0f4fa;border:1px solid #e2e8f0;color:#1a3c6e;font-size:.75rem"
          data-bs-toggle="dropdown">
          <i class="bi bi-funnel me-1"></i>Filter
        </button>
        <ul class="dropdown-menu dropdown-menu-end rounded-3" style="font-size:.8rem;min-width:160px;border:1px solid #e2e8f0;box-shadow:0 4px 20px rgba(15,32,68,.1)">
          <li>
            <h6 class="dropdown-header" style="font-size:.65rem">Status</h6>
          </li>
          <li><a class="dropdown-item rounded-2 mx-1" href="#" style="width:calc(100% - 8px)">All Employees</a></li>
          <li><a class="dropdown-item rounded-2 mx-1" href="#" style="width:calc(100% - 8px)">Active Only</a></li>
          <li><a class="dropdown-item rounded-2 mx-1" href="#" style="width:calc(100% - 8px)">On Leave</a></li>
          <li><a class="dropdown-item rounded-2 mx-1" href="#" style="width:calc(100% - 8px)">Inactive</a></li>
        </ul>
      </div>

      {{-- Column toggle --}}
      <button class="btn btn-sm rounded-3 fw-semibold"
        style="background:#f0f4fa;border:1px solid #e2e8f0;color:#64748b;font-size:.75rem">
        <i class="bi bi-layout-three-columns"></i>
      </button>
    </div>
  </div>

  {{-- Table --}}

<div class="table-responsive">
    <table id="userTable" class="table pc-table align-middle mb-0 w-100">
      <thead>
        <tr>
          <th style="width:50px">#</th>
          <th>Name</th>
          <th>Department</th>
          <th>Designation</th>
          <th>Roles</th>
          <th>Join Date</th>
          <th>Status</th>
          <th class="text-end pe-4">Actions</th>
        </tr>
      </thead>
     
      <tbody>
        @foreach($users as $user)
       
        <tr>
          {{-- Employee ID --}}
          <td style="font-size:.7rem;color:#94a3b8;font-family:monospace">
            EMP{{ str_pad($user->id,3,'0',STR_PAD_LEFT) }}
          </td>

          {{-- Name + Avatar --}}
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="emp-av rounded-circle bg-purple text-white d-flex align-items-center justify-content-center"
                style="width:36px;height:36px;font-size:.85rem;font-weight:600">
                {{ strtoupper(substr($user->first_name ?? 'X',0,1) . substr($user->last_name ?? '',0,1)) }}
              </div>
              <div class="d-none d-md-block">
                <div style="font-size:.82rem;font-weight:600">{{ $user->first_name }} {{ $user->last_name }}</div>
                <div style="font-size:.68rem;color:#64748b">{{ $user->email }}</div>
              </div>
            </div>
          </td>

          {{-- Department --}}
          <td class="d-none d-md-table-cell">
            <span class="pc-pill" style="background:rgba(26,60,110,.08);color:#1a3c6e;font-size:.68rem">
              <i class="bi bi-building" style="font-size:.6rem"></i>
              {{ $user?->department?->name ?? '—' }}
            </span>
          </td>

          {{-- Designation --}}
          <td class="d-none d-lg-table-cell" >
               <span class="pc-pill" style="background:rgba(26,60,110,.08);color:#1a3c6e;font-size:.68rem">
               <i class="bi bi-award-fill" style="color:#1a3c6e; font-size:1rem;"></i>
              {{ $user?->designation?->name ?? '—' }}
            </span>       
          </td>

          {{-- Roles --}}
          <td class="d-none d-lg-table-cell" >
               <span class="pc-pill" style="background:rgba(26,60,110,.08);color:#1a3c6e;font-size:.68rem">
           
            {{ $user->roles->pluck('name')->join(', ') }}
            
            </span>       
          </td>

          {{-- Joining Date --}}
          <td class="d-none d-lg-table-cell text-dark" style="font-size:.78rem;color:#64748b">
            <span class="text-muted">
              {{ $user?->joining_date ? \Carbon\Carbon::parse($user->joining_date)->format('d M Y') : '_' }}
            </span>
          </td>

          {{-- Status --}}
          @php 
          $status = $user?->status ?? 0;
          @endphp
         <td class="d-none d-md-table-cell">
            @if($status === 1 )
            <span class="pc-pill status-cell" style="background:rgba(16,185,129,.1);color:#10b981;">
               <i class="bi bi-circle-fill" style="font-size:.4rem"></i> Active
            </span>
            @else
            <span class="pc-pill status-cell" style="background:rgba(239,68,68,.1);color:#ef4444;">
              <i class="bi bi-circle-fill" style="font-size:.4rem"></i> Inactive
            </span>
            @endif
          </td>

          {{-- Actions --}}
          <td class="text-end pe-4">
            <div class="d-flex gap-1 justify-content-end">
              <a href="{{ route('user.show', $user->id) }}" class="action-btn" title="View Profile">
                <i class="bi bi-eye"></i>
              </a>
              <a href="{{ route('user.edit', $user->id) }}" class="action-btn" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                onsubmit="return confirm('Remove {{ $user->first_name }} {{ $user->last_name }}?')"
                style="display:inline">
                @csrf @method('DELETE')
                <button type="submit" class="action-btn del" title="Delete">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @endforeach
       
      </tbody>
    </table>
  </div>

  @endsection
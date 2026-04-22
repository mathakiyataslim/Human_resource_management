@extends('layouts.app')
@section('title', 'Roles Management')
@section('page_title', 'Roles & Permissions')

@section('content')

{{-- Breadcrumb --}}
<nav class="mb-3">
  <ol class="breadcrumb mb-0" style="font-size:.73rem;">
    <li class="breadcrumb-item">
      <a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a>
    </li>
    <li class="breadcrumb-item active fw-semibold" style="color:#12316a;">Roles</li>
  </ol>
</nav>

{{-- Hero --}}
<div class="rounded-3 p-3 p-md-4 mb-4 position-relative overflow-hidden"
     style="background:linear-gradient(135deg,#0a1a3c,#12316a,#1a4d9e);">
  <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 position-relative" style="z-index:1;">
    <div>
      <h5 class="fw-bold text-white mb-1 d-flex align-items-center gap-2">
        <i class="bi bi-shield-lock-fill"></i> Roles Management
      </h5>
      <p class="mb-0 small" style="color:rgba(255,255,255,.6);">Manage roles and their permissions</p>
    </div>
    <a href="{{ route('role.create') }}"
       class="btn btn-sm text-white fw-semibold d-flex align-items-center gap-1"
       style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:8px;">
      <i class="bi bi-plus-lg"></i> New Role
    </a>
  </div>
</div>

{{-- Card --}}
<div class="card border-0 shadow-sm rounded-3 overflow-hidden">

  {{-- Toolbar --}}
  <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2 py-3">
    <div class="d-flex align-items-center gap-2">
      <i class="bi bi-shield-fill-check text-primary"></i>
      <span class="fw-semibold" style="font-size:.85rem;">All Roles</span>
      <span class="badge rounded-pill" style="background:#eef2fb;color:#12316a;font-size:.65rem;">
        {{ $roles->count() }}
      </span>
    </div>
    <div class="input-group input-group-sm" style="max-width:240px;">
      <span class="input-group-text bg-white border-end-0">
        <i class="bi bi-search text-muted" style="font-size:.75rem;"></i>
      </span>
      <input type="text" id="roleSearch" class="form-control border-start-0 ps-0"
             placeholder="Search roles..." style="font-size:.78rem;">
    </div>
  </div>

  {{-- Table --}}
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0" id="rolesTable">
      <thead class="table-light">
        <tr>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.65rem;width:46px;">#</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.65rem;">Role Name</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.65rem;">Permissions</th>
          <th class="text-uppercase text-muted fw-semibold" style="font-size:.65rem;width:70px;">Users</th>
          <th class="text-uppercase text-muted fw-semibold text-center" style="font-size:.65rem;width:90px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($roles as $role)
        <tr>
          <td class="text-muted fw-semibold" style="font-size:.72rem;">
            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
          </td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <span class="rounded-circle bg-primary" style="width:8px;height:8px;flex-shrink:0;display:inline-block;"></span>
              <span class="fw-semibold" style="font-size:.82rem;">{{ $role->name }}</span>
            </div>
          </td>
          <td>
            @forelse($role->permissions as $perm)
              <span class="perm-pill">{{ $perm->name }}</span>
            @empty
              <span class="text-muted fst-italic" style="font-size:.73rem;">No permissions</span>
            @endforelse
            @if($role->permissions->count() > 4)
              <span class="badge bg-light text-muted" style="font-size:.63rem;">
                +{{ $role->permissions->count() - 4 }}
              </span>
            @endif
          </td>
          <td>
            <span class="fw-semibold" style="font-size:.78rem;">{{  $role->users_count  }}</span>
          </td>
          <td>
            <div class="d-flex align-items-center justify-content-center gap-1">
              <a href="{{ route('role.edit', $role->id) }}" class="act-btn edit" title="Edit">
                <i class="bi bi-pencil-fill"></i>
              </a>
              <form action="{{ route('role.destroy', $role->id) }}" method="POST"
                    onsubmit="return confirm('Delete \'{{ $role->name }}\' role?')">
                @csrf @method('DELETE')
                <button type="submit" class="act-btn del" title="Delete">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center py-5 text-muted">
            <i class="bi bi-shield-x d-block mb-2" style="font-size:2rem;"></i>
            <span style="font-size:.82rem;">No roles yet.
              <a href="{{ route('role.create') }}" class="fw-semibold text-decoration-none" style="color:#12316a;">
                Create the first one
              </a>
            </span>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- Footer --}}
  <div class="card-footer bg-light border-top d-flex justify-content-between align-items-center flex-wrap gap-2"
       style="font-size:.7rem;color:#94a3b8;">
    <span>Showing {{ $roles->count() }} role(s)</span>
    <span>Spatie Laravel Permission</span>
  </div>

</div>

@push('scripts')
<script>
  document.getElementById('roleSearch').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#rolesTable tbody tr').forEach(tr => {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
</script>
@endpush

@endsection
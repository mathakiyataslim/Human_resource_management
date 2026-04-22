@extends('layouts.app')
@section('title', $user->first_name . ' ' . $user->last_name . ' — Profile')


@section('content')

{{-- Breadcrumb --}}
<nav class="mb-3">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item">
      <a href="{{ route('user.dashbord') }}" class="text-decoration-none text-muted">Home</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('user.index') }}" class="text-decoration-none text-muted">Employees</a>
    </li>
    <li class="breadcrumb-item active">
      {{ $user->first_name }} {{ $user->last_name }}
    </li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-12 col-xl-10">

    {{-- ════ HERO SECTION ════ --}}
    <div class="profile-hero">
      <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-end gap-3 position-relative" style="z-index: 1;">

        {{-- Avatar --}}
        <div class="avatar-wrap">
          <div class="avatar-ring">
            @if($user?->profile)
            <img src="{{ asset('storage/' . $user?->profile) }}" alt="{{ $user->first_name }}">
            @else
            {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
            @endif
          </div>
          <div class="status-dot {{ $user?->status === 'Active' ? '' : ($user?->status === 'On Leave' ? 'leave' : 'inactive') }}"></div>
          <a href="{{ route('user.edit', $user->id) }}" class="avatar-edit" title="Edit profile">
            <i class="bi bi-pencil-fill text-white" style="font-size: .55rem;"></i>
          </a>
        </div>

        {{-- Profile Header Info --}}
        <div class="flex-grow-1">
          <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <h1 class="fw-bold text-white mb-0" style="font-size: 1.4rem;">
              {{ $user->first_name }} {{ $user->last_name }}
            </h1>
            @php
            $status = $user?->status ?? 0;
            @endphp
            @if($status)
            <span class="badge-active">Active</span>
            @else
            <span class="badge-inactive">Inactive</span>
            @endif
            @if($user?->department)
            <span class="badge-dept">{{ $user?->department?->name }}</span>
            @endif
          </div>

          <div class="d-flex flex-wrap gap-3 mt-2" style="font-size: .78rem; color: rgba(255,255,255,.7);">
            @if($user?->designation)
            <span><i class="bi bi-award me-1"></i>{{ $user?->designation->name }}</span>
            @endif
            @if($user?->address)
            <span><i class="bi bi-geo-alt me-1"></i>{{ Str::limit($user?->address, 30) }}</span>
            @endif
            @if($user?->joining_date)
            <span>
              <i class="bi bi-calendar-event me-1"></i>
              Joined: {{ \Carbon\Carbon::parse($user?->joining_date)->format('d M Y') }}
            </span>
            @endif
          </div>
        </div>

        {{-- Action buttons --}}
        <div class="d-flex gap-2">
          <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm text-white" style="background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.25); font-size: .75rem; border-radius: 8px;">
            <i class="bi bi-pencil me-1"></i>Edit
          </a>
          <div class="dropdown">
            <button class="btn btn-sm text-white dropdown-toggle" style="background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.25); font-size: .75rem; border-radius: 8px;" data-bs-toggle="dropdown">
              <i class="bi bi-three-dots"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end " style="font-size: .8rem; border-radius: 10px;">
              <li><a class="dropdown-item" href="mailto:{{ $user->email }}" data-bs-toggle="modal" data-bs-target="#emailModal"><i class="bi bi-envelope me-2"></i>Send Email</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li>
                <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Deactivate this employee?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="dropdown-item text-danger"><i class="bi bi-person-x me-2"></i>Deactivate</button>
                </form>
              </li>
            </ul>
          </div>
        </div>

      </div>
      <!-- EMAIL MODAL -->
      <div class="modal fade" id="emailModal" tabindex="-1">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Send Email to {{ $user->name }}</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{route('email.send')}}" method="POST">
              @csrf
              <input type="hidden" name="user_id" value="{{ $user->id }}">
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Email Subject</label>
                  <input type="text" class="form-control" name="subject" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Message</label>
                  <textarea class="form-control" name="mailmessage" rows="5" required></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Send Email</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      {{-- Stat pills --}}
      <div class="d-flex flex-wrap gap-2 mt-4 position-relative" style="z-index: 1;">
        <div class="stat-pill">
          <div class="stat-pill-label">Employee ID</div>
          <div class="stat-pill-value">EMP-{{ str_pad($user?->id, 5, '0', STR_PAD_LEFT) }}</div>
        </div>

        @if($user?->dob)
        <div class="stat-pill">
          <div class="stat-pill-label">Age</div>
          <div class="stat-pill-value">{{ \Carbon\Carbon::parse($user?->dob)->age }} Years</div>
        </div>
        @endif
        <div class="stat-pill">
          <div class="stat-pill-label">Status</div>
          @php
          $status = $user->status ?? 0 ;
          @endphp
          @if($status)
          <div class="stat-pill-value">Active</div>
          @else
          <div class="stat-pill-value">inactive</div>
          @endif
        </div>
      </div>
    </div>
    {{-- ════ /HERO SECTION ════ --}}

    <div class="card-body-wrap">

      {{-- Tab Navigation --}}
      <ul class="nav tab-nav px-3 pt-2 gap-1" id="profileTabs" role="tablist">
        <li class="nav-item">
          <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-overview" role="tab">
            <i class="bi bi-person me-1"></i>Overview
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-employment" role="tab">
            <i class="bi bi-briefcase me-1"></i>Employment
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-activity" role="tab">
            <i class="bi bi-clock-history me-1"></i>Activity
          </button>
        </li>
      </ul>

      <div class="divider"></div>

      <div class="tab-content">

        {{-- ════ OVERVIEW TAB ════ --}}
        <div class="tab-pane fade show active" id="tab-overview" role="tabpanel">
          <div class="section-pad">
            <div class="row g-4">

              {{-- Personal Information --}}
              <div class="col-12 col-lg-7">
                <div class="sec-label">
                  <div class="sec-icon"><i class="bi bi-person-fill"></i></div>
                  Personal Information
                </div>
                <div class="row g-2">
                  <div class="col-sm-6">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-person"></i></div>
                      <div>
                        <div class="fi-label">First Name</div>
                        <div class="fi-val">{{ $user->first_name ?? '—' }}</div>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-person"></i></div>
                      <div>
                        <div class="fi-label">Last Name</div>
                        <div class="fi-val">{{ $user->last_name ?? '—' }}</div>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-envelope"></i></div>
                      <div>
                        <div class="fi-label">Email Address</div>
                        <div class="fi-val">
                          <a href="mailto:{{ $user->email }}" class="text-decoration-none" style="color: #1a3c6e;">
                            {{ $user->email ?? '—' }}
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-telephone"></i></div>
                      <div>
                        <div class="fi-label">Phone Number</div>
                        <div class="fi-val">
                          {{ $user?->phone ?? '—' }}
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-calendar"></i></div>
                      <div>
                        <div class="fi-label">Date of Birth</div>
                        <div class="fi-val">
                          {{ $user?->dob ? \Carbon\Carbon::parse($user?->dob)->format('d M Y') : '—' }}
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- <div class="col-sm-4">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-gender-ambiguous"></i></div>
                      <div>
                        <div class="fi-label">Gender</div>
                        <div class="fi-val">{{ $user?->gender ?? '—' }}</div>
                      </div>
                    </div>
                  </div> -->
                  <div class="col-sm-4">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-heart"></i></div>
                      <div>
                        <div class="fi-label">Marital Status</div>

                        <div class="fi-val">{{ $user?->marital_status ?? '' }}</div>
                      </div>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="info-field">
                      <div class="fi-icon"><i class="bi bi-geo-alt"></i></div>
                      <div>
                        <div class="fi-label">Address</div>
                        <div class="fi-val">

                          {{ $user?->address ?? '—' }}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              {{-- Quick Actions & Activity --}}
              <div class="col-12 col-lg-5">
                <div class="sec-label">
                  <div class="sec-icon"><i class="bi bi-lightning-fill"></i></div>
                  Quick Actions
                </div>
                <div class="d-flex flex-column gap-2 mb-4">
                  <a class="dropdown-item" href="mailto:{{ $user->email }}" data-bs-toggle="modal" data-bs-target="#emailModal"><i class="bi bi-envelope me-2"></i>Send Email</a>

                  <a href="{{ route('user.edit', $user->id) }}" class="quick-action">
                    <i class="bi bi-pencil-square"></i>Edit Profile
                  </a>
                  <a href="{{ route('user.index') }}" class="quick-action">
                    <i class="bi bi-people"></i>All Employees
                  </a>
                  <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Deactivate this employee?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="quick-action danger">
                      <i class="bi bi-person-x"></i>Deactivate Account
                    </button>
                  </form>
                </div>

                {{-- Recent Activity --}}
                <div class="sec-label">
                  <div class="sec-icon"><i class="bi bi-clock-fill"></i></div>
                  Recent Activity
                </div>
                <div class="timeline">
                  <div class="timeline-item">
                    <div class="timeline-dot" style="background: #22c55e;"></div>
                    <div class="timeline-content">
                      <div class="timeline-label">Account Created</div>
                      <div class="timeline-time">
                        {{ $user?->created_at ? $user?->created_at->format('d M Y, h:i A') : '—' }}
                      </div>
                    </div>
                  </div>
                  @if($user?->created_at != $user?->updated_at)
                  <div class="timeline-item">
                    <div class="timeline-dot" style="background: #f59e0b;"></div>
                    <div class="timeline-content">
                      <div class="timeline-label">Last Updated</div>
                      <div class="timeline-time">{{ $user?->updated_at->diffForHumans() }}</div>
                    </div>
                  </div>
                  @endif
                </div>
              </div>

            </div>
          </div>
        </div>
        {{-- ════ /OVERVIEW TAB ════ --}}

        {{-- ════ EMPLOYMENT TAB ════ --}}
        <div class="tab-pane fade" id="tab-employment" role="tabpanel">
          <div class="section-pad">
            <div class="sec-label">
              <div class="sec-icon"><i class="bi bi-briefcase-fill"></i></div>
              Employment Details
            </div>
            <div class="row g-3">
              <div class="col-sm-6 col-md-4">
                <div class="info-field">
                  <div class="fi-icon"><i class="bi bi-diagram-3"></i></div>
                  <div>
                    <div class="fi-label">Department</div>
                    <div class="fi-val">{{ $user?->department->name ?? '—' }}</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-4">
                <div class="info-field">
                  <div class="fi-icon"><i class="bi bi-award"></i></div>
                  <div>
                    <div class="fi-label">Designation</div>
                    <div class="fi-val">{{ $user?->designation->name ?? '—' }}</div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-4">
                <div class="info-field">
                  <div class="fi-icon"><i class="bi bi-calendar-event"></i></div>
                  <div>
                    <div class="fi-label">Joining Date</div>
                    <div class="fi-val">
                      {{ $user?->joining_date ? \Carbon\Carbon::parse($user?->joining_date)->format('d M Y') : '—' }}
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-4">
                <div class="info-field">
                  <div class="fi-icon"><i class="bi bi-toggle-on"></i></div>
                  <div>
                    <div class="fi-label">Status</div>
                    <div class="fi-val">
                      @php
                      $satus = $user?->status ?? 0 ;
                      @endphp
                      @if($satus === 1)
                      <span class="badge-active">Active</span>
                      @else
                      <span class="badge-inactive">Inactive</span>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-4">
                <div class="info-field">
                  <div class="fi-icon"><i class="bi bi-hash"></i></div>
                  <div>
                    <div class="fi-label">Employee ID</div>
                    <div class="fi-val">EMP-{{ str_pad($user?->id, 5, '0', STR_PAD_LEFT) }}</div>
                  </div>
                </div>
              </div>
              @if($user?->joining_date)
              <div class="col-sm-6 col-md-4">
                <div class="info-field">
                  <div class="fi-icon"><i class="bi bi-hourglass-split"></i></div>
                  <div>
                    <div class="fi-label">Experience</div>
                    <div class="fi-val">
                      {{ \Carbon\Carbon::parse($user?->joining_date)->diff(\Carbon\Carbon::now())->y }} Yr(s) {{ \Carbon\Carbon::parse($user?->joining_date)->diff(\Carbon\Carbon::now())->m }} Mo
                    </div>
                  </div>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
        {{-- ════ /EMPLOYMENT TAB ════ --}}

        {{-- ════ ACTIVITY TAB ════ --}}
        <div class="tab-pane fade" id="tab-activity" role="tabpanel">
          <div class="section-pad">
            <div class="sec-label">
              <div class="sec-icon"><i class="bi bi-clock-history"></i></div>
              Activity Timeline
            </div>
            <div class="timeline">
              <div class="timeline-item">
                <div class="timeline-dot" style="background: #22c55e;"></div>
                <div class="timeline-content">
                  <div class="timeline-label">Account Created</div>
                  <div class="timeline-time">
                    {{ $user?->created_at ? $user?->created_at->format('d M Y, h:i A') : '—' }}
                  </div>
                </div>
              </div>
              @if($user?->created_at != $user?->updated_at)
              <div class="timeline-item">
                <div class="timeline-dot" style="background: #f59e0b;"></div>
                <div class="timeline-content">
                  <div class="timeline-label">Profile Last Updated</div>
                  <div class="timeline-time">
                    {{ $user?->updated_at ? $user?->updated_at->format('d M Y, h:i A') : '—' }}
                  </div>
                </div>
              </div>
              @endif
              @if($user?->joining_date)
              <div class="timeline-item">
                <div class="timeline-dot" style="background: #1a3c6e;"></div>
                <div class="timeline-content">
                  <div class="timeline-label">Officially Joined</div>
                  <div class="timeline-time">
                    {{ \Carbon\Carbon::parse($user?->joining_date)->format('d M Y') }}
                  </div>
                </div>
              </div>
              @endif
            </div>
          </div>
        </div>
        {{-- ════ /ACTIVITY TAB ════ --}}

      </div>

      {{-- Footer Bar --}}
      <div class="footer-bar">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-info-circle text-muted" style="font-size: .8rem;"></i>
          <span style="font-size: .68rem; color: #94a3b8;">
            Employee ID: EMP-{{ str_pad($user?->id, 5, '0', STR_PAD_LEFT) }} &nbsp;·&nbsp;
            Created: {{ $user?->created_at ? $user?->created_at->format('d M Y') : '—' }}
          </span>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('user.edit', $user->id) }}" class="btn-primary-sm">
            <i class="bi bi-pencil"></i>Edit
          </a>
          <a href="{{ route('user.index') }}" class="btn-secondary-sm">
            Back
          </a>
        </div>
      </div>

    </div>

  </div>
</div>

@endsection
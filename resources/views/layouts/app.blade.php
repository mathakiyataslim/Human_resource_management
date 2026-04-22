<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'PeopleCore HRMS')</title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <!-- Google Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css" />
  <!-- App CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

 
  @stack('styles')
</head>

<body>

  {{-- ── Overlay ──────────────────────────────────── --}}
  <div id="sidebar-overlay" onclick="pcToggleSidebar()"></div>

  {{-- ── SIDEBAR ──────────────────────────────────── --}}
  <nav id="sidebar">

    {{-- Logo --}}
    <div class="sidebar-logo p-3 d-flex align-items-center gap-2">
      <div class="d-flex align-items-center justify-content-center rounded-3 text-white"
        style="width:38px;height:38px;background:linear-gradient(135deg,#2563b0,var(--pc-accent));font-size:1.1rem;flex-shrink:0">
        <i class="bi bi-people-fill"></i>
      </div>
      <div>
        <div class="brand-text">People<span>Core</span></div>
        <div style="font-size:.62rem;color:var(--pc-sidebar-txt);letter-spacing:1.2px;text-transform:uppercase">HRMS Platform</div>
      </div>
      <span class="badge ms-auto" style="background:rgba(245,158,11,.2);color:var(--pc-accent);font-size:.58rem">v3.4</span>
    </div>

    {{-- Nav --}}
    <div class="flex-grow-1 overflow-auto py-2">

      <div class="nav-section">Main Menu</div>

      
      <a href="{{ route('user.dashbord') }}"
        class="nav-link {{ request()->routeIs('user.dashbord') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill me-2"></i>Dashboard
      </a>
       
      @can('user.index')
       <a href="{{ route('user.index') }}"
        class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
        <i class="bi bi-people me-2"></i>Employee
        <span class="badge ms-auto" style="background:rgba(16,185,129,.2);color:#10b981;font-size:.6rem">248</span>
      </a>
      @endcan

     @can('department.index')
    <a href="{{route('department.index')}}"
      class="nav-link {{ request()->routeIs('department.*') ? 'active' : '' }}">
      <i class="bi bi-diagram-3 me-2"></i>Departments
      <span class="badge ms-auto" style="background:rgba(139,92,246,.2);color:#8b5cf6;font-size:.6rem">
        
      </span>
    </a>
    @endcan
      @can('designation.index')
      <a href="{{route('designation.index')}}"
      class="nav-link {{ request()->routeIs('designation.*') ? 'active' : '' }}">
      <i class="bi bi-award"></i>Designations
      <span class="badge ms-auto" style="background:rgba(139,92,246,.2);color:#8b5cf6;font-size:.6rem">
        
      </span>
    </a>
    @endcan
  
      
      <a href="{{route('attendance.index')}}" class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check me-2"></i>Attendance
      </a>

      <a href="{{route('leave.index')}}" class="nav-link {{ request()->routeIs('leave.*') ? 'active' : '' }}">
        <i class="bi bi-tree me-2"></i>Leave Management
        <span class="badge ms-auto" style="background:rgba(245,158,11,.2);color:#d97706;font-size:.6rem">3</span>
      </a>

      <a href="#" class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
        <i class="bi bi-currency-rupee me-2"></i>Payroll
      </a>

      <a href="#" class="nav-link {{ request()->routeIs('performance.*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line me-2"></i>Performance
      </a>

      <div class="nav-section mt-2">Hiring</div>

      <a href="#" class="nav-link">
        <i class="bi bi-bullseye me-2"></i>Recruitment
        <span class="badge ms-auto" style="background:rgba(59,130,246,.2);color:#3b82f6;font-size:.6rem">5</span>
      </a>

      <a href="#" class="nav-link"><i class="bi bi-clipboard-check me-2"></i>Onboarding</a>

      <div class="nav-section mt-2">System</div>

      <a href="#" class="nav-link"><i class="bi bi-file-earmark-bar-graph me-2"></i>Reports</a>
      @can('role.index')
      <a href="{{route('role.index')}}" class="nav-link"><i class="bi bi-shield-lock me-2"></i>Roles & Permissions</a>
      @endcan
      <a href="#" class="nav-link"><i class="bi bi-gear me-2"></i>Settings</a>

    </div>

    {{-- User --}}
    <div class="sidebar-user p-3 d-flex align-items-center gap-2">
      <div class="emp-av">
        <a href="{{ route('user.show', Auth::user()->id) }}" class="text-white text-decoration-none">
          {{ strtoupper(substr(Auth::user()->first_name, 0, 2)) }}
        </a>
      </div>
      <div class="overflow-hidden">
        <div class="u-name text-truncate">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</div>
        <div class="u-role">HR Manager</div>
      </div>
      <div class="ms-auto dropdown">
        <button class="btn btn-light btn-sm p-1 rounded-2" data-bs-toggle="dropdown">
          <i class="bi bi-three-dots-vertical"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item small" href="{{route('user.show', Auth::user()->id)}}">
              <i class="bi bi-person me-2 text-primary"></i>My Profile
            </a>
          </li>
          <li>
            <hr class="dropdown-divider my-1">
          </li>
          <li>
            <a class="dropdown-item small text-danger" href="{{ route('logout') }}">
              <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
          </li>
        </ul>
      </div>
    </div>

  </nav>
  {{-- ── /SIDEBAR ─────────────────────────────────── --}}


  {{-- ── MAIN ─────────────────────────────────────── --}}
  <div id="main">

    {{-- ── TOPBAR ────────────────────────────────────── --}}
    <nav id="topbar" class="px-3 px-lg-4 d-flex align-items-center gap-2">

      {{-- Hamburger --}}
      <button class="topbar-btn border-0 d-lg-none me-1" onclick="pcToggleSidebar()">
        <i class="bi bi-list fs-5"></i>
      </button>

      {{-- Page title --}}
      <div class="me-auto">
        <div class="page-title">@yield('page_title', 'Dashboard')</div>
        <div class="page-date">{{ now()->format('l, d F Y') }}</div>
      </div>

      {{-- Actions --}}
      <div class="d-flex align-items-center gap-2">

        {{-- Search (hidden on mobile) --}}
        <div class="d-none d-md-flex align-items-center gap-2 rounded-3 px-3 py-1"
          style="background:var(--pc-body-bg);border:1px solid var(--pc-border);max-width:240px">
          <i class="bi bi-search text-muted" style="font-size:.8rem"></i>
          <input type="text" class="border-0 bg-transparent outline-0 w-100"
            style="font-size:.78rem;outline:none;font-family:inherit" placeholder="Search…" />
        </div>

        {{-- Notification bell --}}
        <div class="topbar-btn position-relative">
          <i class="bi bi-bell" style="font-size:.9rem"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
            style="font-size:.45rem;padding:3px 5px">3</span>
        </div>

        {{-- Avatar --}}
        <div class="emp-av" style="cursor:pointer">
          <a href="{{ route('user.show', Auth::user()->id) }}" class="text-white text-decoration-none">
            {{ strtoupper(substr(Auth::user()->first_name, 0, 2)) }}
          </a>
        </div>

      </div>
    </nav>


    <div class="main-content container-fluid py-4 px-3 px-lg-4">

      {{-- Flash messages --}}
      @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:.6rem"></button>
      </div>
      @endif

      @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:.6rem"></button>
      </div>
      @endif

      @yield('content')

    </div>

    <footer class="border-top py-3 px-4 d-flex justify-content-between align-items-center bg-white mt-auto"
      style="color:#94a3b8;font-size:.73rem">
      <span>© 2026 <strong style="color:#0f172a">PeopleCore</strong> HRMS · All rights reserved</span>
      <span>v3.4.1 · Laravel Edition</span>
    </footer>

  </div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>
  
  <script src="{{ asset('js/script.js') }}"></script>

  <script>
    function pcToggleSidebar() {
      document.getElementById('sidebar').classList.toggle('open');
      document.getElementById('sidebar-overlay').classList.toggle('show');
    }

    // Auto-dismiss success alert
    setTimeout(() => {
      const el = document.getElementById('success');
      if (el) bootstrap.Alert.getOrCreateInstance(el).close();
    }, 4000);
  </script>

  @stack('scripts')
</body>

</html>
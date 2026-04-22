<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title') | PeopleCore HRMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: #f0f4fa;
      /* min-height: 100vh; */
      margin: 0;
    }

    /* ── Left Panel ──────────────────────────── */
    .auth-left {
      background: linear-gradient(150deg, #0f2044 0%, #1e4d8c 55%, #2563b0 100%);
      min-height: 100vh;
      position: relative;
      overflow: hidden;
    }
    .auth-left::before {
      content: '';
      position: absolute;
      width: 340px; height: 340px;
      border-radius: 50%;
      background: rgba(255,255,255,.05);
      top: -80px; right: -80px;
      pointer-events: none;
    }
    .auth-left::after {
      content: '';
      position: absolute;
      width: 200px; height: 200px;
      border-radius: 50%;
      background: rgba(245,158,11,.1);
      bottom: 60px; left: -60px;
      pointer-events: none;
    }

    .stat-glass {
      background: rgba(255,255,255,.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,.18);
      border-radius: 14px;
    }

    /* ── Auth Card ───────────────────────────── */
    .auth-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 40px rgba(15,32,68,.12);
      width: 100%;
      max-width: 460px;
      padding: 2.2rem 2.4rem;
      margin: 0;
    }

    /* ── Form Controls ───────────────────────── */
    .form-control, .form-select {
      border-radius: 10px;
      border: 1.5px solid #e2e8f0;
      font-size: .84rem;
      padding: 10px 14px;
      font-family: inherit;
      transition: border-color .18s, box-shadow .18s;
    }
    .form-control:focus, .form-select:focus {
      border-color: #1a3c6e;
      box-shadow: 0 0 0 3px rgba(26,60,110,.1);
    }
    .form-control.is-invalid { border-color: #ef4444; box-shadow: none; }
    .form-control.is-invalid:focus { box-shadow: 0 0 0 3px rgba(239,68,68,.1); }
    .form-label { font-size: .73rem; font-weight: 700; color: #374151; margin-bottom: 5px; }
    .invalid-feedback { font-size: .71rem; }

    .input-wrap { position: relative; }
    .input-wrap .bi-icon {
      position: absolute; left: 13px; top: 50%;
      transform: translateY(-50%);
      color: #94a3b8; font-size: .9rem; pointer-events: none;
    }
    .input-wrap .form-control { padding-left: 37px; }
    .pw-eye {
      position: absolute; right: 12px; top: 50%;
      transform: translateY(-50%);
      color: #94a3b8; cursor: pointer; font-size: .9rem;
      transition: color .15s;
    }
    .pw-eye:hover { color: #1a3c6e; }

    /* ── Submit Button ───────────────────────── */
    .btn-auth {
      background: linear-gradient(135deg, #0f2044, #2563b0);
      color: #fff;
      border: none;
      border-radius: 11px;
      font-size: .86rem;
      font-weight: 700;
      padding: 11px;
      letter-spacing: .2px;
      transition: opacity .18s, transform .18s;
    }
    .btn-auth:hover { opacity: .92; transform: translateY(-1px); color: #fff; }

    .alert { font-size: .8rem; border-radius: 10px; }

    @media (max-width: 991.98px) {
      .auth-left { display: none !important; }
      body { background: #f0f4fa; }
      .auth-card { box-shadow: 0 4px 20px rgba(15,32,68,.09); }
    }
  </style>
</head>
<body>

<div class="container-fluid p-0" style="min-height:100vh;" >
  <div class="row g-0" style="min-height: 100vh;">

    {{-- ── Left Panel ──────────────────────── --}}
    <div class="col-lg-5 auth-left d-none d-lg-flex flex-column justify-content-between p-5">

      {{-- Brand --}}
      <div class="position-relative">
        <div class="d-flex align-items-center gap-2 mb-5">
          <div class="d-flex align-items-center justify-content-center rounded-3"
               style="width:42px;height:42px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25)">
            <i class="bi bi-people-fill text-white fs-5"></i>
          </div>
          <div>
            <span class="fw-bold text-white" style="font-size:1.05rem">People<span style="color:#fde68a">Core</span></span>
            <div style="font-size:.62rem;color:rgba(255,255,255,.5);letter-spacing:1.2px;text-transform:uppercase">HRMS Platform</div>
          </div>
        </div>

        <h2 class="fw-bold text-white mb-3" style="font-size:1.8rem;line-height:1.3">
          Empower Your<br>HR Team 🚀
        </h2>
        <p style="font-size:.88rem;color:rgba(255,255,255,.65);line-height:1.7;max-width:320px">
          Streamline payroll, attendance, and recruitment all in one secure platform.
        </p>

        {{-- Feature list --}}
        <div class="d-flex flex-column gap-2 mt-4">
          @php
          $features = [
            ['icon'=>'bi-check-circle-fill','text'=>'Automated Payroll Processing'],
            ['icon'=>'bi-check-circle-fill','text'=>'Real-time Attendance Tracking'],
            ['icon'=>'bi-check-circle-fill','text'=>'Leave & Recruitment Management'],
          ];
          @endphp
          @foreach($features as $f)
          <div class="d-flex align-items-center gap-2">
            <i class="bi {{ $f['icon'] }}" style="color:#fde68a;font-size:.85rem"></i>
            <span style="font-size:.82rem;color:rgba(255,255,255,.75)">{{ $f['text'] }}</span>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Stats --}}
      <div class="position-relative">
        <p style="font-size:.67rem;color:rgba(255,255,255,.3);margin-top:14px;text-align:center">
          © 2026 PeopleCore HRMS · All rights reserved
        </p>
      </div>

    </div>

    {{-- ── Right Panel ──────────────────────── --}}
    <div class="col-lg-7 d-flex align-items-center justify-content-center p-4" >
      <div class="auth-card">

        {{-- Flash messages --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="bi bi-check-circle-fill"></i>
          <div>{{ session('success') }}</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:.6rem"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <div>{{ session('error') }}</div>
          <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:.6rem"></button>
        </div>
        @endif

        @yield('content')

      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
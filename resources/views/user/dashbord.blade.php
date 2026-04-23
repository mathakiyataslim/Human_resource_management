@extends('layouts.app')
@section('title', 'My Dashboard')
@section('page_title', 'My Dashboard')

@section('content')

{{-- ══ HERO ══ --}}
<div class="hero-user mb-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index:1;">

    {{-- LEFT: USER INFO --}}
    <div class="d-flex align-items-start gap-3">
      <div class="u-av">
        {{ strtoupper(substr(Auth::user()->first_name,0,1)) }}{{ strtoupper(substr(Auth::user()->last_name,0,1)) }}
      </div>

      <div>
        <p class="mb-1" style="font-size:.65rem;color:rgba(255,255,255,.5);letter-spacing:.4px;">
          {{ now()->hour < 12 ? '🌅 Good Morning' : (now()->hour < 17 ? '☀️ Good Afternoon' : '🌙 Good Evening') }}
        </p>

        <h5 class="fw-bold text-white mb-1" style="font-size:1.15rem;">
          {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
        </h5>

        <div class="d-flex flex-wrap gap-2 mb-2">
          <span style="font-size:.65rem;color:rgba(255,255,255,.55);">
            <i class="bi bi-award me-1"></i>{{ $user->designation->name ?? 'Employee' }}
          </span>

          <span style="font-size:.65rem;color:rgba(255,255,255,.55);">
            <i class="bi bi-diagram-3 me-1"></i>{{ $user->department->name ?? '—' }}
          </span>
        </div>
      </div>
    </div>

    {{-- RIGHT: ATTENDANCE CARD --}}
    @php
       $work = 0;

       if($todayAttendance && $todayAttendance->check_in){
          $checkIn = \Carbon\Carbon::parse($todayAttendance->check_in);

          if($todayAttendance->check_out){
            $checkout = \Carbon\Carbon::parse($todayAttendance->check_out);
          }
          else{
            $checkout = now();
          }
       }
       $totalwork = $checkIn->diffInMinutes($checkout);
       $hours = floor($totalwork / 60);
       $minutes = $totalwork % 60;
    @endphp

    <div class="clock-card">

      {{-- DATE --}}
      <div style="font-size:.6rem;color:rgba(255,255,255,.4);margin-bottom:4px;">
        {{ now()->format('l, d F Y') }}
      </div>

      {{-- STATUS + LIVE --}}
      <div class="d-flex justify-content-between align-items-center mb-2">
        
        <span class="badge
          @if($todayAttendance && $todayAttendance->status == 'present') bg-success
          @elseif($todayAttendance && $todayAttendance->status == 'late') bg-warning text-dark
          @elseif($todayAttendance && $todayAttendance->status == 'half_day') bg-info text-dark
          @else bg-secondary
          @endif">
          {{ ucfirst($todayAttendance->status ?? 'Not Started') }}
        </span>

        <div class="work-timer">
          <span class="w-pulse"></span> Live
        </div>
      </div>

      {{-- CURRENT WORK --}}
      <div class="clock-val text-center">
        {{ $hours }}h {{ $minutes }}m
      </div>

      {{-- PROGRESS BAR (8h target) --}}
      @php
        $progress = min(($totalwork / 480) * 100, 100);
      @endphp

      <div class="att-hero-bar">
        <div class="att-hero-fill" style="width: {{ $progress }}%"></div>
      </div>

      <div style="font-size:.6rem;color:rgba(255,255,255,.5);text-align:center;margin-bottom:8px;">
        {{ round($progress) }}% of 8h goal
      </div>

      {{-- BUTTONS --}}
      @if(!$todayAttendance)
        <form action="{{route('Check_in.save')}}" method="POST">
          @csrf
          <button type="submit" class="btn-ci">
            <i class="bi bi-box-arrow-in-right"></i> Clock In
          </button>
        </form>
        <div class="ci-sub">Not clocked in</div>

      @elseif(!$todayAttendance->check_out)
        <form action="{{route('check_out.save')}}" method="POST">
          @csrf
          <button type="submit" class="btn-co">
            <i class="bi bi-box-arrow-right"></i> Clock Out
          </button>
        </form>

        <div class="ci-sub">
          In: <b>{{ \Carbon\Carbon::parse($todayAttendance->check_in)->format('h:i A') }}</b>
        </div>

      @else
        <div class="btn-done">
          <i class="bi bi-check-circle-fill me-1"></i> Day Complete
        </div>

        <div class="ci-sub">
          Total:
          <b>{{ floor($todayAttendance->total_minutes / 60) }}h {{ $todayAttendance->total_minutes % 60 }}m</b>
        </div>
      @endif

    </div>

  </div>
</div>
{{-- ══ MID ROW ══ --}}
<div class="row g-3 mb-3">

  {{-- Calendar --}}
  <div class="col-12 col-lg-8">
    <div class="db-card h-100">
      <div class="db-card-hd">
        <h6><i class="bi bi-calendar3 me-1 text-primary"></i>{{ now()->format('F Y') }} Attendance</h6>
        <span style="font-size:.62rem;color:#94a3b8;">

        </span>
      </div>
      <div class="p-3">
        <div class="d-flex flex-wrap gap-1 mb-3">
          @php
          $attMap = collect($monthAttendance ?? [])->keyBy(fn($a) => \Carbon\Carbon::parse($a->date)->day);
          @endphp
          @for($d = 1; $d <= now()->daysInMonth; $d++)
            @php
            if ($d > now()->day) {
            $bg = '#f1f5f9'; $tc = '#cbd5e1'; $op = '.5';
            } else {
            $rec = $attMap->get($d);
            $op = '1';
            if (!$rec) { $bg = '#fee2e2'; $tc = '#991b1b'; }
            else { $bg = match($rec->status) { 'Present'=>'#22c55e','Absent'=>'#ef4444','Late'=>'#f59e0b','On Leave'=>'#3b82f6',default=>'#e2e8f0' }; $tc = '#fff'; }
            }
            @endphp
            <div class="cal-day" title="Day {{ $d }}{{ isset($rec) && $rec ? ' · '.$rec->status : '' }}"
              style="background:{{ $bg }};color:{{ $tc }};opacity:{{ $op }};">
              {{ $d }}
            </div>
            @endfor
        </div>
        <div class="d-flex gap-3 flex-wrap" style="font-size:.62rem;color:#64748b;">
          @foreach(['#22c55e'=>'Present','#ef4444'=>'Absent','#f59e0b'=>'Late','#3b82f6'=>'Leave','#f1f5f9'=>'Upcoming'] as $c => $l)
          <span>
            <span style="display:inline-block;width:9px;height:9px;border-radius:2px;background:{{ $c }};margin-right:3px;vertical-align:middle;"></span>{{ $l }}
          </span>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  {{-- Quick Actions --}}
  <div class="col-12 col-lg-4">
    <div class="db-card h-100">
      <div class="db-card-hd">
        <h6><i class="bi bi-lightning-fill me-1" style="color:#f59e0b;"></i>Quick Actions</h6>
      </div>
      <div class="p-3 d-flex flex-column gap-2">
        <a href="" class="leave-cta">
          <i class="bi bi-tree-fill d-block mb-1" style="color:#10b981;font-size:1.1rem;"></i>
          <div class="fw-bold" style="font-size:.76rem;color:#065f46;">Apply for Leave</div>
          <div class="text-muted" style="font-size:.62rem;">{{ $leaveBalance ?? 12 }} days remaining</div>
        </a>
        @php
        $qaLinks = [
        ['href'=>'','bg'=>'#eff6ff','icon'=>'bi-calendar-check-fill','ic'=>'#3b82f6','lbl'=>'My Attendance','sub'=>'Full monthly log'],
        ['href'=>'','bg'=>'#f0fdf4','icon'=>'bi-list-check','ic'=>'#10b981','lbl'=>'My Leaves','sub'=>'All requests'],
        ['href'=>route('user.show',Auth::user()->id),'bg'=>'#fdf4ff','icon'=>'bi-person-fill','ic'=>'#8b5cf6','lbl'=>'My Profile','sub'=>'View & update'],
        ];
        @endphp
        @foreach($qaLinks as $q)
        <a href="{{ $q['href'] }}" class="qa-link">
          <div class="qa-ic" style="background:{{ $q['bg'] }};">
            <i class="bi {{ $q['icon'] }}" style="color:{{ $q['ic'] }};font-size:.85rem;"></i>
          </div>
          <div>
            <div class="fw-semibold" style="font-size:.75rem;color:#374151;">{{ $q['lbl'] }}</div>
            <div class="text-muted" style="font-size:.62rem;">{{ $q['sub'] }}</div>
          </div>
          <i class="bi bi-chevron-right ms-auto text-muted" style="font-size:.68rem;"></i>
        </a>
        @endforeach
      </div>
    </div>
  </div>
</div>

{{-- ══ BOTTOM ROW ══ --}}
<div class="row g-3">

  {{-- Recent Attendance --}}
  <div class="col-12 col-lg-7">
    <div class="db-card">
      <div class="db-card-hd">
        <h6><i class="bi bi-clock-history me-1 text-primary"></i>Recent Attendance</h6>
        <a href="" style="font-size:.66rem;color:#3b82f6;text-decoration:none;font-weight:600;">View all</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size:.76rem;">
          <thead class="table-light">
            <tr>
              <th class="text-uppercase text-muted fw-semibold" style="font-size:.58rem;">Date</th>
              <th class="text-uppercase text-muted fw-semibold" style="font-size:.58rem;">In</th>
              <th class="text-uppercase text-muted fw-semibold" style="font-size:.58rem;">Out</th>
              <th class="text-uppercase text-muted fw-semibold" style="font-size:.58rem;">Hours</th>
              <th class="text-uppercase text-muted fw-semibold" style="font-size:.58rem;">Status</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentAttendance ?? [] as $att)
            @php
            $sc = match($att->status ?? '') {
            'Present' => ['#d1fae5','#065f46'],
            'Absent' => ['#fee2e2','#991b1b'],
            'Late' => ['#fef3c7','#92400e'],
            'On Leave' => ['#dbeafe','#1e40af'],
            default => ['#f1f5f9','#64748b'],
            };
            @endphp
            <tr>
              <td class="fw-semibold">{{ \Carbon\Carbon::parse($att->date)->format('d M') }}</td>
              <td>{{ $att->check_in  ? \Carbon\Carbon::parse($att->check_in)->format('h:i A')  : '—' }}</td>
              <td>{{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('h:i A') : '—' }}</td>
              <td>
                @if($att->check_in && $att->check_out)
                @php $diff = \Carbon\Carbon::parse($att->check_in)->diff(\Carbon\Carbon::parse($att->check_out)); @endphp
                {{ $diff->h }}h {{ $diff->i }}m
                @else —
                @endif
              </td>
              <td>
                <span style="font-size:.59rem;font-weight:700;padding:2px 8px;border-radius:20px;background:{{ $sc[0] }};color:{{ $sc[1] }};">
                  {{ $att->status }}
                </span>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center py-4 text-muted" style="font-size:.78rem;">
                <i class="bi bi-calendar-x d-block mb-1" style="font-size:1.5rem;color:#e2e8f0;"></i>
                No records yet
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- My Leave Requests --}}
  <div class="col-12 col-lg-5">
    <div class="db-card">
      <div class="db-card-hd">
        <h6><i class="bi bi-tree-fill me-1" style="color:#10b981;"></i>My Leave Requests</h6>
        <a href="" style="font-size:.66rem;color:#10b981;text-decoration:none;font-weight:700;">
          <i class="bi bi-plus-lg me-1"></i>Apply
        </a>
      </div>
      <div class="p-3 pt-1">
        @forelse($myLeaves ?? [] as $leave)
        @php
        $lc = match($leave->status) {
        'Approved' => ['#d1fae5','#065f46','#22c55e'],
        'Rejected' => ['#fee2e2','#991b1b','#dc2626'],
        default => ['#fef3c7','#92400e','#f59e0b'],
        };
        @endphp
        <div class="tl-row">
          <div class="tl-dot" style="background:{{ $lc[2] }};"></div>
          <div class="flex-grow-1">
            <div class="d-flex align-items-center justify-content-between gap-1">
              <span class="fw-semibold" style="font-size:.76rem;color:#1e293b;">{{ $leave->type }} Leave</span>
              <span style="font-size:.59rem;font-weight:700;padding:2px 8px;border-radius:20px;background:{{ $lc[0] }};color:{{ $lc[1] }};">
                {{ $leave->status }}
              </span>
            </div>
            <div class="text-muted" style="font-size:.63rem;margin-top:2px;">
              {{ \Carbon\Carbon::parse($leave->from_date)->format('d M') }} →
              {{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}
              · {{ $leave->days }} day(s)
            </div>
          </div>
        </div>
        @empty
        <div class="text-center py-4 text-muted">
          <i class="bi bi-tree d-block mb-1" style="font-size:1.5rem;color:#e2e8f0;"></i>
          <span style="font-size:.78rem;">No leave requests yet</span>
        </div>
        @endforelse
      </div>
    </div>
  </div>

</div>

@push('script')
<script>
setInterval(() => {
    location.reload();
}, 60000); // every 1 minute refresh
</script>
@endpush


@endsection
@extends('layouts.app')
@section('title', 'Dashboard')
@section('page_title', 'Admin-Dashboard')

@section('content')
<style>
    </style>




<!-- ─── MAIN CONTENT ─────────────────────────── -->
<main id="main-content">

  <!-- Page Header -->
  <div class="page-header fade-up">
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
      <div>
        <div class="page-title">Dashboard Overview</div>
        <div class="page-sub">Welcome back, Super Admin · Here's what's happening today</div>
        <nav aria-label="breadcrumb" class="mt-1">
          <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted" style="font-size:12.5px">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </nav>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm px-3" style="border-radius:9px;font-size:13px;font-weight:600">
          <i class="fa-solid fa-download me-1"></i> Export
        </button>
        <button class="btn btn-sm px-3 text-white" style="border-radius:9px;font-size:13px;font-weight:600;background:var(--primary)">
          <i class="fa-solid fa-plus me-1"></i> Add Employee
        </button>
      </div>
    </div>
  </div>

  <!-- KPI Cards -->
  <div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3 fade-up delay-1">
      <div class="kpi-card">
        <div class="kpi-icon kpi-blue"><i class="fa-solid fa-users"></i></div>
        <div>
          <div class="kpi-value">248</div>
          <div class="kpi-label">Total Employees</div>
          <div class="kpi-delta up"><i class="fa-solid fa-arrow-up me-1"></i>+6 this month</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3 fade-up delay-2">
      <div class="kpi-card">
        <div class="kpi-icon kpi-green"><i class="fa-solid fa-user-check"></i></div>
        <div>
          <div class="kpi-value">214</div>
          <div class="kpi-label">Present Today</div>
          <div class="kpi-delta up"><i class="fa-solid fa-arrow-up me-1"></i>86.3% attendance</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3 fade-up delay-3">
      <div class="kpi-card">
        <div class="kpi-icon kpi-orange"><i class="fa-solid fa-calendar-xmark"></i></div>
        <div>
          <div class="kpi-value">18</div>
          <div class="kpi-label">On Leave Today</div>
          <div class="kpi-delta down"><i class="fa-solid fa-arrow-down me-1"></i>3 pending approval</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3 fade-up delay-4">
      <div class="kpi-card">
        <div class="kpi-icon kpi-purple"><i class="fa-solid fa-briefcase"></i></div>
        <div>
          <div class="kpi-value">12</div>
          <div class="kpi-label">Open Positions</div>
          <div class="kpi-delta up"><i class="fa-solid fa-arrow-up me-1"></i>4 in final round</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 2: Attendance + Quick Actions + Mini Calendar -->
  <div class="row g-3 mb-3">

    <!-- Department Attendance -->
    <div class="col-12 col-lg-5 fade-up delay-2">
      <div class="panel h-100">
        <div class="panel-header">
          <span class="panel-title">Department Attendance</span>
          <span class="status-pill pill-blue" style="font-size:11px">Today</span>
        </div>
        <div class="panel-body">
          <div class="d-flex flex-column gap-3">
            <!-- Engineering -->
            <div>
              <div class="d-flex justify-content-between mb-1">
                <span style="font-size:13px;font-weight:600">Engineering</span>
                <span style="font-size:12px;color:var(--text-muted)">52 / 58 &nbsp;<strong style="color:var(--success)">89%</strong></span>
              </div>
              <div class="att-bar"><div class="att-fill" style="width:89%;background:var(--success)"></div></div>
            </div>
            <!-- Marketing -->
            <div>
              <div class="d-flex justify-content-between mb-1">
                <span style="font-size:13px;font-weight:600">Marketing</span>
                <span style="font-size:12px;color:var(--text-muted)">28 / 34 &nbsp;<strong style="color:var(--primary-light)">82%</strong></span>
              </div>
              <div class="att-bar"><div class="att-fill" style="width:82%;background:var(--primary-light)"></div></div>
            </div>
            <!-- HR -->
            <div>
              <div class="d-flex justify-content-between mb-1">
                <span style="font-size:13px;font-weight:600">Human Resources</span>
                <span style="font-size:12px;color:var(--text-muted)">18 / 20 &nbsp;<strong style="color:var(--purple)">90%</strong></span>
              </div>
              <div class="att-bar"><div class="att-fill" style="width:90%;background:var(--purple)"></div></div>
            </div>
            <!-- Finance -->
            <div>
              <div class="d-flex justify-content-between mb-1">
                <span style="font-size:13px;font-weight:600">Finance</span>
                <span style="font-size:12px;color:var(--text-muted)">22 / 27 &nbsp;<strong style="color:var(--warning)">81%</strong></span>
              </div>
              <div class="att-bar"><div class="att-fill" style="width:81%;background:var(--warning)"></div></div>
            </div>
            <!-- Operations -->
            <div>
              <div class="d-flex justify-content-between mb-1">
                <span style="font-size:13px;font-weight:600">Operations</span>
                <span style="font-size:12px;color:var(--text-muted)">38 / 44 &nbsp;<strong style="color:var(--info)">86%</strong></span>
              </div>
              <div class="att-bar"><div class="att-fill" style="width:86%;background:var(--info)"></div></div>
            </div>
            <!-- Sales -->
            <div>
              <div class="d-flex justify-content-between mb-1">
                <span style="font-size:13px;font-weight:600">Sales</span>
                <span style="font-size:12px;color:var(--text-muted)">33 / 42 &nbsp;<strong style="color:var(--danger)">78%</strong></span>
              </div>
              <div class="att-bar"><div class="att-fill" style="width:78%;background:var(--danger)"></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-12 col-sm-6 col-lg-3 fade-up delay-3">
      <div class="panel h-100">
        <div class="panel-header">
          <span class="panel-title">Quick Actions</span>
        </div>
        <div class="panel-body">
          <div class="row g-2">
            <div class="col-6">
              <div class="quick-btn">
                <div class="q-icon" style="background:rgba(37,99,176,.1)"><i class="fa-solid fa-user-plus" style="color:var(--primary-light)"></i></div>
                <span>Add Employee</span>
              </div>
            </div>
            <div class="col-6">
              <div class="quick-btn">
                <div class="q-icon" style="background:rgba(16,185,129,.1)"><i class="fa-solid fa-money-check-dollar" style="color:var(--success)"></i></div>
                <span>Run Payroll</span>
              </div>
            </div>
            <div class="col-6">
              <div class="quick-btn">
                <div class="q-icon" style="background:rgba(245,158,11,.1)"><i class="fa-solid fa-calendar-plus" style="color:var(--warning)"></i></div>
                <span>Add Leave</span>
              </div>
            </div>
            <div class="col-6">
              <div class="quick-btn">
                <div class="q-icon" style="background:rgba(139,92,246,.1)"><i class="fa-solid fa-chart-line" style="color:var(--purple)"></i></div>
                <span>Reports</span>
              </div>
            </div>
            <div class="col-6">
              <div class="quick-btn">
                <div class="q-icon" style="background:rgba(239,68,68,.1)"><i class="fa-solid fa-bullhorn" style="color:var(--danger)"></i></div>
                <span>Announce</span>
              </div>
            </div>
            <div class="col-6">
              <div class="quick-btn">
                <div class="q-icon" style="background:rgba(59,130,246,.1)"><i class="fa-solid fa-file-import" style="color:var(--info)"></i></div>
                <span>Import</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Mini Calendar -->
    <div class="col-12 col-sm-6 col-lg-4 fade-up delay-4">
      <div class="panel h-100">
        <div class="panel-header">
          <span class="panel-title">March 2026</span>
          <div class="d-flex gap-1">
            <div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-chevron-left" style="font-size:11px"></i></div>
            <div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-chevron-right" style="font-size:11px"></i></div>
          </div>
        </div>
        <div class="panel-body">
          <div class="mini-cal-grid mb-2">
            <div class="cal-header-day">Su</div><div class="cal-header-day">Mo</div><div class="cal-header-day">Tu</div>
            <div class="cal-header-day">We</div><div class="cal-header-day">Th</div><div class="cal-header-day">Fr</div>
            <div class="cal-header-day">Sa</div>

            <!-- week 1 -->
            <div class="cal-day other">23</div><div class="cal-day other">24</div><div class="cal-day other">25</div>
            <div class="cal-day other">26</div><div class="cal-day other">27</div><div class="cal-day other">28</div>
            <div class="cal-day weekend other">1</div>

            <!-- week 2 -->
            <div class="cal-day weekend">2</div><div class="cal-day">3</div><div class="cal-day">4</div>
            <div class="cal-day event">5</div><div class="cal-day">6</div><div class="cal-day">7</div><div class="cal-day weekend">8</div>

            <!-- week 3 -->
            <div class="cal-day weekend">9</div><div class="cal-day">10</div><div class="cal-day">11</div>
            <div class="cal-day">12</div><div class="cal-day">13</div><div class="cal-day event">14</div><div class="cal-day weekend">15</div>

            <!-- week 4 -->
            <div class="cal-day weekend">16</div><div class="cal-day">17</div><div class="cal-day">18</div>
            <div class="cal-day">19</div><div class="cal-day">20</div><div class="cal-day">21</div><div class="cal-day weekend">22</div>

            <!-- week 5 -->
            <div class="cal-day weekend">23</div><div class="cal-day">24</div><div class="cal-day today">25</div>
            <div class="cal-day">26</div><div class="cal-day">27</div><div class="cal-day event">28</div><div class="cal-day weekend">29</div>

            <!-- week 6 -->
            <div class="cal-day weekend">30</div><div class="cal-day">31</div>
          </div>

          <div class="mt-3 d-flex flex-column gap-2">
            <div class="d-flex align-items-center gap-2" style="font-size:12.5px">
              <span style="width:10px;height:10px;border-radius:3px;background:var(--primary);display:inline-block"></span>Today
            </div>
            <div class="d-flex align-items-center gap-2" style="font-size:12.5px">
              <span style="width:10px;height:10px;border-radius:3px;background:rgba(245,158,11,.3);display:inline-block"></span>Event / Holiday
            </div>
          </div>

          <div class="mt-3 pt-3" style="border-top:1px solid var(--border)">
            <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-muted);margin-bottom:8px">Upcoming Events</div>
            <div style="font-size:12.5px;color:var(--text-dark);font-weight:600">Mar 28 — Payroll Processing</div>
            <div style="font-size:12px;color:var(--text-muted)">Q1 Salary Disbursement</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 3: Leave Stats + Announcements -->
  <div class="row g-3 mb-3">
    <!-- Leave Overview Ring -->
    <div class="col-12 col-sm-6 col-lg-4 fade-up delay-2">
      <div class="panel h-100">
        <div class="panel-header">
          <span class="panel-title">Leave Overview</span>
          <span class="status-pill pill-blue">Mar 2026</span>
        </div>
        <div class="panel-body text-center">
          <div class="ring-wrap mx-auto mb-3">
            <svg width="130" height="130" viewBox="0 0 130 130">
              <circle cx="65" cy="65" r="52" fill="none" stroke="#f0f4fa" stroke-width="14"/>
              <circle cx="65" cy="65" r="52" fill="none" stroke="var(--success)" stroke-width="14" stroke-dasharray="327" stroke-dashoffset="81" stroke-linecap="round"/>
            </svg>
            <div class="ring-center">
              <span style="font-size:22px;font-weight:800">75%</span>
              <span style="font-size:11px;color:var(--text-muted)">Approved</span>
            </div>
          </div>
          <div class="d-flex flex-column gap-0">
            <div class="leave-item">
              <div class="leave-dot" style="background:var(--success)"></div>
              <span style="font-size:13px;flex:1">Approved</span>
              <strong style="font-size:13px">36</strong>
            </div>
            <div class="leave-item">
              <div class="leave-dot" style="background:var(--warning)"></div>
              <span style="font-size:13px;flex:1">Pending</span>
              <strong style="font-size:13px">8</strong>
            </div>
            <div class="leave-item">
              <div class="leave-dot" style="background:var(--danger)"></div>
              <span style="font-size:13px;flex:1">Rejected</span>
              <strong style="font-size:13px">4</strong>
            </div>
            <div class="leave-item">
              <div class="leave-dot" style="background:var(--info)"></div>
              <span style="font-size:13px;flex:1">Sick Leave</span>
              <strong style="font-size:13px">12</strong>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Announcements -->
    <div class="col-12 col-sm-6 col-lg-4 fade-up delay-3">
      <div class="panel h-100">
        <div class="panel-header">
          <span class="panel-title">Announcements</span>
          <a href="#" style="font-size:12px;color:var(--primary-light);text-decoration:none;font-weight:600">View All</a>
        </div>
        <div class="panel-body">
          <div class="announce-item">
            <div class="announce-date">Mar 25</div>
            <div>
              <div class="announce-title">Q1 Performance Reviews</div>
              <div class="announce-desc">All managers to complete peer reviews by March 31st.</div>
            </div>
          </div>
          <div class="announce-item">
            <div class="announce-date">Mar 22</div>
            <div>
              <div class="announce-title">Office Closure — April 2</div>
              <div class="announce-desc">Public holiday. WFH allowed for critical teams only.</div>
            </div>
          </div>
          <div class="announce-item">
            <div class="announce-date">Mar 18</div>
            <div>
              <div class="announce-title">New Payroll Policy</div>
              <div class="announce-desc">Updated salary structure effective from April 1, 2026.</div>
            </div>
          </div>
          <div class="announce-item">
            <div class="announce-date">Mar 14</div>
            <div>
              <div class="announce-title">Team Outing — March 28</div>
              <div class="announce-desc">Annual team building event. Register by March 27.</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Payroll Summary -->
    <div class="col-12 col-lg-4 fade-up delay-4">
      <div class="panel h-100">
        <div class="panel-header">
          <span class="panel-title">Payroll Summary</span>
          <span class="status-pill pill-green">Mar 2026</span>
        </div>
        <div class="panel-body">
          <div class="text-center mb-3">
            <div style="font-size:11px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.8px">Net Payable</div>
            <div style="font-size:32px;font-weight:800;color:var(--text-dark);letter-spacing:-1px">₹48,24,600</div>
            <div style="font-size:12px;color:var(--success)"><i class="fa-solid fa-arrow-up me-1"></i>+3.2% vs last month</div>
          </div>
          <div class="d-flex flex-column gap-2 mt-3">
            <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border)">
              <span style="font-size:13px;color:var(--text-muted)">Basic Salary</span>
              <strong style="font-size:13px">₹36,50,000</strong>
            </div>
            <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border)">
              <span style="font-size:13px;color:var(--text-muted)">Allowances</span>
              <strong style="font-size:13px">₹8,40,000</strong>
            </div>
            <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border)">
              <span style="font-size:13px;color:var(--text-muted)">Deductions</span>
              <strong style="font-size:13px;color:var(--danger)">- ₹4,20,000</strong>
            </div>
            <div class="d-flex justify-content-between py-2">
              <span style="font-size:13px;color:var(--text-muted)">Bonuses</span>
              <strong style="font-size:13px;color:var(--success)">+ ₹7,54,600</strong>
            </div>
          </div>
          <button class="btn w-100 mt-3 text-white" style="background:var(--primary);border-radius:10px;font-size:13px;font-weight:600;padding:10px">
            <i class="fa-solid fa-paper-plane me-2"></i>Process Payroll
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 4: Recent Employees Table -->
  <div class="row g-3 mb-3">
    <div class="col-12 fade-up delay-3">
      <div class="panel">
        <div class="panel-header">
          <span class="panel-title">Recent Employees</span>
          <div class="d-flex gap-2 align-items-center flex-wrap">
            <div class="topbar-search" style="max-width:220px;padding:6px 12px">
              <i class="fa-solid fa-magnifying-glass" style="font-size:12px"></i>
              <input type="text" placeholder="Search…" style="font-size:12.5px"/>
            </div>
            <a href="#" class="btn btn-sm px-3" style="border-radius:8px;font-size:12.5px;font-weight:600;background:var(--primary);color:#fff">View All</a>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table class="hrms-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Join Date</th>
                <th>Salary</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="color:var(--text-muted);font-family:'DM Mono',monospace;font-size:12px">EMP001</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="emp-thumb" style="background:linear-gradient(135deg,#2563b0,#1e3a8a)">AR</div>
                    <div>
                      <div style="font-size:13px;font-weight:600">Arjun Reddy</div>
                      <div style="font-size:11.5px;color:var(--text-muted)">arjun@company.com</div>
                    </div>
                  </div>
                </td>
                <td><span style="font-size:13px">Engineering</span></td>
                <td><span style="font-size:13px">Senior Developer</span></td>
                <td style="font-size:13px;color:var(--text-muted)">Jan 12, 2024</td>
                <td style="font-size:13px;font-weight:600">₹1,20,000</td>
                <td><span class="status-pill pill-green"><i class="fa-solid fa-circle" style="font-size:7px"></i>Active</span></td>
                <td>
                  <div class="d-flex gap-1">
                    <div class="tb-btn" style="width:28px;height:28px;border-radius:7px" title="View"><i class="fa-solid fa-eye" style="font-size:11px"></i></div>
                    <div class="tb-btn" style="width:28px;height:28px;border-radius:7px" title="Edit"><i class="fa-solid fa-pen" style="font-size:11px"></i></div>
                  </div>
                </td>
              </tr>
              <tr>
                <td style="color:var(--text-muted);font-family:'DM Mono',monospace;font-size:12px">EMP002</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="emp-thumb" style="background:linear-gradient(135deg,#8b5cf6,#6d28d9)">PS</div>
                    <div>
                      <div style="font-size:13px;font-weight:600">Priya Sharma</div>
                      <div style="font-size:11.5px;color:var(--text-muted)">priya@company.com</div>
                    </div>
                  </div>
                </td>
                <td>Marketing</td>
                <td>Marketing Manager</td>
                <td style="font-size:13px;color:var(--text-muted)">Mar 05, 2024</td>
                <td style="font-size:13px;font-weight:600">₹95,000</td>
                <td><span class="status-pill pill-green"><i class="fa-solid fa-circle" style="font-size:7px"></i>Active</span></td>
                <td><div class="d-flex gap-1"><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-eye" style="font-size:11px"></i></div><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-pen" style="font-size:11px"></i></div></div></td>
              </tr>
              <tr>
                <td style="color:var(--text-muted);font-family:'DM Mono',monospace;font-size:12px">EMP003</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="emp-thumb" style="background:linear-gradient(135deg,#10b981,#065f46)">RK</div>
                    <div>
                      <div style="font-size:13px;font-weight:600">Rahul Kumar</div>
                      <div style="font-size:11.5px;color:var(--text-muted)">rahul@company.com</div>
                    </div>
                  </div>
                </td>
                <td>Finance</td>
                <td>Finance Analyst</td>
                <td style="font-size:13px;color:var(--text-muted)">Jun 20, 2023</td>
                <td style="font-size:13px;font-weight:600">₹82,000</td>
                <td><span class="status-pill pill-yellow"><i class="fa-solid fa-circle" style="font-size:7px"></i>On Leave</span></td>
                <td><div class="d-flex gap-1"><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-eye" style="font-size:11px"></i></div><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-pen" style="font-size:11px"></i></div></div></td>
              </tr>
              <tr>
                <td style="color:var(--text-muted);font-family:'DM Mono',monospace;font-size:12px">EMP004</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="emp-thumb" style="background:linear-gradient(135deg,#f59e0b,#b45309)">NP</div>
                    <div>
                      <div style="font-size:13px;font-weight:600">Neha Patel</div>
                      <div style="font-size:11.5px;color:var(--text-muted)">neha@company.com</div>
                    </div>
                  </div>
                </td>
                <td>HR</td>
                <td>HR Executive</td>
                <td style="font-size:13px;color:var(--text-muted)">Sep 15, 2023</td>
                <td style="font-size:13px;font-weight:600">₹68,000</td>
                <td><span class="status-pill pill-green"><i class="fa-solid fa-circle" style="font-size:7px"></i>Active</span></td>
                <td><div class="d-flex gap-1"><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-eye" style="font-size:11px"></i></div><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-pen" style="font-size:11px"></i></div></div></td>
              </tr>
              <tr>
                <td style="color:var(--text-muted);font-family:'DM Mono',monospace;font-size:12px">EMP005</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="emp-thumb" style="background:linear-gradient(135deg,#ef4444,#991b1b)">SK</div>
                    <div>
                      <div style="font-size:13px;font-weight:600">Sandeep Kulkarni</div>
                      <div style="font-size:11.5px;color:var(--text-muted)">sandeep@company.com</div>
                    </div>
                  </div>
                </td>
                <td>Operations</td>
                <td>Ops Manager</td>
                <td style="font-size:13px;color:var(--text-muted)">Feb 28, 2022</td>
                <td style="font-size:13px;font-weight:600">₹1,05,000</td>
                <td><span class="status-pill pill-red"><i class="fa-solid fa-circle" style="font-size:7px"></i>Inactive</span></td>
                <td><div class="d-flex gap-1"><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-eye" style="font-size:11px"></i></div><div class="tb-btn" style="width:28px;height:28px;border-radius:7px"><i class="fa-solid fa-pen" style="font-size:11px"></i></div></div></td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-4 py-3" style="border-top:1px solid var(--border)">
          <span style="font-size:12.5px;color:var(--text-muted)">Showing 1–5 of 248 employees</span>
          <nav>
            <ul class="pagination mb-0" style="gap:4px">
              <li class="page-item"><a class="page-link" href="#" style="border-radius:7px;font-size:12.5px;padding:5px 11px"><i class="fa-solid fa-chevron-left" style="font-size:10px"></i></a></li>
              <li class="page-item active"><a class="page-link" href="#" style="border-radius:7px;font-size:12.5px;padding:5px 11px;background:var(--primary);border-color:var(--primary)">1</a></li>
              <li class="page-item"><a class="page-link" href="#" style="border-radius:7px;font-size:12.5px;padding:5px 11px">2</a></li>
              <li class="page-item"><a class="page-link" href="#" style="border-radius:7px;font-size:12.5px;padding:5px 11px">3</a></li>
              <li class="page-item"><a class="page-link" href="#" style="border-radius:7px;font-size:12.5px;padding:5px 11px"><i class="fa-solid fa-chevron-right" style="font-size:10px"></i></a></li>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <div class="hrms-footer fade-up delay-5">
    <span>© 2026 PeopleCore HRMS · All rights reserved.</span>
    <span>v2.4.1 · Built for Laravel · Bootstrap 5</span>
  </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sb-overlay');
    sb.classList.toggle('open');
    ov.classList.toggle('show');
  }
</script>
@endsection
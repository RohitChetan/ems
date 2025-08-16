<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','EMS')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .sidebar { width:250px; }
    .sidebar .nav-link.active { background:#0b5ed7; }
  </style>
  @stack('head')
</head>
<body class="bg-light">
<div class="d-flex">
  <div class="bg-primary text-white p-3 vh-100 sidebar">
    <h4 class="mb-4">📊 Dashboard</h4>
    <nav class="nav flex-column">
      <a href="{{ route('attendance.capture') }}" class="nav-link text-white {{ request()->routeIs('attendance.capture')?'active':'' }}">📷 Attendance</a>
      <a href="{{ route('employees.index') }}" class="nav-link text-white">👤 Employees</a>
      <a href="{{ route('shifts.index') }}" class="nav-link text-white">🕑 Shifts</a>
      <a href="{{ route('proxies.index') }}" class="nav-link text-white">🔄 Proxy</a>
      <a href="{{ route('reports.working-hours') }}" class="nav-link text-white {{ request()->routeIs('reports.working-hours')?'active':'' }}">🕒 Working Hours</a>
    </nav>
    {{-- <a href="{{ route('logout') }}" class="btn btn-danger w-100 mt-4">Logout</a> --}}
  </div>

  <main class="flex-grow-1 p-4">
    @yield('content')
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

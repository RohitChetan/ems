
@extends('layouts.app')
@section('title','Working Hours Report')

@section('content')
<h1 class="mb-3">🕒 Working Hours Report</h1>

<form class="row g-2 mb-3" method="GET">
  <div class="col-md-3">
    <label class="form-label">From</label>
    <input type="date" class="form-control" name="from" value="{{ $from }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">To</label>
    <input type="date" class="form-control" name="to" value="{{ $to }}">
  </div>
  <div class="col-md-2 d-flex align-items-end">
    <button class="btn btn-primary w-100">Apply</button>
  </div>
</form>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead class="table-primary">
        <tr>
          <th>Employee</th>
          <th>Days Count</th>
          <th>Total Hours</th>
        </tr>
      </thead>
      <tbody>
      @forelse($rows as $row)
        <tr>
          <td>{{ $row['employee']->emp_code }} — {{ $row['employee']->name }}</td>
          <td>{{ $row['days'] }}</td>
          <td>{{ $row['hours'] }}</td>
        </tr>
      @empty
        <tr><td colspan="3" class="text-center py-3">No data</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection

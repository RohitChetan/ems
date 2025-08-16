@extends('layouts.app')
@section('title','Shifts List')

@section('content')

<h1 class="mb-4">🕑 All Shifts</h1>

<div class="card shadow-sm">
  <div class="card-body">
    <a href="{{ route('shifts.create') }}" class="btn btn-primary mb-3">➕ Add New Shift</a>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Shift Name</th>
          <th>Start Time</th>
          <th>End Time</th>
          <th>Assigned Employees</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($shifts as $shift)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $shift->name }}</td>
          <td>{{ $shift->start_time }}</td>
          <td>{{ $shift->end_time }}</td>
          <td>
            @if($shift->employees->count())
              <ul class="mb-0">
                @foreach($shift->employees as $emp)
                  <li>{{ $emp->name }}</li>
                @endforeach
              </ul>
            @else
              <span class="text-muted">No employees assigned</span>
            @endif
          </td>
          <td>
            <a href="{{ route('shifts.edit',$shift->id) }}" class="btn btn-sm btn-warning">✏ Edit</a>
            <form action="{{ route('shifts.destroy',$shift->id) }}" method="POST" class="d-inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">🗑 Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center text-muted">No shifts found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-3">
      {{ $shifts->links() }}
    </div>
  </div>
</div>

@endsection

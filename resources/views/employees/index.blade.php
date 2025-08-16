@extends('layouts.app')
@section('title','Employees List')

@section('content')
<h1 class="mb-4">👥 Employees List</h1>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
  <div class="card-body">
    <a href="{{ route('employees.create') }}" class="btn btn-primary mb-3">+ Add New Employee</a>
    
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Employee ID</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Department</th>
          <th>Position</th>
          <th>Join Date</th>
          <th>Photo</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($employees as $employee)
        <tr>
          <td>{{ $employee->id }}</td>
          <td>{{ $employee->name }}</td>
          <td>{{ $employee->employee_id }}</td>
          <td>{{ $employee->email }}</td>
          <td>{{ $employee->phone }}</td>
          <td>{{ $employee->department }}</td>
          <td>{{ $employee->position }}</td>
          <td>{{ $employee->join_date }}</td>
          <td>
            @if($employee->photo)
              <img src="{{ asset('storage/'.$employee->photo) }}" width="50" height="50" class="rounded-circle">
            @else
              <span class="text-muted">No Photo</span>
            @endif
          </td>
          <td>
            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="d-inline">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this employee?')">Delete</button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center text-muted">No employees found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3">
      {{ $employees->links() }}
    </div>
  </div>
</div>
@endsection

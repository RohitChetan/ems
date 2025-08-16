@extends('layouts.app')

@section('title', 'Edit Proxy Assignment')

@section('content')
<h2>Edit Proxy Assignment</h2>

<form action="{{ route('proxy_assignments.update', $proxy->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Employee</label>
        <select name="employee_id" class="form-control" required>
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}" {{ $employee->id == $proxy->employee_id ? 'selected' : '' }}>
                    {{ $employee->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Proxy Employee</label>
        <select name="proxy_employee_id" class="form-control" required>
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}" {{ $employee->id == $proxy->proxy_employee_id ? 'selected' : '' }}>
                    {{ $employee->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Effective Date</label>
        <input type="date" name="effective_date" class="form-control" value="{{ $proxy->effective_date }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Expires At</label>
        <input type="date" name="expires_at" class="form-control" value="{{ $proxy->expires_at }}">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('proxy_assignments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection

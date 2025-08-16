@extends('layouts.app')

@section('title', 'Assign Proxy')

@section('content')
<h2>Assign Proxy</h2>

<form action="{{ route('proxy_assignments.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Employee</label>
        <select name="employee_id" class="form-control" required>
            <option value="">-- Select Employee --</option>
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Proxy Employee</label>
        <select name="proxy_employee_id" class="form-control" required>
            <option value="">-- Select Proxy --</option>
            @foreach($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Effective Date</label>
        <input type="date" name="effective_date" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Expires At</label>
        <input type="date" name="expires_at" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('proxy_assignments.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection

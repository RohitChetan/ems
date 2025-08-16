@extends('layouts.app')

@section('title', 'Proxy Assignments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Proxy Assignments</h2>
    <a href="{{ route('proxy_assignments.create') }}" class="btn btn-primary">➕ Assign Proxy</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Employee</th>
            <th>Proxy Employee</th>
            <th>Effective Date</th>
            <th>Expires At</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($proxies as $proxy)
        <tr>
            <td>{{ $proxy->id }}</td>
            <td>{{ $proxy->employee->name }}</td>
            <td>{{ $proxy->proxyEmployee->name }}</td>
            <td>{{ $proxy->effective_date }}</td>
            <td>{{ $proxy->expires_at ?? '-' }}</td>
            <td>
                <a href="{{ route('proxy_assignments.edit', $proxy->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                <form action="{{ route('proxy_assignments.destroy', $proxy->id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this?')">🗑️ Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

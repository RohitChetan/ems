@extends('layouts.app')
@section('title','Add New Shift')

@section('content')
<div class="container">
    <h1 class="mb-4">🕒 Add New Shift</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('shifts.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Shift Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter shift name" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Break (minutes)</label>
                        <input type="number" name="break_minutes" class="form-control" placeholder="e.g. 30">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="Office / Site location (optional)">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save Shift</button>
                <a href="{{ route('shifts.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title','Employee Attendance')
@section('content')
<h1 class="mb-4">👤 Add New Employee</h1>
<div class="card shadow-sm">
   <div class="card-body">
      {{-- Form action store function ko call karega --}}
      <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
         @csrf   {{-- CSRF protection ke liye --}}

         <div class="row mb-3">
            <div class="col-md-6">
               <label class="form-label">Employee Name</label>
               <input type="text" name="name" class="form-control" placeholder="Enter name" required>
            </div>
            <div class="col-md-6">
               <label class="form-label">Employee ID</label>
               <input type="text" name="emp_code" class="form-control" placeholder="Enter ID" required>
            </div>
         </div>

         <div class="row mb-3">
            <div class="col-md-6">
               <label class="form-label">Email</label>
               <input type="email" name="email" class="form-control" placeholder="Enter email">
            </div>
            <div class="col-md-6">
               <label class="form-label">Phone</label>
               <input type="tel" name="phone" class="form-control" placeholder="Enter phone number">
            </div>
         </div>

         <div class="row mb-3">
            <div class="col-md-6">
               <label class="form-label">Department</label>
               <input type="text" name="department" class="form-control" placeholder="Enter department">
            </div>
            <div class="col-md-6">
               <label class="form-label">Position</label>
               <input type="text" name="position" class="form-control" placeholder="Enter position">
            </div>
         </div>

         <div class="row mb-3">
            <div class="col-md-6">
               <label class="form-label">Join Date</label>
               <input type="date" name="join_date" class="form-control">
            </div>
            <div class="col-md-6">
               <label class="form-label">Profile Photo</label>
               <input type="file" name="photo" class="form-control">
            </div>
         </div>

         <button type="submit" class="btn btn-primary">Add Employee</button>
      </form>
   </div>
</div>
@endsection

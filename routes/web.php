<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProxyAssignmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){ return redirect()->route('attendance.capture'); });

// Protect with auth if Breeze installed:
// Route::middleware('auth')->group(function () {

Route::resource('employees', EmployeeController::class);
Route::resource('shifts', ShiftController::class);
Route::resource('proxies', ProxyAssignmentController::class)->only(['index','create','store','destroy']);
Route::resource('proxy_assignments', ProxyAssignmentController::class);

// Attendance capture + actions
Route::get('/attendance/capture', [AttendanceController::class,'create'])->name('attendance.capture');
Route::post('/attendance/check-in', [AttendanceController::class,'checkIn'])->name('attendance.checkin');
Route::post('/attendance/check-out', [AttendanceController::class,'checkOut'])->name('attendance.checkout');

// Reports
Route::get('/reports/working-hours', [AttendanceController::class,'workingHours'])->name('reports.working-hours');

// });


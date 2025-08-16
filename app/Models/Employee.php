<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'emp_code',
        'name',
        'email',
        'phone',
        'department',
        'position',
        'join_date',
        'photo_path',
    ];


    public function attendances() { return $this->hasMany(Attendance::class); }
    public function shiftAssignments() { return $this->hasMany(ShiftAssignment::class); }
}

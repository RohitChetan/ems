<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id','shift_id','date',
        'check_in_at','check_in_photo_path','check_in_lat','check_in_lng',
        'check_out_at','check_out_photo_path','check_out_lat','check_out_lng','status','notes'
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'date' => 'date',
    ];

    public function employee(){ return $this->belongsTo(Employee::class); }
    public function shift(){ return $this->belongsTo(Shift::class); }

    // convenience accessor
    public function getWorkedMinutesAttribute(): ?int {
        if(!$this->check_in_at || !$this->check_out_at) return null;
        return $this->check_in_at->diffInMinutes($this->check_out_at);
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProxyAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'proxy_employee_id',
        'effective_date',
        'expires_at',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function proxyEmployee()
    {
        return $this->belongsTo(Employee::class, 'proxy_employee_id');
    }
}

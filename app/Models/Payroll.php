<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;


    protected $fillable = [
        'employee_id', 'month', 'year', 'basic_salary', 'allowances',
        'bonuses', 'overtime_hours', 'double_days', 'deductions',
        'insurance_deductions', 'net_salary', 'notes', 'status', 'paid_at'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}

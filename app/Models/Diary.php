<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diary extends Model
{
    use HasFactory;

    public function employee() {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'id');
    }

    protected $fillable = [
        'id',
        'month_salary',
        'employee_id',
        'subsidy',
        'insurance',
        'union_fund',
        'number_days_leave',
        'salary_last_year',
        'applicable_date',
        'end_date',
    ];
}

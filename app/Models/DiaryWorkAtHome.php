<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiaryWorkAtHome extends Model
{
    use HasFactory;

    public function employee() {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'id');
    }

    protected $fillable = [
        'id',
        'employee_id',
        'start_date',
        'end_date',
        'reason',
        'performance',
        'time',
        'number_employee',
        'hrm_performance',
    ];
}

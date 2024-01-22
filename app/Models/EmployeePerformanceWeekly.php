<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePerformanceWeekly extends Model
{
    use HasFactory;
    protected $table = 'employee_performance_weekly';
    public $timestamps = true;

    protected $fillable = [
        'employee_id',
        'name',
        'month',
        'year',

        'w1_out_reporttime',
        'w1_out_spenttime',
        'w1_pro_reporttime',
        'w1_pro_spenttime',

        'w2_out_reporttime',
        'w2_out_spenttime',
        'w2_pro_reporttime',
        'w2_pro_spenttime',

        'w3_out_reporttime',
        'w3_out_spenttime',
        'w3_pro_reporttime',
        'w3_pro_spenttime',

        'w4_out_reporttime',
        'w4_out_spenttime',
        'w4_pro_reporttime',
        'w4_pro_spenttime',

        'w5_out_reporttime',
        'w5_out_spenttime',
        'w5_pro_reporttime',
        'w5_pro_spenttime',
    ];
}

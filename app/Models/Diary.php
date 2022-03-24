<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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
    public static function getLastSalaryOfTheMonthOfEmployee($employee_id,$month,$year){
        return self::where('employee_id',$employee_id)->where(DB::raw('DATE_FORMAT(applicable_date, "%Y-%m")'),'=',"{$year}-{$month}")->orderBy('applicable_date', 'DESC')->first();

    }
    public static function getListSalaryOfTheMonthOfEmployee($employee_id,$month,$year){
        return self::where('employee_id',$employee_id)->where(DB::raw('DATE_FORMAT(applicable_date, "%Y-%m")'),'=',"{$year}-{$month}")->orderBy('applicable_date', 'ASC')->get();

    }
}

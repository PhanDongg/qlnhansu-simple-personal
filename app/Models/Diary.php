<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Diary extends Model
{
    use HasFactory, BaseModel;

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
        'other_benefits',
        'other_benefits_note',
        'end_date',
    ];
    public static function getLastSalaryOfTheMonthOfEmployee($employee_id,$month,$year){
        if($month<10){
            $month = '0'.$month;
        }
        return self::where('employee_id',$employee_id)->where([[DB::raw('DATE_FORMAT(applicable_date, "%Y-%m")'),'<=',"{$year}-{$month}"],[DB::raw('DATE_FORMAT(end_date, "%Y-%m")'),'>=',"{$year}-{$month}"]])->orderBy('applicable_date', 'DESC')->first();

    }
    public static function getListSalaryOfTheMonthOfEmployee($employee_id,$month,$year){
        //DB::enableQueryLog();
        if($month<10){
            $month = '0'.$month;
        }
        $results = self::where('employee_id',$employee_id)->where([[DB::raw('DATE_FORMAT(applicable_date, "%Y-%m")'),'<=',"{$year}-{$month}"],[DB::raw('DATE_FORMAT(end_date, "%Y-%m")'),'>=',"{$year}-{$month}"]])->orderBy('applicable_date', 'ASC')->get();
        //dd(\DB::getQueryLog());
        return $results;
    }
}

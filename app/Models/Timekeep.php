<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Timekeep extends Model
{
    use HasFactory, BaseModel;

    public function employee()
    {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'id');
    }

    protected $fillable = [
        'id',
        'employee_id',
        'break_time',
        'reason_for_leave',
        'number_days_off',
        'maternity',
    ];

    public $timestamps = false;
    /**
     * Tính số ngày công thực tế theo khoảng lương và số ngày nghỉ theo khoảng lương
     */
    public static function getActualNumberWorkingDaysOfMonth($employee_id, $work_day_month, $work_day_year, $applicable_date, $end_date)
    {
        //DB::enableQueryLog();

        //Lấy danh sách số ngày làm việc theo giới hạn của bảng lương
        $listWorkDay = WorkDay::where([['month', '=', $work_day_month], ['year', '=', $work_day_year], ['applicable_date', '>=', $applicable_date], ['applicable_date', '<=', $end_date]])
        ->orWhere([['month', '=', $work_day_month], ['year', '=', $work_day_year],['end_date','>=', $applicable_date],['end_date','<=', $end_date]])
        ->orderBy('applicable_date','ASC')->get();

        //Lấy số buổi nghỉ theo khoảng lương
        if($work_day_month<10){
            $work_day_month = '0'.$work_day_month;
        }
        $numberTimeKeep = Timekeep::where([['employee_id', '=', $employee_id],[\DB::raw('DATE_FORMAT(break_time, "%Y-%m")'),'=',"$work_day_year-$work_day_month"], ['break_time', '>=', $applicable_date], ['break_time', '<=', $end_date]])->sum('number_days_off');
        //dd(DB::getQueryLog());

        $totalWorkDay = 0;
        if (count($listWorkDay) > 0) {
            foreach ($listWorkDay as $key => $item) {
                $numberEnd = self::getNumberDate($end_date, $item->end_date);
                $numberStart = self::getNumberDate($applicable_date, $item->applicable_date);
                //echo "Start:".$numberStart."|End:".$numberEnd."<br/>";
                //echo "applicable_date:".$applicable_date."|End_date: ".$end_date."<br/>";
                if ($numberEnd >= 0 && $numberStart <= 0) {
                    $totalWorkDay += $item->number_day;
                } else {
                    if ($numberEnd < 0 && $numberStart < 0) {
                        $totalWorkDay += ($item->number_day + $numberEnd);
                    } elseif ($numberEnd > 0 && $numberStart > 0) {
                        $totalWorkDay += ($item->number_day - $numberStart);
                    }
                }
            }
        }
        //dd($totalWorkDay);
        return array('number_working_day' => $totalWorkDay, 'number_break_day' => $numberTimeKeep);
    }
    public static function getNumberDate($start_date, $end_date)
    {
        $first_date = strtotime($start_date);
        $second_date = strtotime($end_date);
        $datediff = $first_date - $second_date;
        return floor($datediff / (60 * 60 * 24));
    }
}

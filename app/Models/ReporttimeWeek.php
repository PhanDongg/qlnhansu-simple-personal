<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ReporttimeWeek extends Model
{
    use HasFactory, BaseModel;

    public function reporttime()
    {
        return $this->belongsTo('App\Models\ReporttimeWeek', 'task_id', 'id');
    }

    protected $fillable = [
        'id',
        'task_id',
        'name',
        'status',
        'username',
        'user_time',
        'total_time',
        'total_time_level',
        'time_rate'
    ];

    public $timestamps = false;
    /**
     * Tính số ngày công thực tế theo khoảng lương và số ngày nghỉ theo khoảng lương
     */
   
    public static function getNumberDate($start_date, $end_date)
    {
        $first_date = strtotime($start_date);
        $second_date = strtotime($end_date);
        $datediff = $first_date - $second_date;
        return floor($datediff / (60 * 60 * 24));
    }
}

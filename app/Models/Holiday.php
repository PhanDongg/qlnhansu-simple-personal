<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory,  BaseModel;

    public function category() {
        return $this->belongsTo('App\Models\Category', 'category_id', 'id');
    }

    protected $fillable = [
        'category_id',
        'number_day',
        'applicable_date',
        'end_date',
        'note',
        'day_of_week',
        'status',
    ];

    // get the day of the week
    public static function getDayOfWeek($dateWeek) {
        switch($dateWeek) {
            case '1':
                $weekday = 'Thứ hai';
                break;
            case '2':
                $weekday = 'Thứ ba';
                break;
            case '3':
                $weekday = 'Thứ tư';
                break;
            case '4':
                $weekday = 'Thứ năm';
                break;
            case '5':
                $weekday = 'Thứ sáu';
                break;
            case '6':
                $weekday = 'Thứ bảy';
                break;
            default:
                $weekday = 'Chủ nhật';
                break;
        }
        return $weekday;
    }
}


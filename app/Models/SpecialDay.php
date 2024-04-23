<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialDay extends Model
{
    const HAPPY_BIRTHDAY_MALE = 1;
    const HAPPY_BIRTHDAY_FEMALE = 2;
    const SPECIAL_DAY = 3;

    const HAPPY_BIRTHDAY_TITLE = 'Chúc mừng sinh nhật';
    const HAPPY_SPECIAL_DAY_TITLE = 'Chúc mừng ngày lễ ';

    const MALE = 1;
    const FEMALE = 2;

    const ALL = 0;

    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'id',
        'day',
        'month',
        'title',
        'sex',
        'congratulations',
        'type',
        'created_at',
        'updated_at',
    ];
}

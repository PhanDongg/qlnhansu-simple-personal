<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkDay extends Model
{
    use HasFactory, BaseModel;

    protected $fillable = [
        'id',
        'week',
        'month',
        'year',
        'applicable_date',
        'end_date',
        'number_day',
    ];
}

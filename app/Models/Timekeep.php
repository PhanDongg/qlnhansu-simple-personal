<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timekeep extends Model
{
    use HasFactory;

    public function employee() {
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
}

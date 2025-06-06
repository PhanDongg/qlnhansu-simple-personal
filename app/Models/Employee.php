<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Authenticatable
{

    const ACTIVE = 'Đang làm việc';

    use HasFactory,  BaseModel;
    public function diary() {
        return $this->hasMany( Diary::class,'employee_id','id');
    }

    public function salary() {
        return $this->hasMany('App\Models\Salary','employee_id','id');
    }

    public function timekeep() {
        return $this->hasMany('App\Models\Timekeep','employee_id','id');
    }
    protected $fillable = [
        'id',
        'name',
        'position',
        'phone',
        'date_of_birth',
        'email',
        'sex',
        'type_of_employee',
        'account_name',
        'account_number',
        'branch',
        'username',
        'apprentice_day',
        'probation_day',
        'official_day',
        'status',
        'employee_rate_time',
        'quit_job_day',
        'email_click_up',
        'working_department',
        'job_position',
    ];



    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $guarded = 'employee';

    public function scopeActive($query)
    {
        $query->where('status', $this::ACTIVE);
    }

}

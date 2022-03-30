<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory, BaseModel;

    const STATUS_ACTIVE = 1;
    const STATUS_NOT_ACTIVE = 0;

    public function employee()
    {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'id');
    }

    protected $fillable = [
        'id',
        'employee_id',
        'month',
        'year',
        'status',
        'approval_date',
        'data_salary',
    ];

    protected $appends = [
        'status_name',
    ];

    public static function getListEmployeeNeedCreateSalary($month, $year) {
        $listEmployee = Employee::select(['id', 'name'])->whereDoesntHave('salary', function ($q) use($month, $year) {
                    $q->where('month', $month)->where('year', $year);
                })->orderBy('name', 'DESC')->get();
        if ($listEmployee) {
            return $listEmployee;
        } else {
            return [];
        }
    }

    public function getStatusNameAttribute()
    {
        $status = [
            self::STATUS_ACTIVE => 'Đã duyệt',
            self::STATUS_NOT_ACTIVE => 'Chưa duyệt',
        ];
        return data_get($status, $this->status);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory;
    public function employee()
    {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'id');
    }

    protected $fillable = [
        'id',
        'employee_id',
        'month',
        'year',
        'data_salary',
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
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManageReview extends Model
{
    use HasFactory;

    protected $table = 'manage_review';

    public $timestamps = true;

    protected $fillable = [
        'id',
        'start_date',
        'end_date',
        'employee_id',
        'score_information',
        'salary',
        'targets',
        'apply_from_date',
        'reward',
        'evaluate',
        'average_annual_salary',
        'management_allowance',
        'total_annual_leave',
        'is_project_manager',
        'created_at',
        'updated_at',
    ];

    public function employee() {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'id');
    }

}

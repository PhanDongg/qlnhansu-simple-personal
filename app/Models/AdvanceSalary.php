<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdvanceSalary extends Model
{
    use HasFactory;

    const STATUS_WAIT_APPROVE = 0;
    const STATUS_APPROVE = 1;

    public function employee() {
        return $this->belongsTo('App\Models\Employee', 'employee_id', 'id');
    }

    protected $fillable = [
        'id',
        'employee_id',
        'date',
        'amount',
        'status',
        'note',
    ];
}

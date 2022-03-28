<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt_pay extends Model
{
    use HasFactory;
    protected $table = 'debt_pays';

    public function customer()
    {
        return $this->belongsTo('App\Models\Customers');
    }

    protected $fillable = [
        'customer_id',
        'money',
        'pay_type',
        'pay_date',
        'note',
        'status'
    ];
}

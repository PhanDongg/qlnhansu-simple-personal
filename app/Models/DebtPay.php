<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebtPay extends Model
{
    use HasFactory, BaseModel;

    protected $table = 'debt_pays';

    public function customer()
    {
        return $this->belongsTo('App\Models\Customer');
    }
    public function debtPaymentLogProduct()
    {
        return $this->hasMany('App\Models\DebtPaymentLogProduct','debt_pay_id','id');
    }

    protected $fillable = [
        'customer_id',
        'money',
        'pay_type',
        'pay_date',
        'note',
        'status',
        'total_share',
        'build_image'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory, BaseModel;
    protected $table = 'debts';

    public function customer()
    {
        return $this->belongsTo('App\Models\Customer');
    }

    public function debtPaymentLogProduct()
    {
        return $this->hasMany('App\Models\DebtPaymentLogProduct','debt_id','id');
    }

    protected $fillable = [
        'customer_id',
        'product_name',
        'total_price',
        'pay_type',
        'start_date',
        'end_date',
        'note',
        'status',
        'paid',
        'recurring_payments',
        'recurring_payment_date',
        'build_image'
    ];
}

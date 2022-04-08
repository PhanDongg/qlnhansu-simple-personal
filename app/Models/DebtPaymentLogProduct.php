<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebtPaymentLogProduct extends Model
{
    use HasFactory;
    protected $table = 'debt_payment_log_products';

    public function debt()
    {
        return $this->belongsTo('App\Models\Debt');
    }
    public function debtPay()
    {
        return $this->belongsTo('App\Models\DebtPay');
    }

    protected $fillable = [
        'debt_id',
        'debt_pay_id',
        'date_log',
        'money'
    ];
}

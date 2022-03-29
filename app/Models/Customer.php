<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';

    public function debt()
    {
        return $this->hasMany('App\Models\Debt');
    }

    public function mails()
    {
        return $this->hasMany('App\Models\Email');
    }

    public function debtPay()
    {
        return $this->hasMany(DebtPay::class, 'id', 'customer_id');
    }

    protected $fillable = [
        'id',
        'name',
        'phone',
        'email',
        'skype',
        'address',
        'potential',
        'file'
    ];
}

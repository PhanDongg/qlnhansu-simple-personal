<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Nette\Schema\Elements\Base;

class Customer extends Model
{
    use HasFactory, BaseModel;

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
        return $this->hasMany(DebtPay::class);
    }

    protected $fillable = [
        'id',
        'name',
        'phone',
        'zalo',
        'email',
        'skype',
        'address',
        'potential',
        'file'
    ];
}

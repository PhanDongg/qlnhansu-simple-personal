<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customers extends Model
{
    use HasFactory;
    protected $table = 'customers';


    public function debts()
    {
        return $this->hasMany('App\Models\Debts');
    }

    public function mails()
    {
        return $this->hasMany('App\Models\Mails');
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

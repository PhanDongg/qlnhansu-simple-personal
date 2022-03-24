<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mails extends Model
{
    use HasFactory;
    protected $table = 'mails';

    public function customer()
    {
        return $this->belongsTo('App\Models\Customers');
    }

    protected $fillable = [
        'id',
        'title',
        'content',
        'customer_id'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory, BaseModel;
    protected $table = 'mails';

    public function customer()
    {
        return $this->belongsTo('App\Models\Customer');
    }

    protected $fillable = [
        'id',
        'title',
        'content',
        'recipients',
        'customer_ids'
    ];
}

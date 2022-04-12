<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory,  BaseModel;

    public function category() {
        return $this->belongsTo('App\Models\Category', 'category_id', 'id');
    }

    protected $fillable = [
        'id',
        'category_id',
        'number_day',
        'applicable_date',
        'end_date',
        'note',
        'status',
    ];

}


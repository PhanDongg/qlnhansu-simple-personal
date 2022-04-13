<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public function holiday() {
        return $this->hasMany('App\Models\Holiday', 'category_id', 'id');
    }
    protected $fillable = [
        'id',
        'name',
    ];
}

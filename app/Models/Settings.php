<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    use HasFactory;
    public $timestamps = false;

    const ACTIVE = 1;

    protected $fillable = [
        'id',
        'key',
        'value',
        'status',
        'created_at',
        'updated_at',
    ];

    public function scopeActive($query)
    {
        $query->where('status', $this::ACTIVE);
    }

}

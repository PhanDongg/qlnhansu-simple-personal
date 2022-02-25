<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Luongthang extends Model
{
    use HasFactory;

    public function nhanvien() {
        return $this->belongsTo(Nhanvien::class);
    }

    protected $fillable = [
        'id',
        'nhanvien_id',
        'thang',
        'nam',
        'data_luong',
    ];
}

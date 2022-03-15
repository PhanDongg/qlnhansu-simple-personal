<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChamCong extends Model
{
    use HasFactory;

    public function nhanvien() {
        return $this->belongsTo('App\Models\NhanVien', 'nhanvien_id', 'id');
    }

    protected $fillable = [
        'id',
        'nhanvien_id',
        'thoi_gian_nghi',
        'so_ngay_nghi',
        'che_do_thai_san',
        'li_do_nghi',
    ];

    public $timestamps = false;
}

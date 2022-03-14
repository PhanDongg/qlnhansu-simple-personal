<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NhatKyLuong extends Model
{
    use HasFactory;
    public function nhanvien() {
        return $this->belongsTo('App\Models\NhanVien', 'nhanvien_id', 'id');
    }

    protected $table = 'nhat_ky_luongs';

     protected $fillable = [
        'id',
        'luong_thang',
        'nhanvien_id',
        'tro_cap_quan_ly',
        'bao_hiem',
        'quy_cong_doan',
        'so_ngay_nghi_phep',
        'luong_tb_nam_truoc',
        'ngay_ap_dung',
        'ngay_ket_thuc',
    ];
}

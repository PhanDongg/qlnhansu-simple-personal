<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nhanvien extends Model
{
    use HasFactory;
    public function nhatky() {
        return $this->hasMany(Nhatkyluong::class);
    }

    public function luongthang() {
        return $this->hasMany(Luongthang::class);
    }
    protected $table = 'nhanviens';

    protected $fillable = [
        'id',
        'ho_ten',
        'chuc_vu',
        'so_dien_thoai',
        'ngay_sinh','email',
        'loai_nhan_vien',
        'tenchu_taikhoan',
        'so_tai_khoan',
        'chi_nhanh',
        'ngay_hoc_viec',
        'ngay_thu_viec',
        'ngay_lam_chinh_thuc',
        'trang_thai_nhan_vien',
        'ngay_nghi_viec',

    ];


}

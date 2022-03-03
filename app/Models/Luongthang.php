<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuongThang extends Model
{
    use HasFactory;
    public function nhanvien()
    {
        return $this->belongsTo('App\Models\NhanVien', 'nhanvien_id', 'id');
    }

    protected $fillable = [
        'id',
        'nhanvien_id',
        'thang',
        'nam',
        'data_luong',
    ];

    public static function getListEmployeeNeedCreateSalary($month, $year) {
        $listEmployee = NhanVien::select(['id', 'ho_ten'])->whereDoesntHave('luongthang', function ($q) use($month, $year) {
                    $q->where('thang', $month)->where('nam', $year);
                })->orderBy('ho_ten', 'DESC')->get();
        if ($listEmployee) {
            return $listEmployee;
        } else {
            return [];
        }
    }
}

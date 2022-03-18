<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNhanViensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nhan_viens', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ho_ten');
            $table->string('chuc_vu');
            $table->string('so_dien_thoai');
            $table->date('ngay_sinh');
            $table->string('email');
            $table->string('loai_nhan_vien');
            $table->string('tenchu_taikhoan');
            $table->string('so_tai_khoan');
            $table->string('chi_nhanh');
            $table->string('username');
            $table->string('password');
            $table->date('ngay_hoc_viec')->nullable();
            $table->date('ngay_thu_viec')->nullable();
            $table->date('ngay_lam_chinh_thuc')->nullable();
            $table->string('trang_thai_nhan_vien');
            $table->date('ngay_nghi_viec')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('nhan_viens');
    }
}

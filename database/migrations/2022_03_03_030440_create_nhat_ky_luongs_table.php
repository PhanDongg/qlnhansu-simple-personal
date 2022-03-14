<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNhatKyLuongsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nhat_ky_luongs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('luong_thang');
            $table->unsignedInteger('nhanvien_id');
            $table->string('tro_cap_quan_ly');
            $table->string('bao_hiem');
            $table->string('quy_cong_doan');
            $table->string('so_ngay_nghi_phep');
            $table->string('luong_tb_nam_truoc');
            $table->date('ngay_ap_dung');
            $table->date('ngay_ket_thuc');
            $table->foreign('nhanvien_id')->references('id')->on('nhan_viens');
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
        Schema::dropIfExists('nhat_ky_luongs');
    }
}

<?php

use App\Http\Controllers\AjaxController;
use App\Http\Controllers\LuongThangController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\NhatKyLuongController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;
use App\Models\LuongThang;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Example Routes
Route::view('/', 'landing');
Route::match(['get', 'post'], '/dashboard', function(){
    return view('dashboard');
});
Route::view('/pages/slick', 'pages.slick');
Route::view('/pages/datatables', 'pages.datatables');
Route::view('/pages/blank', 'pages.blank');

Route::view('/pages/addNhanvien', 'pages.nhanvien.addNhanvien');


Route::get('create', [PDFController::class, 'index']);


use Dompdf\Dompdf;

Route::get('create/export/{id}', function($id) {
    $luongthang = LuongThang::find($id);
    $data = json_decode($luongthang->data_luong);
     // instantiate and use the dompdf class
     $month = $luongthang->thang;
     $dompdf = new Dompdf();
    // dd($month);
     $dompdf->loadHtml(view('pdf', ['luongthang' => $luongthang, 'data' => $data]));
     // (Optional) Setup the paper size and orientation
     $dompdf->setPaper('A4', 'portrait');

     // Render the HTML as PDF
     $dompdf->render();

     // Output the generated PDF to Browser
     $dompdf->stream('Thongbaoluongthang'.$month, ['Attachment' => false]);
});

// route resource
Route::resource('nhanvien', NhanVienController::class);
Route::resource('nhatkyluong', NhatKyLuongController::class);
Route::resource('luongthang', LuongThangController::class);
Route::get('get-luong-thang', [LuongThangController::class, 'getNV'])->name('getLuong');
Route::get('get-nhan-vien', [NhatKyLuongController::class, 'getNV'])->name('getNhanVien');

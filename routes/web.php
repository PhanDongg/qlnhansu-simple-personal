<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChamCongController;
use App\Http\Controllers\LuongThangController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\NhatKyLuongController;
use App\Http\Controllers\Pages\LoginController;
use App\Http\Controllers\Pages\StaffController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\UserController;
use App\Models\LuongThang;
use Dompdf\Dompdf;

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
Route::get('/', function() {
    return redirect()->route('login');
});
Route::get('/nhanvien-login', function() {
    return redirect()->route('nv.login');
});

Route::group(['prefix' => 'admin'], function() {
    Route::group(['middleware' => 'guest'], function() {
        Route::get('/login',[AuthController::class, 'getLogin'])->name('login');
        Route::post('/login',[AuthController::class, 'postLogin']);
        Route::get('/login-nhanvien',[LoginController::class, 'getLogin'])->name('nv.login');
        Route::post('/login-nhanvien',[LoginController::class, 'postLogin']);
    });
    Route::group(['middleware' => 'auth'], function() {
        Route::get('logout',[AuthController::class, 'logout'])->name('logout');
        // route resource
        Route::resource('nhanvien', NhanVienController::class);
        Route::resource('nhatkyluong', NhatKyLuongController::class);
        Route::resource('luongthang', LuongThangController::class);
        Route::resource('nguoidung', UserController::class);
        Route::resource('chamcong', ChamCongController::class);
        Route::get('get-luong-thang', [LuongThangController::class, 'getNV'])->name('getLuong');
        Route::get('get-number', [LuongThangController::class, 'getNB'])->name('getNumber');
        Route::get('get-nhan-vien', [NhatKyLuongController::class, 'getNV'])->name('getNhanVien');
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
        Route::get('create', [PDFController::class, 'index']);
        Route::get('/get-sendMail/{id}', [PDFController::class, 'sendMail'])->name('sendmail');
    });
    Route::group(['middleware' => 'auth:nhanvien'], function() {
        Route::get('logout-nhanvien',[LoginController::class, 'logout'])->name('nv.logout');
        Route::get('get-view-luongthang', [StaffController::class, 'viewLuong'])->name('viewLuong');
        Route::get('get-show-luongthang/{id}', [StaffController::class, 'show'])->name('showLuong');
        Route::get('get-view-nhatky', [StaffController::class, 'viewNhatKy'])->name('view.nhatky');
    });

});








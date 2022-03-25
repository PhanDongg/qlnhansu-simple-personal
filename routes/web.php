<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChamCongController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\LuongThangController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\NhanVienController;
use App\Http\Controllers\NhatKyLuongController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\SendMailController;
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

Route::group(['prefix' => 'admin'], function() {
    Route::group(['middleware' => 'guest'], function() {
        Route::get('/login',[AuthController::class, 'getLogin'])->name('login');
        Route::post('/login',[AuthController::class, 'postLogin']);

    });


    Route::group(['middleware' => 'auth'], function() {
        Route::get('logout',[AuthController::class, 'logout'])->name('logout');
        // route resource
        // DUC LUONG START
        Route::resource('nhanvien', NhanVienController::class);
        Route::resource('nhatkyluong', NhatKyLuongController::class);
        Route::resource('luongthang', LuongThangController::class);
        Route::resource('nguoidung', UserController::class);
        Route::resource('chamcong', ChamCongController::class);
        Route::get('get-luong-thang', [LuongThangController::class, 'getNV'])->name('getLuong');
        Route::get('get-number', [LuongThangController::class, 'getNB'])->name('getNumber');
        Route::get('get-nhan-vien', [NhatKyLuongController::class, 'getNV'])->name('getNhanVien');
        // DUCLUONG END

        // BACH START
        Route::resource('customer', CustomerController::class);
        Route::group(['prefix' => 'customer'], function (): void {
            Route::post('/search', [CustomerController::class, 'search'])->name('customer-search');
        });
        Route::resource('debt', DebtController::class);
        Route::group(['prefix' => 'debt'], function (): void {
            Route::post('/search', [DebtController::class, 'search'])->name('debt-search');
        });
        Route::resource('mail', MailController::class);
        Route::group(['prefix' => 'mail'], function (): void {
            Route::post('/search', [MailController::class, 'search'])->name('mail-search');
        });
        Route::post('send_mail', [SendMailController::class, 'send_mail'])->name('mail_send');
        // BACH END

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
});

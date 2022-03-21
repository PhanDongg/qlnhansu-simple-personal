<?php

use App\Http\Controllers\Admin\Auth\AuthController ;
use App\Http\Controllers\Admin\DiaryController ;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\TimekeepController;
use App\Http\Controllers\Pages\LoginController;
use App\Http\Controllers\Pages\StaffController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Admin\UserController;
use App\Models\LuongThang;
use App\Models\Salary;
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

        // Đăng nhập hệ thống quản trị
        Route::get('/login',[AuthController::class, 'getLogin'])->name('login');
        Route::post('/login',[AuthController::class, 'postLogin']);

        // Đăng nhập hệ thống nhân viên
        Route::get('/login-nhanvien',[LoginController::class, 'getLogin'])->name('nv.login');
        Route::post('/login-nhanvien',[LoginController::class, 'postLogin']);
    });
    Route::group(['middleware' => 'auth'], function() {

        // Đăng xuất quản trị
        Route::get('logout',[AuthController::class, 'logout'])->name('logout');

        // route resource
        Route::resource('employee', EmployeeController::class);

        Route::resource('diary', DiaryController::class);
        Route::get('get-employee', [DiaryController::class, 'getEmployee'])->name('getEmployee');

        Route::resource('salary', SalaryController::class);
        Route::get('salary-employee', [SalaryController::class, 'getEmployee'])->name('getEmployee');
        Route::get('get-number', [SalaryController::class, 'getNumber'])->name('getNumber');

        Route::resource('user', UserController::class);

        Route::resource('timekeep', TimekeepController::class);


        Route::get('create/export/{id}', function($id) {
            $salary = Salary::find($id);
            $dataSalary = json_decode($salary->data_salary);
             // instantiate and use the dompdf class
            $month = $salary->month;
            $dompdf = new Dompdf();
            // dd($month);
             $dompdf->loadHtml(view('pdf', ['salary' => $salary, 'dataSalary' => $dataSalary]));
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

        // Đăng xuất hệ thống nhân viên
        Route::get('logout-nhanvien',[LoginController::class, 'logout'])->name('nv.logout');

        Route::get('get-view-luongthang', [StaffController::class, 'viewLuong'])->name('viewLuong');
        Route::get('get-show-luongthang/{id}', [StaffController::class, 'show'])->name('showLuong');

        Route::get('get-view-nhatky', [StaffController::class, 'viewNhatKy'])->name('view.nhatky');
    });

});








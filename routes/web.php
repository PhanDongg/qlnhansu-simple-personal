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
use App\Models\LuongThang;
use App\Http\Controllers\Admin\DiaryController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\TimekeepController;
use App\Http\Controllers\Pages\LoginController;
use App\Http\Controllers\Pages\StaffController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkDayController;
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
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/nhanvien-login', function () {
    return redirect()->route('nv.login');
});

Route::group(['prefix' => 'admin'], function () {
    Route::group(['middleware' => 'guest'], function () {

        // Đăng nhập hệ thống quản trị
        Route::get('/login', [AuthController::class, 'getLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'postLogin']);

        // Đăng nhập hệ thống nhân viên
        Route::get('/login-employee', [LoginController::class, 'getLogin'])->name('nv.login');
        Route::post('/login-employee', [LoginController::class, 'postLogin']);
    });


    Route::group(['middleware' => 'auth'], function () {

        // Đăng xuất quản trị
        Route::get('logout', [AuthController::class, 'logout'])->name('logout');

        // route resource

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

        Route::get('create/export/{id}', function ($id) {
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
            $dompdf->stream('Thongbaoluongthang' . $month, ['Attachment' => false]);
        });

        Route::get('create', [PDFController::class, 'index']);
        Route::get('/get-sendMail/{id}', [PDFController::class, 'sendMail'])->name('sendmail');
        Route::get('/get-sendMailAll', [PDFController::class, 'sendMailAll'])->name('sendmailall');
    });
    Route::group(['middleware' => 'auth:employee'], function () {

        // Đăng xuất hệ thống nhân viên
        Route::get('logout-employee', [LoginController::class, 'logout'])->name('logout.employee');

        Route::get('get-view-salary', [StaffController::class, 'viewSalary'])->name('view.salary');
        Route::get('get-show-salary/{id}', [StaffController::class, 'showSalary'])->name('show.salary');

        Route::get('get-view-diary', [StaffController::class, 'viewDiary'])->name('view.diary');
    });
});

<?php

use App\Http\Controllers\Customer;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\SendMailController;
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
use App\Http\Controllers\Admin\WorkDayController;
use App\Http\Controllers\DebtPayController;
use App\Http\Controllers\EmailController;
use App\Http\Requests\DebtPayRequest;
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
        Route::get('logout',[AuthController::class, 'logout'])->name('logout');

        // route resource
        // BACH START
        Route::resource('customer', CustomerController::class);
        Route::group(['prefix' => 'customer'], function (): void {
            Route::post('/search', [CustomerController::class, 'search'])->name('customer-search');
        });
        Route::resource('debt', DebtController::class);
        /*Route::group(['prefix' => 'debt'], function (): void {
            Route::get('/', [DebtController::class, 'index'])->name('debt-list');
        });*/
        Route::resource('mail', EmailController::class);
        Route::group(['prefix' => 'mail'], function (): void {
            Route::post('/search', [EmailController::class, 'search'])->name('mail-search');
        });
        Route::resource('debt-pay', DebtPayController::class);

        Route::group(['prefix' => 'debt-pay'], function (): void {
            Route::post('/quick-search', [DebtPayController::class, 'searchAjax'])->name('searchAjax');
            Route::post('/search', [DebtPayController::class, 'search'])->name('paySearch');
        });
        Route::post('send-and-save', [SendMailController::class, 'sendAndSave'])->name('sendAndSave');
        Route::post('send-old-mail/{id}', [SendMailController::class, 'sendOldMail'])->name('sendOldMail');
        // BACH END
        Route::resource('employee', EmployeeController::class);

        // route resource
        Route::resource('employee', EmployeeController::class);
        Route::resource('diary', DiaryController::class);
        Route::get('get-employee', [DiaryController::class, 'getEmployee'])->name('getEmployee');
        Route::resource('salary', SalaryController::class);
        Route::post('update-salary/{id}', [SalaryController::class, 'update'])->name('salary.update');
        Route::get('salary-employee', [SalaryController::class, 'getEmployee'])->name('getEmployee');
        Route::get('get-number', [SalaryController::class, 'getNumber'])->name('getNumber');
        Route::get('change-status', [SalaryController::class, 'changeStatus'])->name('change.status');
        Route::resource('user', UserController::class);
        Route::resource('timekeep', TimekeepController::class);
        Route::resource('workday', WorkDayController::class);
        Route::get('get-workday', [WorkDayController::class, 'getWorkDay'])->name('get.workday');

        Route::get('create/export/{id}', function ($id) {
            $salary = Salary::find($id);
            $dataSalary = json_decode($salary->data_salary);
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

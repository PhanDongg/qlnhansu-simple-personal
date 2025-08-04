<?php

use App\Http\Controllers\Admin\AdvanceSalaryController;
use App\Http\Controllers\Admin\Auth\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DiaryController;
use App\Http\Controllers\Admin\DiaryWorkAtHomeController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\EmployeePerformanceWeeklyController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\ManageReviewController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SpecialDayController;
use App\Http\Controllers\Admin\TimekeepController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkDayController;
use App\Http\Controllers\Admin\ReporttimeWeekController;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\DebtPayController;
use App\Http\Controllers\DebtPaymentLogProduct;
use App\Http\Controllers\DebtPaymentLogProductController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\Pages\LoginController;
use App\Http\Controllers\Pages\StaffController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\SendMailController;
use App\Models\Salary;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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
//For admin


Route::get('/admin', function () {
    if (!Auth::check()) {
        return redirect()->route('login-admin');
    }
    return redirect()->intended('/admin/employee');
});

Route::group(['prefix' => 'admin'], function () {
    Route::get('/login', [AuthController::class, 'getLogin'])->name('login-admin');
    // Đăng nhập hệ thống quản trị
    Route::post('/login', [AuthController::class, 'postLogin']);

    Route::group(['middleware' => 'auth'], function () {
        // Đăng xuất quản trị
        Route::get('admin-logout', [AuthController::class, 'logout'])->name('logout.admin');

        // route resource


        // route resource
        Route::resource('employee', EmployeeController::class);
        Route::get('delete-all-employee', [EmployeeController::class, 'deleteAll'])->name('delete.employee');
        Route::get('/export-employee', [EmployeeController::class, 'export'])->name('employee.export');
        Route::get('/export-leave-diary/{year}', [EmployeeController::class, 'exportLeaveDiary'])->name('employee.export-leave-diary');

        Route::resource('holiday', HolidayController::class);
        Route::get('delete-all-holiday', [HolidayController::class, 'deleteAll'])->name('delete.holiday');


        Route::resource('category', CategoryController::class);

        Route::resource('diary', DiaryController::class);
        Route::get('diary-create-employee', [DiaryController::class, 'getEmployee'])->name('diary.employee');
        Route::get('diary-edit-employee', [DiaryController::class, 'getEditEmployee'])->name('diary.edit.employee');
        Route::get('delete-all-diary', [DiaryController::class, 'deleteAll'])->name('delete.diary');
        Route::get('get-benefits-info', [DiaryController::class, 'getBenefitsInfo'])->name('get-benefits-info');

        Route::resource('advance-salary', AdvanceSalaryController::class);
        Route::get('advance-salary-create-employee', [AdvanceSalaryController::class, 'getEmployee'])->name('advance-salary.employee');
        Route::get('delete-all-advance-salary', [AdvanceSalaryController::class, 'deleteAll'])->name('delete.advance-salary');
        Route::get('get-total-advance', [AdvanceSalaryController::class, 'getTotalAdvance'])->name('getTotalAdvance');

        Route::resource('diary-work-at-home', DiaryWorkAtHomeController::class);
        Route::get('work-at-home-get-employee', [DiaryWorkAtHomeController::class, 'getEmployee'])->name('diary-work-at-home.employee');
        Route::get('delete-all-work-at-home', [DiaryWorkAtHomeController::class, 'deleteAll'])->name('delete.diary-work-at-home');
        Route::get('export-work-at-home', [DiaryWorkAtHomeController::class, 'export'])->name('export.diary-work-at-home');
        Route::get('sync-clickup', [DiaryWorkAtHomeController::class, 'syncClickup'])->name('diary-work-at-home.sync-clickup');

        Route::resource('salary', SalaryController::class);
        Route::get('salary-employee', [SalaryController::class, 'getEmployee'])->name('getEmployee');
        Route::get('get-number', [SalaryController::class, 'getNumber'])->name('getNumber');
        Route::get('change-status', [SalaryController::class, 'changeStatus'])->name('change.status');
        Route::get('check-all-articles', [SalaryController::class, 'checkArticles'])->name('checkArticles');
        Route::get('check-delete', [SalaryController::class, 'deleteAll'])->name('checkDelete');
        Route::get('export-salary', [SalaryController::class, 'export'])->name('export.salary');

        Route::resource('user', UserController::class);
        Route::get('delete-all-user', [UserController::class, 'deleteAll'])->name('delete.user');

        Route::resource('timekeep', TimekeepController::class);
        Route::get('delete-all-timekeep', [TimekeepController::class, 'deleteAll'])->name('delete.timekeep');
        Route::post('export', [TimekeepController::class, 'export'])->name('timekeep.export');

        Route::resource('workday', WorkDayController::class);
        Route::get('get-workday', [WorkDayController::class, 'getWorkDay'])->name('get.workday');
        Route::get('delete-all-workday', [WorkDayController::class, 'deleteAll'])->name('delete.workday');
        Route::get('export-workday', [WorkDayController::class, 'export'])->name('export.workday');
        Route::get('export-workday-year', [WorkDayController::class, 'exportByYear'])->name('export.workday.year');
        Route::get('auto-insert', [WorkDayController::class, 'autoInsert'])->name('auto.insert.workday');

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

        // BACH START
        Route::resource('customer', CustomerController::class);
        Route::group(['prefix' => 'customer'], function (): void {
            Route::post('/search', [CustomerController::class, 'searchAjax'])->name('customerSearchAjax');
            Route::post('/drop', [CustomerController::class, 'dropAjax'])->name('customerDropAjax');
            Route::get('/export/{ids}', [CustomerController::class, 'export'])->name('export.customer');
        });

        Route::resource('debt', DebtController::class);
        Route::group(['prefix' => 'debt'], function (): void {
            Route::post('/search', [DebtController::class, 'searchAjax'])->name('debtSearchAjax');
            Route::post('/drop', [DebtController::class, 'dropAjax'])->name('debtDropAjax');
            Route::get('/export/{ids}', [DebtController::class, 'export'])->name('export.debt');
        });

        Route::resource('mail', EmailController::class);
        Route::group(['prefix' => 'mail'], function (): void {
            Route::post('/search-title-ajax', [EmailController::class, 'searchAjax'])->name('mailSearchAjax');
            Route::post('/drop', [EmailController::class, 'dropAjax'])->name('mailDropAjax');
            Route::post('/get-customer-ids', [EmailController::class, 'getCustomerIds'])->name('getCustomerIds');
            Route::post('/get-customer-name', [EmailController::class, 'getCustomerName'])->name('getCustomerName');
        });

        Route::resource('debt-pay', DebtPayController::class);
        Route::group(['prefix' => 'debt-pay'], function (): void {
            Route::get('/quick-update/{id}', [DebtPayController::class, 'quickUpdate'])->name('quickUpdate');
            Route::post('/quick-search', [DebtPayController::class, 'searchAjax'])->name('debtPaySearchAjax');
            Route::post('/drop', [DebtPayController::class, 'dropAjax'])->name('debtPayDropAjax');
            Route::get('/export/{ids}', [DebtPayController::class, 'export'])->name('export.debt-pay');
        });

        Route::resource('payment', DebtPaymentLogProductController::class);
        Route::group(['prefix' => 'payment'], function (): void {
            Route::post('/drop', [DebtPaymentLogProductController::class, 'dropAjax'])->name('debtPaymentDropAjax');
            Route::get('/getListDebtPayByCustomerId/{customerId}', [DebtPaymentLogProductController::class, 'getListDebtPayByCustomerId'])->name('getListDebtPayByCustomerId');
            Route::post('/DebtAllocation', [DebtPaymentLogProductController::class, 'debtAllocation'])->name('debtAllocation');
        });

        Route::post('send-and-save', [SendMailController::class, 'sendAndSave'])->name('sendAndSave');
        Route::post('send-old-mail/{id}', [SendMailController::class, 'sendOldMail'])->name('sendOldMail');
        Route::post('send-debt-mail', [SendMailController::class, 'sendDebtMail'])->name('sendDebtMail');
        // BACH END

        Route::group(['prefix' => 'settings'], function (): void {
            Route::get('/index', [SettingsController::class, 'index'])->name('setting.index');
            Route::get('/create', [SettingsController::class, 'create'])->name('setting.create');
            Route::post('/store', [SettingsController::class, 'store'])->name('setting.store');
            Route::get('/edit/{id}', [SettingsController::class, 'edit'])->name('setting.edit');
            Route::post('/update/{id}', [SettingsController::class, 'update'])->name('setting.update');
            Route::delete('/destroy/{id}', [SettingsController::class, 'destroy'])->name('setting.destroy');
        });

        Route::group(['prefix' => 'special-days'], function (): void {
            Route::get('/index', [SpecialDayController::class, 'index'])->name('special-days.index');
            Route::get('/create', [SpecialDayController::class, 'create'])->name('special-days.create');
            Route::post('/store', [SpecialDayController::class, 'store'])->name('special-days.store');
            Route::get('/edit/{id}', [SpecialDayController::class, 'edit'])->name('special-days.edit');
            Route::post('/update/{id}', [SpecialDayController::class, 'update'])->name('special-days.update');
            Route::delete('/destroy/{id}', [SpecialDayController::class, 'destroy'])->name('special-days.destroy');
        });
        Route::post('ckeditor/upload', [SpecialDayController::class, 'upload'])->name('ckeditor.upload');

        Route::group(['prefix' => 'employee-performance-weekly'], function (): void {
            Route::get('/index', [EmployeePerformanceWeeklyController::class, 'index'])->name('employee-performance-weekly.index');
            Route::post('/import', [EmployeePerformanceWeeklyController::class, 'import'])->name('employee-performance-weekly.import');
            Route::delete('/destroy/{id}', [EmployeePerformanceWeeklyController::class, 'destroy'])->name('employee-performance-weekly.destroy');
            Route::get('/edit/{id}', [EmployeePerformanceWeeklyController::class, 'edit'])->name('employee-performance-weekly.edit');
            Route::put('/update/{id}', [EmployeePerformanceWeeklyController::class, 'update'])->name('employee-performance-weekly.update');
            Route::get('/delete-all', [EmployeePerformanceWeeklyController::class, 'deleteAll'])->name('employee-performance-weekly.delete');
        });


        Route::prefix('manage-review')->group(function () {
            Route::get('/index', [ManageReviewController::class, 'index'])->name('manage-review.index');
            Route::get('/create', [ManageReviewController::class, 'create'])->name('manage-review.create');
            Route::post('/store', [ManageReviewController::class, 'store'])->name('manage-review.store');
            Route::get('/edit/{id}', [ManageReviewController::class, 'edit'])->name('manage-review.edit');
            Route::post('/update/{id}', [ManageReviewController::class, 'update'])->name('manage-review.update');
            Route::delete('/destroy/{id}', [ManageReviewController::class, 'destroy'])->name('manage-review.destroy');
            Route::get('/export/{id}', [ManageReviewController::class, 'export'])->name('manage-review.export');
            Route::get('/send-mail/{id}', [ManageReviewController::class, 'reviewSendMail'])->name('manage-review.send.mail');
            Route::get('/delete-all', [ManageReviewController::class, 'deleteAll'])->name('manage-review.delete');
            Route::get('/send-all-mails', [ManageReviewController::class, 'sendMails'])->name('manage-review.send-mails');
        });

        //reporttime week
        Route::resource('reporttime', ReporttimeWeekController::class);
        Route::get('fetch-reporttime-data', [ReporttimeWeekController::class, 'fetchApiData'])->name('fetch.reporttime.data');
        Route::get('fetch-reporttime-week', [ReporttimeWeekController::class, 'fetchApiDataWeek'])->name('fetch.reporttimeweek.data');
        Route::get('delete-all-reporttime', [ReporttimeWeekController::class, 'deleteAll'])->name('delete.reporttime');
        Route::get('/admin/reporttime-week/weeks', [ReporttimeWeekController::class, 'fetchApiDataWeek']);
        Route::get('export-reporttime', [ReporttimeWeekController::class, 'export'])->name('export.reporttime');
        Route::any('/save-reporttime', [ReporttimeWeekController::class, 'saveReportTime'])->name('save.reporttime');
        
        

    });
});
// For front-end
Route::get('/', function () {
    if (!Auth::guard('employee')->check()) {
        return redirect()->route('nv.login');
    }
    return redirect()->route('view.salary');
});

// Đăng nhập hệ thống nhân viên
Route::get('/login-employee', [LoginController::class, 'getLogin'])->name('nv.login');
Route::post('/login-employee', [LoginController::class, 'postLogin']);

Route::group(['middleware' => 'employee'], function () {
    // Đăng xuất hệ thống nhân viên
    Route::get('logout-employee', [LoginController::class, 'logout'])->name('logout.employee');
    Route::get('view-salary', [StaffController::class, 'viewSalary'])->name('view.salary');
    Route::get('view-diary', [StaffController::class, 'viewDiary'])->name('view.diary');

    Route::get('edit-password', [StaffController::class, 'editPassword'])->name('edit.password');

    Route::get('view-salary-pdf/{id}', function ($id) {

        $data = Auth::guard('employee')->user()->salary->where('id', $id);
        if (count($data)) {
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
        } else {
            return view('system.403');
        }
    });

    Route::get('view-holiday', [StaffController::class, 'viewHoliday'])->name('view.holiday');
    Route::get('detail-holiday/{id}', [StaffController::class, 'showHoliday'])->name('show.holiday');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('mail-debt', function () {
    return view('admin/mails/sendDebtMail');
});

<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PDFController extends Controller
{
    protected $PDF;
    public function __construct(PDF $PDF)
    {
        $this->PDF = $PDF;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        return view('pdf-view');
    }

    public function sendMail($id) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $salary = Salary::find($id);
        $data_salary = json_decode($salary->data_salary);
        $data["email"] = $salary->employee->email;
        $data["month"] = $salary->month;
        $data["name"] = $salary->employee->name;
        $data["sex"] = $salary->employee->sex;
        $data['approval_date'] = $salary->approval_date;
        $data["type_of_employee"] = $salary->employee->type_of_employee ;
        $data["year"] = $salary->year;
        $data["work_day"] = $data_salary->work_day;
        $data["paid_leave"] = $data_salary->paid_leave ;
        $data["unpaid_leave"] = $data_salary->unpaid_leave ;
        $data["overtime_pay"] = $data_salary->overtime_pay ;
        $data["project_manager_salary"] = $data_salary->project_manager_salary ;
        $data["improvised"] = $data_salary->improvised ;
        $data['bonus_work_result'] = $data_salary->bonus_work_result;
        $data['note_bonus_work_result'] = $data_salary->note_bonus_work_result ?? null;
        $data["month_salary"] = $data_salary->month_salary;
        $data["total_salary"] = $data_salary->total_salary ;
        $data["total_subsidy"] = $data_salary->total_subsidy ;
        $data["other_benefits"] = $data_salary->other_benefits ?? null;
        $data["other_benefits_note"] = $data_salary->other_benefits_note ?? null;
        $data["leave_salary"] = $data_salary->leave_salary ;
        $data['note_l1'] = $data_salary->note_l1;
        $data["insurance"] = $data_salary->insurance ;
        $data["union_fund"] = $data_salary->union_fund ;
        $data["received_salary"] = $data_salary->received_salary;
        $data["salary_last_year"] = $data_salary->salary_last_year;
        $month = $salary->month;
        $year = $salary->year;
        $name = $salary->employee->name;
        $pdf = PDF::loadView('mails.mail',  $data)->setOptions(['defaultFont' => 'sans-serif']);
        $title = "Thông báo lương tháng $month/$year";
        $noti = "thong-bao-luong.$month$year-$name.pdf";
        try {
            Mail::send('sendMails',$data,function($message)  use($data, $pdf,$noti,$title) {
//                $message->from(env('ADMIN_SENDER_EMAIL', 'hrm.fgctechlution@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))->to($data['email'])
                $message->from('anhtuancntt3@gmail.com', 'Test')->to('anhtuancntt3@gmail.com')
                        ->subject($title)
                        ->attachData($pdf->output(), "$noti");
            });
            return redirect()->back()->with('success', 'Gửi mail thành công');
        }
        catch (\Exception $e){
            throw $e;
        }
    }

    public function sendMailAll(Request $request) {
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $ids = $request->options;

        $salary = Salary::find($ids);
        try {
            foreach($salary as $sa) {
            $data_salary= json_decode($sa->data_salary);
            $data["email"] = $sa->employee->email;
            $data["month"] = $sa->month;
            $data["name"] = $sa->employee->name;
            $data["sex"] = $sa->employee->sex;
            $data['approval_date'] = $sa->approval_date;
            $data["type_of_employee"] = $sa->employee->type_of_employee ;
            $data["year"] = $sa->year;
            $data["work_day"] = $data_salary->work_day;
            $data["paid_leave"] = $data_salary->paid_leave ;
            $data["unpaid_leave"] = $data_salary->unpaid_leave ;
            $data["overtime_pay"] = $data_salary->overtime_pay ;
            $data["project_manager_salary"] = $data_salary->project_manager_salary ;
            $data["improvised"] = $data_salary->improvised ;
            $data['bonus_work_result'] = $data_salary->bonus_work_result ?? null;
            $data["month_salary"] = $data_salary->month_salary;
            $data["total_salary"] = $data_salary->total_salary ;
            $data["total_subsidy"] = $data_salary->total_subsidy ;
            $data["other_benefits"] = $data_salary->other_benefits ?? null;
            $data["other_benefits_note"] = $data_salary->other_benefits_note ?? null;
            $data["leave_salary"] = $data_salary->leave_salary ;
            $data['note_l1'] = $data_salary->note_l1;
            $data["insurance"] = $data_salary->insurance ;
            $data["union_fund"] = $data_salary->union_fund ;
            $data["received_salary"] = $data_salary->received_salary;
            $data["salary_last_year"] = $data_salary->salary_last_year;
            // dd($data);
            $month = $sa->month;
            $year = $sa->year;
            $name = $sa->employee->name;
            $pdf = PDF::loadView('mails.mail',  $data)->setOptions(['defaultFont' => 'sans-serif']);
            $title = "Thông báo lương tháng $month/$year";
            $noti = "thong-bao-luong.$month$year-$name.pdf";
                Mail::send('sendMails',$data,function($message)  use($data, $pdf,$noti,$title) {
                    $message->from(env('ADMIN_SENDER_EMAIL', 'hrm.fgctechlution@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))
                            ->to($data['email'])
                            ->subject($title)
                            ->attachData($pdf->output(), "$noti");
                });
            }
            return response()->json(['Gửi mail thành công']);
        }
        catch (\Exception $e){
            //throw $e;
            return response()->json($e);
        }

    }
}

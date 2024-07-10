<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\ManageReview;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class ManageReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $builder = ManageReview::select();

        $employee = Employee::select(['id', 'name'])
            ->orderBy('status', 'desc')
            ->orderBy('name', 'asc')
            ->get();
        if ($request->name) {
            $builder->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        if ($request->start_date and $request->end_date) {
            $start_date = date("Y-m-d", strtotime($request->start_date));
            $end_date = date("Y-m-d", strtotime($request->end_date));
            $builder->where([['start_date', '>=', $start_date], ['start_date', '<=', $end_date]]);
        }

        $manageReviews = $builder->orderBy('created_at', 'desc')->paginate(env('LIMIT_RECORD_PAGE', 20));
//        $manageReviews = ManageReview::all();
        return view('admin.manage-review.list',compact('manageReviews','employee'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        return view('admin.manage-review.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $manageReviewRequest = $request->all();


        $manageReviewRequest['is_project_manager'] = $request->get('is_project_manager') == 'on'?1:0;
        $realTimeOutsource = $request->get('real-time-outsource');
        $realTimeEditOutsource = $request->get('real-time-edit-outsource');
        $realTimeLocal = $request->get('real-time-local');
        $realTimeEditLocal = $request->get('real-time-edit-local');
        $scoreTargets = $request->get('score-targets');
        $totalTime = $request->get('total-time');
        $monthList = $request->get('month');

        $totalTargets = $request->get('total-targets');
        $totalRealTimeOutsource = $request->get('total-real-time-outsource');
        $totalRealTimeEditOutsource = $request->get('total-real-time-edit-outsource');
        $totalRealTimeLocal = $request->get('total-real-time-local');
        $totalRealTimeEditLocal = $request->get('total-real-time-edit-local');
        $totalScoreInformation = $request->get('total-score-information');

        $scoreInformationList = array();

        foreach ($scoreTargets as $key => $month){
            $scoreInformationList[] = [
                'month' => $monthList[$key],
                'score_targets' => $month,
                'real_time_outsource' => $realTimeOutsource[$key],
                'real_time_edit_outsource' => $realTimeEditOutsource[$key],
                'real_time_local' => $realTimeLocal[$key],
                'real_time_edit_local' => $realTimeEditLocal[$key],
                'total_time' => $totalTime[$key],
            ];
        }

        $scoreInformationList[] = [
            'total_targets' => $totalTargets,
            'total_real_time_outsource' => $totalRealTimeOutsource,
            'total_real_time_edit_outsource' => $totalRealTimeEditOutsource,
            'total_real_time_local' => $totalRealTimeLocal,
            'total_real_time_edit_local' => $totalRealTimeEditLocal,
            'total_score_information' => $totalScoreInformation
        ];

        $manageReviewRequest['score_information'] = json_encode($scoreInformationList);

        $manageReview = ManageReview::create($manageReviewRequest);
        if ($manageReview) {
            return redirect()->back()->with('success', 'Tạo mới thành công');
        } else {
            return redirect()->back()->with('error', 'Tạo mới review không thành công');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $manageReview = ManageReview::find($id);
        $employee = Employee::active()->get();
        return view('admin.manage-review.edit', compact('manageReview','employee'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $manageReviewRequest['is_project_manager'] = $request->get('is_project_manager') == 'on'?1:0;
        $realTimeOutsource = $request->get('real-time-outsource');
        $realTimeEditOutsource = $request->get('real-time-edit-outsource');
        $realTimeLocal = $request->get('real-time-local');
        $realTimeEditLocal = $request->get('real-time-edit-local');
        $scoreTargets = $request->get('score-targets');
        $totalTime = $request->get('total-time');
        $monthList = $request->get('month');

        $totalTargets = $request->get('total-targets');
        $totalRealTimeOutsource = $request->get('total-real-time-outsource');
        $totalRealTimeEditOutsource = $request->get('total-real-time-edit-outsource');
        $totalRealTimeLocal = $request->get('total-real-time-local');
        $totalRealTimeEditLocal = $request->get('total-real-time-edit-local');
        $totalScoreInformation = $request->get('total-score-information');

        $scoreInformationList = array();

        foreach ($scoreTargets as $key => $month){
            $scoreInformationList[] = [
                'month' => $monthList[$key],
                'score_targets' => $month,
                'real_time_outsource' => $realTimeOutsource[$key],
                'real_time_edit_outsource' => $realTimeEditOutsource[$key],
                'real_time_local' => $realTimeLocal[$key],
                'real_time_edit_local' => $realTimeEditLocal[$key],
                'total_time' => $totalTime[$key],
            ];
        }

        $scoreInformationList[] = [
            'total_targets' => $totalTargets,
            'total_real_time_outsource' => $totalRealTimeOutsource,
            'total_real_time_edit_outsource' => $totalRealTimeEditOutsource,
            'total_real_time_local' => $totalRealTimeLocal,
            'total_real_time_edit_local' => $totalRealTimeEditLocal,
            'total_score_information' => $totalScoreInformation
        ];

        $manageReviewRequest['score_information'] = json_encode($scoreInformationList);
        $manageReviewRequest['start_date'] = $request->get('start_date');
        $manageReviewRequest['end_date'] = $request->get('end_date');
        $manageReviewRequest['salary'] = $request->get('salary');
        $manageReviewRequest['targets'] = $request->get('targets');
        $manageReviewRequest['apply_from_date'] = $request->get('apply_from_date');
        $manageReviewRequest['reward'] = $request->get('reward');
        $manageReviewRequest['evaluate'] = $request->get('evaluate');
        $manageReviewRequest['average_annual_salary'] = $request->get('average_annual_salary');
        $manageReviewRequest['management_allowance'] = $request->get('management_allowance');
        $manageReviewRequest['total_annual_leave'] = $request->get('total_annual_leave');
        $manageReviewRequest['employee_id'] = $request->get('employee_id');

        $manageReviewUpdated = ManageReview::findOrFail($id)->update($manageReviewRequest);

        if ($manageReviewUpdated) {
            return redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return redirect()->back()->with('error', 'Cập nhật không thành công');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        try {
            ManageReview::find($id)->delete();
            return Redirect()->back()->with('success', 'Xóa thành công');
        } catch (\Exception $e) {
            //throw $e;
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function export($id){

        $manageReview = ManageReview::find($id);

        $dompdf = new Dompdf();
        // dd($month);
        $dompdf->loadHtml(view('review-pdf', ['manageReview' => $manageReview]));
        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('A4', 'portrait');
        // Render the HTML as PDF
        $dompdf->render();
        // Output the generated PDF to Browser
        $dompdf->stream('ThongBaoReview', ['Attachment' => false]);

    }

    public function reviewSendMail($id){
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $manageReview = ManageReview::find($id);
        $startDade = Carbon::parse($manageReview->start_date);
        $endDate = Carbon::parse($manageReview->end_date);
        $quarter = $startDade->month == 1 ? 1 : 2;
        $data['manageReview'] = $manageReview;

        $pdf = PDF::loadView('review-pdf', $data)->setOptions(['defaultFont' => 'sans-serif']);
        $noti = "Review[quý {$quarter}].pdf";
        $title = "FGC Techlution - Review kết quả làm việc theo quý [{$startDade->format('d/m/Y')}] - [{$endDate->format('d/m/Y')}]";
        try {
            Mail::send('sendMailReview',$data,function($message)  use($data, $pdf,$noti,$title) {
                $message->from(env('ADMIN_SENDER_EMAIL', 'hrm.fgctechlution@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))->to($data['manageReview']->employee->email)
                    ->subject($title)
                    ->attachData($pdf->output(), "$noti");
            });
            return redirect()->back()->with('success', 'Gửi mail thành công');
        }
        catch (\Exception $e){
            throw $e;
        }
    }

    public function deleteAll(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $ids = $request->options;
        $manageReviews = ManageReview::find($ids);
        try {
            foreach ($manageReviews as $manageReview) {
                $manageReview->delete();
            }
            return response()->json("Xóa thành công một nhóm bản ghi được chọn");
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function sendMails(Request $request){
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $ids = $request->options;

        foreach ($ids as $id){
            $manageReview = ManageReview::find($id);
            $startDade = Carbon::parse($manageReview->start_date);
            $endDate = Carbon::parse($manageReview->end_date);
            $quarter = $startDade->month == 1 ? 1 : 2;
            $data['manageReview'] = $manageReview;

            $pdf = PDF::loadView('review-pdf', $data)->setOptions(['defaultFont' => 'sans-serif']);
            $noti = "Review[quý {$quarter}].pdf";
            $title = "FGC Techlution - Review kết quả làm việc theo quý [{$startDade->format('d/m/Y')}] - [{$endDate->format('d/m/Y')}]";

            try {
                Mail::send('sendMailReview',$data,function($message)  use($data, $pdf,$noti,$title) {
                    $message->from(env('ADMIN_SENDER_EMAIL', 'hrm.fgctechlution@gmail.com'), env('ADMIN_SENDER_NAME', 'Admin'))->to($data['manageReview']->employee->email)
                        ->subject($title)
                        ->attachData($pdf->output(), "$noti");
                });
            }
            catch (\Exception $e){
                throw $e;
            }
        }
        return response()->json("Gửi mail thành công");

    }

}

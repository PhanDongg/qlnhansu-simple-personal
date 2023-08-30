<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\ManageReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $employee = Employee::select(['id', 'name'])->get();
        $manageReviews = ManageReview::all();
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
}

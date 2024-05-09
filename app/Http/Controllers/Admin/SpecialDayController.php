<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecialDay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpecialDayController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $specialDays = SpecialDay::all();
        return view('admin.special-day.list',compact('specialDays'));
    }

    public function create()
    {
        return view('admin.special-day.add');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $specialDays = $request->all();
        if(isset($specialDays['date'])){
            list($day, $month) = explode('/', $specialDays['date']);
            $specialDays['day'] = $day;
            $specialDays['month'] = $month;
        }
        $specialDays = SpecialDay::create($specialDays);
        if ($specialDays) {
            return redirect()->back()->with('success', 'Tạo mới thành công');
        } else {
            return redirect()->back()->with('error', 'Tạo mới cài đặt không thành công');
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }
        $specialDay = SpecialDay::find($id);
        return view('admin.special-day.edit', compact('specialDay'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isAccountant()) {
            return view('errors.403');
        }

        $specialDay = $request->all();
        if(isset($specialDays['date'])){
            list($day, $month) = explode('/', $specialDay['date']);
            $specialDay['day'] = $day;
            $specialDay['month'] = $month;
        }
        $specialDay = SpecialDay::findOrFail($id)->update($specialDay);

        if ($specialDay) {
            return redirect()->back()->with('success', 'Cập nhật thành công');
        } else {
            return redirect()->back()->with('error', 'Cập nhật không thành công');
        }
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('upload')->move(public_path('media'), $fileName);

            $url = asset('media/' . $fileName);
            return response()->json(['fileName' => $fileName, 'uploaded'=> 1, 'url' => $url]);
        }
    }
}

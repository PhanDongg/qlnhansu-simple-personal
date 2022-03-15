<?php

namespace App\Http\Controllers;

use App\Models\ChamCong;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChamCongController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        // dd($request->all());
        if($request->input())
        {
            dd($request->all());
            $nhanviens = NhanVien::all();
            $count = 0;
             $lists = ChamCong::whereMonth('thoi_gian_nghi' , '=', $request->thang)
             ->whereYear('thoi_gian_nghi', '=', $request->nam)
             ->whereHas('Nhanvien', function($q) use($request){
                $q->where('ho_ten','like','%'.$request->input('name').'%');
            })
            ->orderby('id','desc')
            ->get();
            foreach($lists as $ls) {
                $count += $ls->so_ngay_nghi;
            }
            return view('pages.chamcong.list', compact('lists','nhanviens','count'))->with('thanhcong', $count);
        }
        else {
            $nhanviens = NhanVien::all();
            $lists = ChamCong::orderby('id','desc')->get();
            return view('pages.chamcong.list', compact('lists','nhanviens'));
        }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhanviens = NhanVien::all();
        return view('pages.chamcong.add', compact('nhanviens'));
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        try {
            ChamCong::create($request->all());
            return redirect()->back()->with('thanhcong', 'Tạo mới thành công');
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('thatbai', 'Tạo mới không thành công');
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
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $nhanviens = NhanVien::all();
        $item = ChamCong::find($id);
        return view('pages.chamcong.edit', compact('item', 'nhanviens'));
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
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        try {
            ChamCong::find($id)->update($request->all());
            return redirect()->back()->with('thanhcong', 'Cập nhật thành công');;
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('thatbai', 'Cập nhật không thành công');;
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
        //
        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        try {
            ChamCong::find($id)->delete($id);
            return redirect()->back()->with('thanhcong', 'Xóa thành công');;
        }
        catch(\Exception $e) {
            throw $e;
            return redirect()->back()->with('thatbai', 'Xóa không thành công');;
        }
    }
}

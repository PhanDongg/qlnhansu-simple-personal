<?php

namespace App\Http\Controllers;

use App\Http\Requests\NhanvienRequest;
use App\Http\Requests\NhanVienRequest as RequestsNhanVienRequest;
use App\Models\NhanVien;
use Illuminate\Http\Request;

class NhanVienController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if($request->input())
        {
            $nhanvien = NhanVien::where('ho_ten','like','%'.$request->input('name').'%')
            ->where('trang_thai_nhan_vien','like','%'.$request->input('trang_thai').'%')
            ->orderby('id','desc')
            ->paginate(10);
            return view('pages.nhanvien.list', ['nhanvien' => $nhanvien]);
        }
        else {
            $nhanvien = NhanVien::orderby('id','desc')->get();
            return view('pages.nhanvien.list', ['nhanvien' => $nhanvien]);
        }
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.nhanvien.add');
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NhanvienRequest $request)
    {
        $request->validated();
        $data = array();
        $data = request()->all();
        $nhanvien = NhanVien::create($data);
        if ($nhanvien) {
            return redirect()->back()->with('thanhcong', 'Tạo mới thành công');
        } else {
            return redirect()->back()->with('thanhcong', 'Tạo mới không thành công');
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
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $nhanvien = NhanVien::find($id);
        return view('pages.nhanvien.edit', ['nhanvien' => $nhanvien]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(NhanvienRequest $request, $id)
    {

        $request->validated();
        $data = array();
        $data = request()->all();
        $nhanvien = NhanVien::find($id)->update($data);
        if($nhanvien) {
            return redirect()->back()->with('thanhcong', 'Cập nhật thành công');
        } else {
            return redirect()->back()->with('thanhcong', 'Cập nhật không thành công');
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
        $id = intval($id);
        $nhanvienNK = NhanVien::find($id)->nhatky()->get();
        if(count($nhanvienNK)){
            return Redirect()->back()->with('thanhcong', 'Không thể xóa vì đang được sử dụng ở bảng khác');
        } else {
            NhanVien::find($id)->delete();
            return Redirect()->back()->with('thanhcong', 'Xóa thành công');
        }
    }

}

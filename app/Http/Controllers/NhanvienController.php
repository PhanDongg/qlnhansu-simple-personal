<?php

namespace App\Http\Controllers;

use App\Http\Requests\NhanvienRequest;
use App\Models\Nhanvien;
use Illuminate\Http\Request;

class NhanvienController extends Controller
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
            // dd($request->all());
            $nhanvien = Nhanvien::where('ho_ten','like','%'.$request->input('name').'%')
            ->where('trang_thai_nhan_vien','like','%'.$request->input('trang_thai').'%')
            ->orderby('id','desc')
            ->paginate(10);
            // dd($nhanvien);
            return view('pages.nhanvien.listNhanvien', ['nhanvien' => $nhanvien]);
        }
        else {
            $nhanvien = Nhanvien::orderby('id','desc')->get();
            return view('pages.nhanvien.listNhanvien', ['nhanvien' => $nhanvien]);
        }
        // dd($request->all());
        // $re = $request->all();
        // if($re == []) {

        // $nhanvien = Nhanvien::whereFullLike('ho_ten', 'tran van a')
        // ->whereFUllLIke('trang_thai_nhan_vien', 'Đang làm việc')
        // ->orderby('id','desc')
        // ->paginate(10);


    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //

        return view('pages.nhanvien.addNhanvien');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NhanvienRequest $request)
    {
        //
        // dd($request->all());
        $request->validated();
        $data = array();
        $data = request()->all();

        // dd($data);
        $nhanvien = Nhanvien::create($data);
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
        $nhanvien = Nhanvien::find($id);
        return view('pages.nhanvien.editNhanvien', ['nhanvien' => $nhanvien]);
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
        $data = array();
        $data = request()->all();
        $nhanvien = Nhanvien::find($id)->update($data);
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
        $nhanvienNK = Nhanvien::find($id)->nhatky()->get();
        // dd($nhanvienNK);
        if(count($nhanvienNK)){
            return Redirect()->back()->with('thanhcong', 'Không thể xóa vì đang được sử dụng ở bảng khác');
        } else {
            Nhanvien::find($id)->delete();
            return Redirect()->back()->with('thanhcong', 'Xóa thành công');
        }
    }
}

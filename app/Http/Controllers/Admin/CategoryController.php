<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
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

        $category = Category::all();
        return view('admin.category.list', compact('category'));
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

        $check = Category::where([ ['name', '=', $request->name]])->get();

        if(count($check)) {
            return  response()->json( ['error' => 'Danh mục đã tồn tại']);
        }
        else {
            $category = Category::create($request->all());
            if($category) {
                return response()->json( ['success' =>'Tạo mới thành công']);
            }
            else {
                return response()->json( ['error' => 'Tạo mới thất bại']);
            }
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

        $user = Auth::user();
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $category = Category::findOrFail($id);
        return response()->json(['data' => $category]);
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }
        $check = Category::where('name', '=', $request->name)
        ->where('id', '!=', $id)->get();

        if(count($check)) {
            return response()->json( ['error'=> 'Danh mục đã tồn tại!']);
        }
        else {
            $category = Category::find($id)->update($request->all());
            if($category) {
                return response()->json( ['success' => 'Cập nhật thành công']);
            }
            else {
                return response()->json(['error' => 'Cập nhật thất bại']);
            }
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
        if(!$user->isAdmin() && !$user->isAccountant()){
            return view('errors.403');
        }

        $check = Category::find($id)->holiday()->get();
        if(count($check)) {
            return redirect()->back()->with('error', 'Xóa thất bại. Danh mục đang được sử dụng!');
        }
        else {
            $delete =    Category::find($id)->delete($id);
            if($delete) {
               return redirect()->back()->with('success', 'Xóa thành công');
           }
           else {
               return redirect()->back()->with('error', 'Xóa thất bại');
           }
        }
    }
}

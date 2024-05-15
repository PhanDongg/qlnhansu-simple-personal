<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\Customer as ModelsCustomer;
use App\Models\Email;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    public function __construct()
    {
        $this->middleware(function($request,$next){
            if (session('success')) {
                Alert::success(session('success'));
            }

            if (session('error')) {
                Alert::error(session('error'));
            }

            return $next($request);
        });
    }
    public function searchNameAjax($request)
    {
        $query = $request->get('query');
        $file = $request->get('file');
        if ($request) {
            $search_data = ModelsCustomer::take(10);
            if ($query) {
                $search_data = $search_data->where('name', 'like', "%$query%");
            }
            if ($file != null && $file != 2) {
                $search_data = $search_data->where('file', $file);
            } else if ($file == 2) {
                $search_data = $search_data->all();
            }
            $search_data = $search_data->select('id', 'name')->get();
            return json_encode($search_data);
        }
    }
    public function searchTitleAjax($request)
    {
        if ($query = $request->get('query')) {
            $search_data = Email::where('title', 'like', "%$query%")->take(10)->get();
            return json_encode($search_data);
        }
    }
    public function searchGroupCustomers($request)
    {
        $query = $request->get('query');

        if ($query == 2) {
            $customers = ModelsCustomer::select('name', 'id')->take(10)->get();
        } else {
            $customers = ModelsCustomer::where('file', $query)->take(10)->select('name', 'id')->get();
        }
        return json_encode($customers);
    }

    public function upload(Request $request)
    {
        if ($request->hasFile('build_image')) {
            $originName = $request->file('build_image')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('build_image')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('build_image')->move(public_path('media'), $fileName);

            $url = asset('media/' . $fileName);
            return $url;
        }
    }
}

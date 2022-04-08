<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use RealRashid\SweetAlert\Facades\Alert;

use App\Http\Controllers\Customer;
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
        if ($query = $request->get('query')) {

            $search_data = ModelsCustomer::where('name', 'like', "%$query%")->select('id', 'name')->take(10)->get();
            // dd($search_data);
            return json_encode($search_data);
        }
    }
    public function searchTitleAjax($request)
    {
        if ($query = $request->get('query')) {

            $search_data = Email::where('title', 'like', "%$query%")->take(10)->get();
            // dd($search_data);
            return json_encode($search_data);
        }
    }
}

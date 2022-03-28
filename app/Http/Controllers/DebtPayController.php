<?php

namespace App\Http\Controllers;

use App\Models\Debt_pay;
use Illuminate\Http\Request;

class DebtPayController extends Controller
{
    public function index()
    {
        //
        $list_pay = Debt_pay::all();
        return view('pages.debt-pay.list')->with(['list_pay' => $list_pay]);
    }

    public function create()
    {
        //
        return view('pages.debt-pay.add');
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}

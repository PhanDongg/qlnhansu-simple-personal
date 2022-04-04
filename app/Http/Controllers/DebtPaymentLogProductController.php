<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\DebtPay;
use App\Models\DebtPaymentLogProduct as ModelsDebtPaymentLogProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class DebtPaymentLogProductController extends Controller
{

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $get_debts = ModelsDebtPaymentLogProduct::where('debt_pay_id', $request->debt_pay_id)->get();
        $total_paid = 0;
        if (count($get_debts) > 0) {
            foreach ($get_debts as $item) {
                $total_paid += $item->money;
            }
        }
        $total_payment = DebtPay::where('id', $request->debt_pay_id)->get()[0]->money - $total_paid;
        if ($total_payment > 0) {
            $total_share = 0;
            $records = Debt::where('customer_id', $request->customer_id)
                ->where('status', 1)
                ->where('paid', 0)
                ->orderBy('start_date', 'desc')
                ->get();

            if (count($records) > 0) {
                foreach ($records as $record) {
                    if ($record->total_price > $total_payment) {
                        $paid = $total_payment;
                        $total_payment = 0;
                    }
                    if ($record->total_price < $total_payment) {
                        $paid =  $record->total_price;
                        $total_payment = $total_payment - $paid;
                        $record->paid = 1;
                        $record->save();
                    }
                    if ($total_payment == 0) {
                        break;
                    }
                    $total_share += $paid;
                    $item = new ModelsDebtPaymentLogProduct;
                    $item->debt_pay_id = $request->debt_pay_id;
                    $item->debt_id = $record->id;
                    $item->money = $paid;
                    $item->date_log = date("Y/m/d");
                    $item->save();
                }
                $debt_pay = DebtPay::find($request->debt_pay_id);
                $debt_pay->total_share = $total_share;
                $debt_pay->save();
                return Redirect()->back()->with('shared', 'Phân bổ thành công');
            } else {
                return Redirect()->back()->with('not_exist', 'Khoản nợ đã được thanh toán');
            }
        } else {
            return Redirect()->back()->with('shared_not', 'Phân bổ thất bại');
        }
    }

    public function show($id)
    {
        //
        $data = ModelsDebtPaymentLogProduct::where('debt_id', $id)->get();
        if (count($data)) {
            return view('admin.payment.list')->with(['list_pays' => $data]);
        } else {
            return Redirect(route('debt.index'))->with('not_exist', 'Bản ghi không tồn tại');
        }
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request)
    {
    }

    public function destroy($id)
    {
        //
        $payment = ModelsDebtPaymentLogProduct::find($id);
        $debt_pay_id = $payment->debt_pay_id;
        $debt_id = $payment->debt_id;
        // dd($debt_id);
        $money = $payment->money;
        $debt_pay = DebtPay::find($debt_pay_id);
        $debt_pay->total_share = $debt_pay->total_share - $money;
        $debt_pay->save();
        // cập nhật lại trường total_share ở bảng debt_pay

        $debt = Debt::find(14);
        $debt->paid = 0;
        $debt->save();
        // cập nhật lại trạng thái đã trả trong bảng debt

        $drop = ModelsDebtPaymentLogProduct::find($id)->delete();
        if ($drop) {
            return Redirect(route('debt.index'))->with('success', 'Xóa thành công');
        } else {
            return Redirect()->back()->with('error', 'Xóa không thành công');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\DebtPay;
use App\Models\DebtPaymentLogProduct as ModelsDebtPaymentLogProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class DebtPaymentLogProductController extends Controller {

    public function index() {
        //
    }

    public function create() {
        //
    }

    public function store(Request $request) {
        /* $get_debts = ModelsDebtPaymentLogProduct::where('debt_pay_id', $request->debt_pay_id)->get();
          $total_paid = 0;
          if (count($get_debts) > 0) {
          foreach ($get_debts as $item) {
          $total_paid += $item->money;
          }
          } */
        $total_payment = 0;
        //sử dụng để show log sql
        //DB::connection()->enableQueryLog();
        //Chuyển câu lệnh truy vấn đơn trên vào with đây là một tính năng tốt của laravel
        $debtPayInfo = DebtPay::with(['debtPaymentLogProduct'])->where('id', $request->debt_pay_id)->first();
        //dd(DB::getQueryLog());
        //dd($debtPayInfo);
        //Lấy khoản khách hàng đã trả trừ đi khoản đã phân bổ vào các sản phẩm trước đó thì sẽ ra được khoản còn dư của khách hàng
        $total_paid = 0;
        if (count($debtPayInfo->debtPaymentLogProduct)) {
            foreach ($debtPayInfo->debtPaymentLogProduct as $item) {
                $total_paid += $item->money;
            }
        }
        $total_payment = $debtPayInfo->money - $total_paid; // 
        if ($total_payment > 0) {
            //Phải lấy được tổng tiền đã phân bổ trước đó sau đó mới tính ra khoản còn lại cần phải phân bổ trước
            $records = Debt::with(['debtPaymentLogProduct'])->where('customer_id', $request->customer_id)
                    ->where('status', 1)
                    ->where('paid', 0)
                    ->orderBy('start_date', 'desc')
                    ->get();

            if (count($records) > 0) {
                $total_share = 0;
                foreach ($records as $record) {
                    //Cần phải tính lại tổng đã trả (tổng đã phân bổ của những lần trước)
                    $total_paid = 0;
                    if (count($record->debtPaymentLogProduct)) {
                        foreach ($record->debtPaymentLogProduct as $itemRecord) {
                            $total_paid += $itemRecord->money;
                        }
                    }
                    //Phải tính được khoản càn phải phân bổ (Nó là hiệu số khoản khoản phải trả và khoản đã phân bổ trước đó (đã trả lần 1))
                    $totalMissing = $record->total_price - $total_paid;
                    //Nếu đã phân bổ đủ trước đó thì bỏ qua
                    if ($totalMissing == 0) {
                        //Cập nhật trạng thái đã trả khi kiểm tra tổng phải trả và tổng trả trên sản phẩm bằng nhau
                        $record->paid = 1;
                        $record->save();
                        continue;
                    }
                    if ($totalMissing > $total_payment) {
                        $paid = $total_payment;
                        $total_payment = 0;
                    }
                    if ($totalMissing < $total_payment) {
                        $paid = $totalMissing;
                        $total_payment = $total_payment - $paid;
                        //$record->paid = 1;
                        $record->save();
                    }

                    $total_share += $paid;
                    $item = new ModelsDebtPaymentLogProduct;
                    $item->debt_pay_id = $request->debt_pay_id;
                    $item->debt_id = $record->id;
                    $item->money = $paid;
                    $item->date_log = date("Y-m-d");
                    $item->save();
                    if ($total_payment == 0) {
                        break;
                    }
                }
                //$debt_pay = DebtPay::find($request->debt_pay_id);
                //Tận dụng đối tượng ở trên để cập nhật không gọi lại truy vấn lần nữa tốn tài nguyên không hiệu quả
                $debtPayInfo->total_share += $total_share; //Phải cộng dồn thì mới đúng
                $debtPayInfo->save();
                //dd($debtPayInfo);
                return Redirect()->back()->with('shared', 'Đã phân bổ vào công nợ khách hàng');
            } else {
                return Redirect()->back()->with('not_exist', 'Không còn khoản nợ nào của khách hàng cần phân bổ');
            }
        } else {
            return Redirect()->back()->with('shared_not', 'Số tiền đã được phân bổ hết vào công nợ');
        }
        //dd($debtPayInfo);
    }

    public function show($id) {
        //
        $data = ModelsDebtPaymentLogProduct::where('debt_id', $id)->get();
        if (count($data)) {
            return view('admin.payment.list')->with(['list_pays' => $data]);
        } else {
            return Redirect(route('debt.index'))->with('not_exist', 'Bản ghi không tồn tại');
        }
    }

    public function edit($id) {
        //
    }

    public function update(Request $request) {
        
    }

    public function destroy($id) {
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

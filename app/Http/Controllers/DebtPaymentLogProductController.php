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
        // $data = ModelsDebtPaymentLogProduct::where('debt_id', $id);
        // // lấy ra tất cả các bản ghi có debt_id trùng với debt_id đang được trỏ đến
        // return view('admin.payment.list')->with(['list_pay' => $data]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $records = Debt::where('customer_id', $request->customer_id)
            ->where('status', 1)
            ->where('paid', 0)
            ->where('total_price', '>', 0)
            ->orderBy('start_date', 'desc')
            ->get();
        // lấy ra danh sách các bản ghi có id khách hàng bằng với id khách hàng đang trỏ tới
        // có trạng thái mở, trạng thái trả là "chưa"
        // số nợ đang dương
        // và được sắp xếp theo ngày cũ đến mới

        if (count($records)) {
            // nếu có bản ghi tồn tại

            $total_payment = DebtPay::where('id', $request->debt_pay_id)->get()[0]->money;
            // dd($total_payment);
            // lấy ra số tiền đã trả ở bản ghi hiện tại
            $i = 0;
            $total_paid = 0;
            while ($total_payment > 0 && $i < count($records)) {
                //  trong khi tổng sổ tiền gửi vào đang còn và số lượng bản ghi chưa hết
                if ($records[$i]->total_price > $total_payment) {
                    // nếu khoản nợ lớn hơn số tiền gửi vào
                    $paid = $total_payment;
                    $total_payment = 0;
                    $id = $records[$i]->id;
                    $update = Debt::find($id);
                    $update->payment = $paid;
                    $update->save();
                    // thì cộng số tiền gửi vào vào số tiền đã trả
                    // lúc này số tiền gửi vào bị trừ hết
                }
                if ($records[$i]->total_price <= $total_payment) {
                    // nếu khoản nợ bé hơn số tiền gửi vào
                    $paid = $records[$i]->total_price;
                    $total_payment = $total_payment - $records[$i]->total_price;
                    $id = $records[$i]->id;
                    $update = Debt::find($id);
                    $update->payment = $paid;
                    $update->paid = 1;
                    $update->save();
                    // thì số tiền đã trả sẽ bằng với khoản nợ -> hết nợ
                    // lúc này số tiền gửi vào sau trả nợ bằng số tiền gửi vào ban đầu - khoản nợ
                    // cập nhật lại trạng thái trả của bản ghi ở bảng debts từ chưa -> đã trả
                }

                $item = new ModelsDebtPaymentLogProduct;
                $item->debt_pay_id = $request->debt_pay_id;
                $item->debt_id = $records[$i]->id;
                $item->money = $paid;
                $item->date_log = date("Y/m/d");
                $item->save();
                // Mỗi lần duyệt và phân bổ thì tạo 1 bản ghi mới trong cơ sỏ dữ liệu bảng nhật kí trả nợ

                $total_paid = $total_paid + $paid;
                // tổng số tiền đã dùng để trả nợ của lần trả này

                $i++;
            }

            DebtPay::where('id', $request->debt_pay_id)->update(['total_share' => $total_paid, 'money' => $total_payment]);
            // cập nhật lại tổng số tiền đã được dùng để trả nợ
            return Redirect()->back()->with('shared', 'Phân bổ thành công');
        }

    }

    public function show($id)
    {
        //
        $data = ModelsDebtPaymentLogProduct::where('debt_id', $id)->paginate(10);
        // lấy ra tất cả các bản ghi có debt_id trùng với debt_id đang được trỏ đến
        return view('admin.payment.list')->with(['list_pays' => $data]);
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

<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\DebtPay;
use App\Models\DebtPaymentLogProduct as ModelsDebtPaymentLogProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\throwException;

class DebtPaymentLogProductController extends Controller
{
    public function dropAjax(Request $request)
    {
        $id = $request->id;
        $payment = ModelsDebtPaymentLogProduct::find($id);
        if ($payment) {

            $debt_pay_id = $payment->debt_pay_id;
            // tìm id bản ghi trả nợ

            $debt_id = $payment->debt_id;
            //  tìm id bản ghi ghi nợ

            $money = $payment->money;

            $debt_pay = DebtPay::find($debt_pay_id);
            // tìm bản ghi là trả nợ

            $debt_pay->total_share = $debt_pay->total_share - $money;
            // cập nhật lại trường total_share ở bảng debt_pay

            $debt = Debt::find($debt_id);
            $debt->paid = 0;
            // cập nhật lại trạng thái đã trả trong bảng debt

            if (ModelsDebtPaymentLogProduct::find($id)->delete()) {
                $debt->save();
                $debt_pay->save();
                return 1;
            } else {
                return 0;
            }
        } else {
            return 2;
        }
    }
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
        // dd('ok');
        $total_payment = 0;
        $debtPayInfo = DebtPay::with(['debtPaymentLogProduct'])->where('id', $request->debt_pay_id)->first();
        // lấy các bản ghi của debt_pays có id được trỏ tới và tất cả các bản ghi trong bảng debt_payment_log_products có debt_pay_id đang được gọi

        //Lấy khoản khách hàng đã trả trừ đi khoản đã phân bổ vào các sản phẩm trước đó thì sẽ ra được khoản còn dư của khách hàng
        $total_paid = 0;
        if (count($debtPayInfo->debtPaymentLogProduct)) {
            foreach ($debtPayInfo->debtPaymentLogProduct as $item) {
                $total_paid += $item->money;
                // tính tổng số tiền đã được phân bổ ở các khoản nợ có debt_pay_id đang được trỏ tới
            }
        }
        $total_payment = $debtPayInfo->money - $total_paid;
        // lấy tổng số tiền khách hàng trả vào của bản ghi đang được trỏ tới trên bảng debt_pays
        // trừ đi tổng số tiền đã trả sẽ ra được số dư của khách hàng
        if ($total_payment > 0) {
            // nếu khoản còn dư đang dương
            $records = Debt::with(['debtPaymentLogProduct'])->where('customer_id', $request->customer_id)
                ->where('status', 1)
                ->where('paid', 0)
                ->orderBy('start_date', 'desc')
                ->get();
            // lấy ra tất cả các khoản nợ của khác hàng phù hợp với các tiêu chí
            // trạng thái mở
            // chưa được đánh dấu là đã hoàn thành
            // dd($records);

            if (count($records) > 0) {
                // nếu tồn tại các khoản nợ

                $total_share = 0;
                foreach ($records as $record) {

                    $total_paid = 0;
                    if (count($record->debtPaymentLogProduct)) {
                        foreach ($record->debtPaymentLogProduct as $itemRecord) {
                            $total_paid += $itemRecord->money;
                        }
                    }
                    //Tính ra tổng số tiền đã trả ở các lần phân bổ trước đối với khoản nợ tương ứng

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
                        // nếu tổng còn phải trả lớn hơn số tiền trả vào
                        $paid = $total_payment;
                        // số tiền dugnf để trả bằng số tiền trả vào
                        $total_payment = 0;
                        // số tiền trả vào giảm còn 0
                    } else if ($totalMissing <= $total_payment) {
                        // nếu sô tiền nợ ít hơn số tiền trả vào
                        $paid = $totalMissing;
                        // thì số tiền dùng để trả bằng với số tiền đang nợ
                        $total_payment = $total_payment - $paid;
                        // số tiền trả vào sẽ giảm đi 1 phần bằng với số tiền đã dùng để trả
                        $record->paid = 1;
                        $record->save();
                        // cập nhật lại trạng thái nợ thành đã hoàn thành
                    }

                    $total_share += $paid;
                    $item = new ModelsDebtPaymentLogProduct;
                    $item->debt_pay_id = $request->debt_pay_id;
                    $item->debt_id = $record->id;
                    $item->money = $paid;
                    $item->date_log = date("Y-m-d");
                    $item->save();
                    // tạo bản ghi mới
                    if ($total_payment == 0) {
                        break;
                    }
                }
                $debtPayInfo->total_share += $total_share; //Phải cộng dồn thì mới đúng
                $debtPayInfo->save();
                return Redirect()->back()->with('shared', '');
                // return (1);
            } else {
                return Redirect()->back()->with('paid', '');
            }
        } else {
            return Redirect()->back()->with('shared_not', '');
        }
        //dd($debtPayInfo);
    }

    public function show($id)
    {
        //
        $data = ModelsDebtPaymentLogProduct::where('debt_id', $id)->get();
        if (count($data)) {
            return view('admin.payment.list')->with(['list_pays' => $data]);
        } else {
            return Redirect(route('debt.index'))->with('not_exist', '');
        }
    }

    public function destroy($id)
    {
        //
        $payment = ModelsDebtPaymentLogProduct::find($id);
        if ($payment) {

            $debt_pay_id = $payment->debt_pay_id;
            // tìm id bản ghi trả nợ

            $debt_id = $payment->debt_id;
            //  tìm bản ghi ghi nợ

            $money = $payment->money;

            $debt_pay = DebtPay::find($debt_pay_id);
            // tìm bản ghi là trả nợ

            $debt_pay->total_share = $debt_pay->total_share - $money;
            // cập nhật lại trường total_share ở bảng debt_pay

            $debt = Debt::find($debt_id);
            $debt->paid = 0;
            // cập nhật lại trạng thái đã trả trong bảng debt

            if (ModelsDebtPaymentLogProduct::find($id)->delete()) {
                $debt->save();
                $debt_pay->save();
                return Redirect(route('debt.index'))->with('success', '');
            } else {
                return Redirect()->back()->with('error', '');
            }
        } else {
            return redirect()->back()->with('notFound', '');
        }

    }

    public function getListDebtPayByCustomerId($customerId)
    {
        $debt = Debt::where('customer_id', $customerId)
            ->where('paid', 0)->get();
        return response()->json($debt);
    }

    public function debtAllocation(Request $request)
    {
        $debts = $request->input('debt');
        $debtIdsType1 = collect($debts)->where('type', '1')->pluck('id')->all();
        $debtIdsType2 = collect($debts)->where('type', '2')->pluck('id')->all();

        if(!empty($debtIdsType2) && sizeof($debtIdsType2) > 1){
            return Redirect()->back()->with('Not enough money to pay off debt', '');
        }

        DB::beginTransaction();
        try {
            $debtPayInfo = DebtPay::where('id', $request->get('pay_id'))->first();
            $money = $debtPayInfo->money - $debtPayInfo->total_share;
            $totalShare = $debtPayInfo->total_share;
            if (!empty($debtIdsType1)) {
                $debtRecords = Debt::whereIn('id', $debtIdsType1)->get();
                foreach ($debtRecords as $record) {
                    if (($money - $record->total_price) < 0) {
                        DB::rollBack();
                        return Redirect()->back()->with('Not enough money to pay off debt', '');
                    }

                    $record->paid = 1;
                    $record->save();

                    $money -= $record->total_price;
                    $totalShare += $record->total_price;

                    $item = new ModelsDebtPaymentLogProduct;
                    $item->debt_pay_id = $request->get('pay_id');
                    $item->debt_id = $record->id;
                    $item->money = $record->total_price;
                    $item->date_log = date("Y-m-d");
                    $item->save();
                }
            }

            if(!empty($debtIdsType2)){
                $debt2Record = Debt::where('id', $debtIdsType2[0])->first();
                if (!empty($debt2Record) && $debt2Record->total_price > $money) {
                    $totalShare += $money;

                    $item = new ModelsDebtPaymentLogProduct;
                    $item->debt_pay_id = $request->get('pay_id');
                    $item->debt_id = $debt2Record->id;
                    $item->money = $money;
                    $item->date_log = date("Y-m-d");
                    $item->save();
                }
            }

            $debtPayInfo->total_share = $totalShare;
            $debtPayInfo->save();

            DB::commit();
            return Redirect()->back()->with('shared', '');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
            return Redirect()->back()->with('error', 'Đã xảy ra lỗi khi chia nợ: ' . $e->getMessage());
        }


        return Redirect()->back()->with('error', 'Không có dữ liệu chia nợ.');
    }
}

<?php

namespace App\Exports;

use App\Models\Customer;
use App\Models\Debt;
use App\Models\DiaryWorkAtHome;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDebt implements FromCollection, WithHeadings
{

    protected $ids;

    public function __construct($ids) {
        $this->ids = $ids;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $debtDb = Debt::whereIn('id',explode(',',$this->ids))->get();
        $debts = array();
        foreach ($debtDb as $key => $debt){
            $PaymentType = '';
            switch ($debt->pay_type){
                case 0:
                    $PaymentType = 'Trọn gói';
                    break;
                case 1:
                    $PaymentType = 'Theo tháng';
                    break;
                case 2:
                    $PaymentType = 'Theo quý';
                    break;
                case 3:
                    $PaymentType = 'Theo năm';
                    break;
            }
            $debts[] = [
                'key' =>  $key+1,
                'customer_name' =>  $debt->customer->name,
                'product_name' =>  $debt->product_name,
                'total_price' =>  number_format($debt->total_price),
                'money' =>  number_format($debt->debtPaymentLogProduct->sum('money')),
                'pay_type' =>  $PaymentType,
                'paid' =>  $debt->paid == 0 ? 'Chưa Hoàn Thành' : 'Đã Hoàn Thành',
                'start_date' =>  $debt->start_date,
                'end_date' =>  $debt->end_date,
                'status' =>  $debt->status == "0" ? "Đóng" : "Mở",
            ];
        }
        $collection = new Collection($debts);
        return $collection;

    }

    public function headings(): array
    {
        return [
            'STT',
            'Tên Khách Hàng',
            'Tiền Mặt Hàng',
            'Tổng Số Tiền Nợ (VNĐ)',
            'Số Tiền Đã Trả (VNĐ)',
            'Trạng Thái Trả',
            'Hình Thức Thanh Toán',
            'Ngày Mua',
            'Ngày Kết Thúc',
            'Trạng Thái',
        ];
    }

}

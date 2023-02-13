<?php

namespace App\Exports;

use App\Models\Debt;
use App\Models\DebtPay;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportDebtPay implements FromCollection, WithHeadings
{

    protected $ids;

    public function __construct($ids)
    {
        $this->ids = $ids;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $debtPayDb = DebtPay::whereIn('id', explode(',', $this->ids))->get();
        $debtPays = array();
        foreach ($debtPayDb as $key => $pay) {
            $debtPays[] = [
                'key' => $key + 1,
                'name' => $pay->customer->name,
                'money' => number_format($pay->money),
                'total_share' => number_format($pay->total_share),
                'pay_type' => $pay->pay_type == 1 ? 'Chuyển Khoản' : 'Trực tiếp',
                'pay_date' => $pay->pay_date,
                'note' => $pay->note,
                'status' => $pay->status == 0 ? "Chưa duyệt" : "Đã duyệt",
            ];
        }
        $collection = new Collection($debtPays);
        return $collection;

    }

    public function headings(): array
    {
        return [
            'STT',
            'Tên Khách Hàng',
            'Số Tiền (VNĐ)',
            'Đã Phân Bổ (VNĐ)',
            'Hình Thức',
            'Ngày Trả',
            'Ghi Chú',
            'Trạng Thái',
        ];
    }

}

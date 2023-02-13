<?php

namespace App\Exports;

use App\Models\Customer;
use App\Models\DiaryWorkAtHome;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportCustomer implements FromCollection, WithHeadings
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
        $customersDB = Customer::whereIn('id',explode(',',$this->ids))->get();
        $customers = array();
        foreach ($customersDB as $key => $customer){
            $customers[] = [
                'key' =>  $key+1,
                'name' =>  $customer->name,
                'phone' =>  $customer->phone,
                'email' =>  $customer->email,
                'skype' =>  $customer->skype,
                'address' =>  $customer->address,
                'potential' =>  $customer->potential == 0 ? 'Không' : 'Có',
                'file' =>  $customer->file == 0 ? 'Trong nước' : 'Quốc tế',
            ];
        }
        $collection = new Collection($customers);
        return $collection;

    }

    public function headings(): array
    {
        return [
            'STT',
            'Họ Tên',
            'Số Điện Thoại',
            'Email',
            'Skype',
            'Địa Chỉ',
            'Khách Hàng Tiềm Năng',
            'Tệp Khách Hàng',
        ];
    }

}

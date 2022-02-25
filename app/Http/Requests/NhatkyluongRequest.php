<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NhatkyluongRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            //
            'luong_thang' => 'regex:/^([0-9\s\-\+\(\)]*)$/',
            'tro_cap_quan_ly' => 'regex:/^([0-9\s\-\+\(\)]*)$/',
            'ngay_ap_dung' => 'date',
            'ngay_ket_thuc' => 'date | after_or_equal:ngay_ap_dung',

        ];
    }

    public function messages() {
        return [
            //
            'luong_thang.regex' => 'Kí tự không hợp lệ',
            'tro_cap_quan_ly.regex' => 'Kí tự không hợp lệ',
            'ngay_ket_thuc.after_or_equal' => 'Ngày kết thúc không hợp lệ'
        ];
    }
}

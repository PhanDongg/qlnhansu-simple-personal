<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LuongthangRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'thang' => 'min:10 | max:50',
            'so_dien_thoai' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'so_tai_khoan' => 'regex:/^([0-9\s\-\+\(\)]*)$/',

        ];
    }

    public function messages() {
        return [
            //
            'ho_ten.min' => 'Nhập tối thiểu 10 kí tự',
            'ho_ten.max' => 'Nhập tối đa 50 kí tự',
            'so_dien_thoai.regex' => 'Chỉ được nhập chữ số',
            'so_dien_thoai.min' => 'Nhập tối thiểu 10 số',
            'so_tai_khoan.regex' => 'Chỉ được nhập chữ số',

        ];
    }
}

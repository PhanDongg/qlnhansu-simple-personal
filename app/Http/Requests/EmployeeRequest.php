<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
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
                'name' => 'not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                'phone' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
                'account_number' => 'regex:/^([0-9\s\-\+\(\)]*)$/',
                'username' => 'unique:employees',
                'email' => 'unique:employees',

            ];
    }

    public function messages() {
        return [
            //
            'name.not_regex' => 'Lỗi kí tự',
            'phone.regex' => 'Chỉ được nhập chữ số',
            'phone.min' => 'Nhập tối thiểu 10 số',
            'account_number.regex' => 'Chỉ được nhập chữ số',
            'username.unique' => 'Tài khoản đã tồn tại',
            'email.unique' => 'Email đã tồn tại'
        ];
    }
}

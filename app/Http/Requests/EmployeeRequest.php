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
                'name' => 'required | regex:/[!@#$%^&*()_+-|\,.<>?]/',
                'phone' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
                'account_number' => 'regex:/^([0-9\s\-\+\(\)]*)$/',

            ];
    }

    public function messages() {
        return [
            //
            'name.regex' => 'Lỗi kí tự',
            'phone.regex' => 'Chỉ được nhập chữ số',
            'phone.min' => 'Nhập tối thiểu 10 số',
            'account_number.regex' => 'Chỉ được nhập chữ số',
        ];
    }
}

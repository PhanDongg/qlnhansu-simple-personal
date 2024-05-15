<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomersRequest extends FormRequest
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
            'name' =>  'bail|required|regex:/^[^!@#\$%\^\&*\)\(+=._-]{2,}$/|max: 200|min:4',
            'phone' => 'bail|required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|max:15',
            'email' => 'bail|unique:customers|required|email',
            'address' => 'required'
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'Không được để trống trường này.',
            'name.regex' => 'Tên chỉ chấp nhận các kí tự là chữ, số và khoảng trắng',
            'name.max' => 'Độ dài tên không được vươt quá 30 kí tự',
            'name.min' => 'Độ dài tên không được ngắn hơn 4 kí tự',
            'email.required' => 'Không được để trống trường này',
            'email.email' => 'Bạn phải nhập đúng định dạng e-mail',
            'email.unique' => 'Email nãy đã tồn tại',
            'phone.required' => 'Không được để trống trường này',
            'phone.regex' => 'Định dạng không chính xác',
            'phone.max' => 'Số điện thoại không được vượt quá 15 kí tự',
            'phone.min' => 'Số điện thoại không được ít hơn 10 kí tự',
            'address.required' => 'Không được để trống trường',
        ];
    }
}

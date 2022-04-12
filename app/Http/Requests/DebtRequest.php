<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DebtRequest extends FormRequest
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
            'product_name' => 'bail|required|regex:/^[^!@#\$%\^\&*\)\(+=._-]{2,}$/|max: 255',
            'total_price' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];
    }
    public function messages()
    {
        return [
            'product_name.required' => 'Không được để trống trường này',
            'total_price.required' => 'Không được để trống trường này',
            'product_name.regex' => 'Tên chỉ chấp nhận các kí tự là chữ, chữ số và khoảng trắng',
            'product_name.max' => 'Tên không được vượt quá 255 kí tự',
            'start_date.required' => 'Không được để trống trường này',
            'end_date.required' => 'Không được để trống trường này',
        ];
    }
}

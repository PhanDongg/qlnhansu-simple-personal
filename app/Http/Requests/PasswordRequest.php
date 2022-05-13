<?php

namespace App\Http\Requests;

use app\core\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class PasswordRequest extends FormRequest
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
            'password' => ['required','not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                Password::min(8)->letters()->numbers()->mixedCase(),
                function($attribute, $value, $fail) {
                    if(Person::is_characters($value)) {
                        return $fail(__(" Mật khẩu không chứa các ký tự có dấu và khoảng trắng!"));
                    }
                }
        ],
            'confirm_password' => 'required|required_with:password|same:password',

        ];
    }

    public function messages() {
        return [
            'password.required' => ' Mật khẩu không được để trống',
            'password.not_regex' => ' Mật khẩu không chứa kí tự đặc biệt',
            'password.min' => ' Mật khẩu phải có ít nhất 8 ký tự',
            'confirm_password.required' => ' Nhập lại mật khẩu không được để trống',
            'same' => ' Mật khẩu không trùng khớp',
        ];
    }
}

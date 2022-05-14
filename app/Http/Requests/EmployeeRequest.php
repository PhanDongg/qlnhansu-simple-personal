<?php

namespace App\Http\Requests;

use app\core\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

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
        switch($this->method()) {
            case 'POST': {
                return [
                    'name' => 'not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                    'phone' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
                    'account_number' => 'regex:/^([0-9\s\-\+\(\)]*)$/',
                    'username' => ['unique:employees','not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                        function($attribute, $value, $fail) {
                            if(Person::is_characters($value)) {
                                return $fail(__(" Tài khoản không chứa các ký tự có dấu và khoảng trắng!"));
                            }
                        }
                    ],
                    'password' => ['not_regex:/[!@#$%^&*_+,.\/<>?)]/u',
                        Password::min(8)->letters()->numbers()->mixedCase(),
                        function($attribute, $value, $fail) {
                            if(Person::is_characters($value)) {
                                return $fail(__(" Mật khẩu không chứa các ký tự có dấu và khoảng trắng!"));
                            }
                        }
                    ],
                    'email' => 'unique:employees',
                ];
            }
            case 'PUT':
            default:
                break;
        }
    }

    public function messages() {
        return [
            //
            'name.not_regex' => 'Lỗi kí tự',
            'password.not_regex' => ' Mật khẩu không chứa kí tự đặc biệt',
            'password.min' => ' Mật khẩu phải có ít nhất 8 ký tự.',
            'username.not_regex' => ' Tài khoản không chứa kí tự đặc biệt',
            'phone.regex' => 'Chỉ được nhập chữ số',
            'phone.min' => 'Nhập tối thiểu 10 số',
            'account_number.regex' => 'Chỉ được nhập chữ số',
            'username.unique' => 'Tài khoản đã tồn tại',
            'email.unique' => 'Email đã tồn tại'
        ];
    }
}

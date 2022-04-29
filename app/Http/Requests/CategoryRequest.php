<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class CategoryRequest extends FormRequest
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
            case 'POST' : {
                return [
                    'name' => 'required | unique:categories'
                ];
            }
            case 'PUT':
            default:
                break;
        }

    }

    public function messages() {
        return [
            'name.required' => 'Danh mục không được để trống',
            'name.unique' => 'Danh mục đã tồn tại',
        ];
    }
}

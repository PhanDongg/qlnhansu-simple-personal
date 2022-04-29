<?php

namespace App\Http\Requests;

use app\core\Person;
use App\Models\Holiday;
use Illuminate\Foundation\Http\FormRequest;

class HolidayRequest extends FormRequest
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
                    'category_id' => 'required',
                    'applicable_date' =>   'required | date',
                    'end_date' => 'required | date | after_or_equal:applicable_date',
                    'note' => 'nullable',
                    'status' => 'nullable',
                ];
            }
            case 'PUT':
            case 'PATCH' : {
                return [
                    'category_id' => 'required',
                    'applicable_date' =>   'required | date',
                    'end_date' => 'required | date | after_or_equal:applicable_date',
                    'note' => 'nullable',
                    'status' => 'nullable',
                ];
            }
            default:
                break;
        }

    }

    public function messages() {
        return [
            'category_id.required' => 'Danh mục không được để trống',
            'applicable_date.required' => 'Ngày bắt đầu không được để trống',
            'end_date.required' => 'Ngày kết thúc không được để trống',
            'end_date.after_or_equal' => 'Ngày kết  thúc không hợp lệ'
        ];
    }
}

<?php

namespace App\Http\Requests\Permission;

use Illuminate\Foundation\Http\FormRequest;

class EditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:191', 'unique:permissions,name,' . $this->route('permission')],
            'group_name' => ['required', 'string', 'max:191'],
            'status' => ['required', 'integer', 'in:0,1'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Tələb olunan xananı doldurun',
            'name.max' => 'Bu xana :max simvoldan çox olmamalıdır',
            'name.unique' => 'Bu adda icazə mövcuddur',
            'group_name.required' => 'Tələb olunan xananı doldurun',
            'group_name.max' => 'Bu xana :max simvoldan çox olmamalıdır',
            'status.required' => 'Status tələb olunur',
            'status.in' => 'Status ala biləcəyi dəyər :in -dən fərqli ola bilməz',
        ];
    }
}

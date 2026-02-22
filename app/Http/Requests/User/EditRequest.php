<?php

namespace App\Http\Requests\User;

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
            'name' => ['required', 'max:191', 'unique:users,name,'.$this->route('user')],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,'.$this->route('user')],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'status' => ['required', 'in:0,1'],
            'password' => ['nullable', 'min:6'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Tələb olunan xananı doldurun',
            'name.max' => 'Bu xana :max simvoldan çox olmamalıdır',
            'name.unique' => 'Bu adda istifadəçi mövcuddur',
            'email.required' => 'Tələb olunan xananı doldurun',
            'email.max' => 'Bu xana :max simvoldan çox olmamalıdır',
            'email.unique' => 'Bu email ilə istifadəçi mövcuddur',
            'role_id.required' => 'İstifadəçi rolunu seçin',
            'role_id.exists' => 'Belə rol mövcud deyil',
            'status.required' => 'Status tələb olunur',
            'status.in' => 'Status ala biləcəyi dəyər :in -dən fərqli ola bilməz',
            'password.required' => 'Şifrəni daxil edin',
            'password.min' => 'Şifrə minimum 6 simvoldan ibarət olmalıdır',
        ];
    }
}

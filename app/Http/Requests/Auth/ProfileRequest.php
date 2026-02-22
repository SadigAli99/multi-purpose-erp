<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
            'name' => ['required', 'max:191', 'unique:users,name,' . auth()->id()],
            'email' => ['required', 'max:191', 'unique:users,email,' . auth()->id()],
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
        ];
    }
}

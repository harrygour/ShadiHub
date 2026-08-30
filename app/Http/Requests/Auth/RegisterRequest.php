<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [

            'role' => [
                'required',
                'in:customer,vendor'
            ],

            'name' => [
                'required',
                'string',
                'min:3',
                'max:100'
            ],

            'mobile' => [
                'required',
                'digits:10',
                'unique:users,mobile'
            ],

            'email' => [
                'nullable',
                'email',
                'max:150',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'confirmed',
                'min:8',
                'max:32'
            ],

        ];
    }

    /**
     * Custom Messages
     */
    public function messages(): array
    {
        return [

            'role.required' => 'Please select account type.',

            'role.in' => 'Invalid account type.',

            'name.required' => 'Full name is required.',

            'mobile.required' => 'Mobile number is required.',

            'mobile.digits' => 'Mobile number must be 10 digits.',

            'mobile.unique' => 'Mobile number already registered.',

            'email.unique' => 'Email already exists.',

            'password.confirmed' => 'Password confirmation does not match.',

        ];
    }

    /**
     * Field Names
     */
    public function attributes(): array
    {
        return [

            'name' => 'Full Name',

            'mobile' => 'Mobile Number',

            'email' => 'Email Address',

        ];
    }
}
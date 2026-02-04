<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization is handled by admin middleware on routes
        // This request class only handles validation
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
            // Personal Info
            'employee_id' => 'required|string|unique:employees,employee_id|max:50',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:Male,Female,Other',
            'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
            'nationality' => 'nullable|string|max:255',
            'drivers_license_number' => 'nullable|string|max:50',
            'license_expiry_date' => 'nullable|date',
            
            // Contact
            'personal_email' => 'required|email|unique:users,email|unique:employees,personal_email',
            'work_email' => 'nullable|email|unique:employees,work_email',
            'mobile_phone' => 'nullable|string|max:20|unique:employees,mobile_phone',
            'home_phone' => 'nullable|string|max:20',
            'work_phone' => 'nullable|string|max:20',
            
            // Address
            'street_1' => 'nullable|string|max:255',
            'street_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state_province' => 'nullable|string|max:255',
            'zip_postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            
            // Employment
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'hire_date' => 'required|date',
            'status' => 'nullable|in:active,inactive',
            
            // Security
            'password' => 'required|string|min:8|confirmed',
            'enable_2fa' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'employee_id.required' => 'Employee ID is required.',
            'employee_id.unique' => 'This Employee ID is already taken.',
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'personal_email.required' => 'Personal email is required.',
            'personal_email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'hire_date.required' => 'Hire date is required.',
        ];
    }
}

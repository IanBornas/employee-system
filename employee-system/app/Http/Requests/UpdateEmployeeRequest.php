<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeeRequest extends FormRequest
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
        $employeeId = $this->route('employee')->id;
        
        return [
            // Personal Info
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:Male,Female,Other',
            'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
            'nationality' => 'nullable|string|max:255',
            'drivers_license_number' => 'nullable|string|max:50',
            'license_expiry_date' => 'nullable|date',
            
            // Employment
            'employee_id' => 'required|string|max:50|unique:employees,employee_id,' . $employeeId,
            'hire_date' => 'nullable|date',
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,terminated',
            'termination_date' => 'nullable|date|after_or_equal:hire_date',
            'termination_reason' => 'nullable|string|max:500',
            
            // Contact
            'personal_email' => 'required|email|unique:employees,personal_email,' . $employeeId,
            'work_email' => 'nullable|email|unique:employees,work_email,' . $employeeId,
            'mobile_phone' => 'nullable|string|max:20|unique:employees,mobile_phone,' . $employeeId,
            'home_phone' => 'nullable|string|max:20',
            'work_phone' => 'nullable|string|max:20',
            
            // Address
            'street_1' => 'nullable|string|max:255',
            'street_2' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state_province' => 'nullable|string|max:255',
            'zip_postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            
            // Security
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
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'personal_email.required' => 'Personal email is required.',
            'personal_email.unique' => 'This email is already registered.',
            'status.required' => 'Employee status is required.',
            'termination_date.after_or_equal' => 'Termination date must be after hire date.',
        ];
    }
}

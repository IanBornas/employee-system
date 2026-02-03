<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class EmployeeManagementController extends Controller
{
    /**
     * READ Operation - Display a listing of all employees
     * 
     * This function retrieves all employee records from the database and transforms them
     * into a format suitable for display in the admin dashboard.
     * 
     * Process:
     * 1. Queries all employees ordered by first name, then last name
     * 2. Maps each employee to include formatted data (full name, initials, avatar color)
     * 3. Logs the total count for debugging purposes
     * 4. Returns the data to the EmployeeDashboard Vue component via Inertia
     * 
     * @return \Inertia\Response Renders the Admin/EmployeeDashboard view with employee data
     */
    public function index()
    {
        // Fetch all employees - don't eager load relationships that might not exist
        $employees = Employee::orderBy('first_name')
            ->orderBy('last_name')
            ->get()
            ->map(function ($employee) {
                // Get full name from first, middle, and last name
                $fullName = trim(
                    $employee->first_name . ' ' . 
                    ($employee->middle_name ?? '') . ' ' . 
                    $employee->last_name
                );

                return [
                    'id' => $employee->id,
                    'employee_id' => $employee->employee_id,
                    'name' => $fullName,
                    'email' => $employee->personal_email ?? 'N/A',
                    'position' => $employee->position ?? 'N/A',
                    'department' => $employee->department ?? 'N/A',
                    'status' => $employee->status ?? 'active',
                    'mobile_phone' => $employee->mobile_phone ?? 'N/A',
                    'gender' => $employee->gender ?? 'N/A',
                    'hire_date' => $employee->hire_date ?? null,
                    // Generate initials from name for avatar
                    'initials' => $this->getInitials($fullName),
                    // Random color for avatar background
                    'avatar_color' => $this->getRandomColor(),
                ];
            });
        
        // Log the employee count for debugging
        Log::info('Fetched employees for dashboard', ['count' => $employees->count()]);
        
        // Pass employees data to the EmployeeDashboard Vue component
        return Inertia::render('Admin/EmployeeDashboard', [
            'employees' => $employees,
        ]);
    }

    /**
     * CREATE Operation - Display the employee creation form
     * 
     * This function renders the form where admins can input new employee information.
     * The form is rendered as a Vue component through Inertia.js.
     * 
     * @return \Inertia\Response Renders the Admin/CreateEmployee view
     */
    public function create()
    {
        return Inertia::render('Admin/CreateEmployee');
    }

    /**
     * CREATE Operation - Store a newly created employee in the database
     * 
     * This function handles the creation of a new employee record and their associated user account.
     * 
     * Validation Rules:
     * - first_name: Required, string, max 255 characters
     * - middle_name: Optional, string, max 255 characters
     * - last_name: Required, string, max 255 characters
     * - personal_email: Required, valid email, unique in both users and employees tables
     * - work_email: Optional, valid email format
     * - password: Required, minimum 8 characters, must be confirmed
     * - mobile_phone: Optional, string, max 20 characters
     * - gender: Optional, must be either 'Male' or 'Female'
     * 
     * Process:
     * 1. Validates all incoming form data
     * 2. Creates a User account (for authentication purposes)
     * 3. Creates an Employee record (for HR data)
     * 4. Sets default status as 'active' and is_admin as false
     * 5. Logs the creation for audit trail
     * 6. Redirects back to employee list with success message
     * 
     * @param \Illuminate\Http\Request $request The HTTP request containing employee data
     * @return \Illuminate\Http\RedirectResponse Redirects to admin.employees route
     */
    public function store(Request $request)
    {
        // Validate the incoming data
        $validated = $request->validate([
            'employee_id' => 'required|string|unique:employees,employee_id|max:50',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'personal_email' => 'required|email|unique:users,email|unique:employees,personal_email',
            'work_email' => 'nullable|email',
            'password' => 'required|string|min:8|confirmed',
            'mobile_phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:Male,Female',
        ]);

        // Create the full name for the user account
        $fullName = trim(
            $validated['first_name'] . ' ' . 
            ($validated['middle_name'] ?? '') . ' ' . 
            $validated['last_name']
        );

        // Create the user account first (for authentication)
        $user = User::create([
            'name' => $fullName,
            'email' => $validated['personal_email'],
            'password' => Hash::make($validated['password']),
            'employee_id' => $validated['employee_id'],
            'is_admin' => false, // New employees are not admins by default
        ]);

        // Create the employee record
        $employee = Employee::create([
            'employee_id' => $validated['employee_id'],
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'personal_email' => $validated['personal_email'],
            'work_email' => $validated['work_email'],
            'mobile_phone' => $validated['mobile_phone'],
            'gender' => $validated['gender'],
            'password' => Hash::make($validated['password']), // Employee model also stores password
            'status' => 'active', // New employees are active by default
        ]);

        // Log the creation for debugging
        Log::info('New employee created', [
            'employee_id' => $employee->id,
            'user_id' => $user->id,
            'name' => $fullName
        ]);

        // Redirect back to employee list with success message
        return redirect()->route('admin.employees')
            ->with('success', 'Employee created successfully!');
    }

    /**
     * UPDATE Operation - Display the form for editing an existing employee
     * 
     * This function retrieves a specific employee's data and formats it for the edit form.
     * Laravel's route model binding automatically fetches the employee by ID.
     * 
     * Process:
     * 1. Receives Employee model instance via route model binding
     * 2. Formats employee data into an array for the Vue component
     * 3. Returns the EditEmployee view with pre-populated employee data
     * 
     * @param \App\Models\Employee $employee The employee to edit (automatically injected)
     * @return \Inertia\Response Renders the Admin/EditEmployee view with employee data
     */
    public function edit(Employee $employee)
    {
        // Format employee data for the edit form
        $employeeData = [
            'id' => $employee->id,
            'employee_id' => $employee->employee_id,
            'first_name' => $employee->first_name,
            'middle_name' => $employee->middle_name,
            'last_name' => $employee->last_name,
            'personal_email' => $employee->personal_email,
            'work_email' => $employee->work_email,
            'mobile_phone' => $employee->mobile_phone,
            'gender' => $employee->gender,
            'position' => $employee->position,
            'department' => $employee->department,
            'status' => $employee->status ?? 'active',
        ];
        
        return Inertia::render('Admin/EditEmployee', [
            'employee' => $employeeData,
        ]);
    }

    /**
     * UPDATE Operation - Update an existing employee's information in the database
     * 
     * This function handles updating an employee's details along with their associated user account.
     * 
     * Validation Rules:
     * - first_name: Required, string, max 255 characters
     * - middle_name: Optional, string, max 255 characters
     * - last_name: Required, string, max 255 characters
     * - personal_email: Required, valid email, unique except for current employee
     * - work_email: Optional, valid email format
     * - mobile_phone: Optional, string, max 20 characters
     * - gender: Optional, must be either 'Male' or 'Female'
     * - position: Optional, string, max 255 characters
     * - department: Optional, string, max 255 characters
     * - status: Required, must be either 'active' or 'inactive'
     * 
     * Process:
     * 1. Validates all incoming form data
     * 2. Updates the associated User account (if exists) with new name and email
     * 3. Updates the Employee record with all new information
     * 4. Logs the update for audit trail
     * 5. Redirects back to employee list with success message
     * 
     * @param \Illuminate\Http\Request $request The HTTP request containing updated employee data
     * @param \App\Models\Employee $employee The employee to update (automatically injected)
     * @return \Illuminate\Http\RedirectResponse Redirects to admin.employees route
     */
    public function update(Request $request, Employee $employee)
    {
        // Validate the incoming data
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'personal_email' => 'required|email|unique:employees,personal_email,' . $employee->id,
            'work_email' => 'nullable|email',
            'mobile_phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:Male,Female',
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        // Update the full name for the user account
        $fullName = trim(
            $validated['first_name'] . ' ' . 
            ($validated['middle_name'] ?? '') . ' ' . 
            $validated['last_name']
        );

        // Update the user account (if exists) - using employee_id
        $user = User::where('employee_id', $employee->employee_id)->first();
        if ($user) {
            $user->update([
                'name' => $fullName,
                'email' => $validated['personal_email'],
            ]);
        }

        // Update the employee record
        $employee->update([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'personal_email' => $validated['personal_email'],
            'work_email' => $validated['work_email'],
            'mobile_phone' => $validated['mobile_phone'],
            'gender' => $validated['gender'],
            'position' => $validated['position'] ?? null,
            'department' => $validated['department'] ?? null,
            'status' => $validated['status'],
        ]);

        // Log the update for debugging
        Log::info('Employee updated', [
            'employee_id' => $employee->id,
            'name' => $fullName
        ]);

        // Redirect back to employee list with success message
        return redirect()->route('admin.employees')
            ->with('success', 'Employee updated successfully!');
    }

    /**
     * DELETE Operation - Remove an employee from the database
     * 
     * This function permanently deletes an employee record and their associated user account.
     * This is a destructive operation and should be used with caution.
     * 
     * Process:
     * 1. Stores employee name and email for logging (before deletion)
     * 2. Finds and deletes the associated User account (authentication record)
     * 3. Deletes the Employee record (HR data)
     * 4. Logs the deletion for audit trail
     * 5. Redirects back to employee list with success message
     * 
     * Note: This operation cannot be undone. All employee data will be permanently removed.
     * Related records (attendance, leave requests, etc.) should be handled by database
     * cascade rules or handled separately before deletion.
     * 
     * @param \App\Models\Employee $employee The employee to delete (automatically injected)
     * @return \Illuminate\Http\RedirectResponse Redirects to admin.employees route
     */
    public function destroy(Employee $employee)
    {
        // Store employee name for logging before deletion
        $employeeName = trim(
            $employee->first_name . ' ' . 
            ($employee->middle_name ?? '') . ' ' . 
            $employee->last_name
        );
        $personalEmail = $employee->personal_email;
        
        // Find and delete the associated user account - using employee_id
        $user = User::where('employee_id', $employee->employee_id)->first();
        if ($user) {
            $user->delete();
        }
        
        // Delete the employee record
        $employee->delete();
        
        // Log the deletion for debugging
        Log::info('Employee deleted', [
            'employee_name' => $employeeName,
            'email' => $personalEmail
        ]);
        
        // Return success response (for AJAX/Inertia requests)
        return redirect()->route('admin.employees')
            ->with('success', 'Employee deleted successfully!');
    }

    /**
     * Generate initials from a name for avatar display
     * 
     * @param string $name Full name of the employee
     * @return string Two-letter initials
     */
    private function getInitials($name)
    {
        $words = explode(' ', trim($name));
        
        // If name has multiple words, use first letter of first two words
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        
        // If single word, use first two letters
        return strtoupper(substr($name, 0, 2));
    }

    /**
     * Get a random color for avatar background
     * 
     * @return string Color name (used in Tailwind classes)
     */
    private function getRandomColor()
    {
        $colors = ['blue', 'purple', 'green', 'red', 'yellow', 'indigo', 'pink', 'teal'];
        return $colors[array_rand($colors)];
    }
}
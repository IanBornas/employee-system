<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\User;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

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
     * Now uses StoreEmployeeRequest for validation and adds activity logging.
     * 
     * @param StoreEmployeeRequest $request The validated HTTP request containing employee data
     * @return \Illuminate\Http\RedirectResponse Redirects to admin.employees route
     */
    public function store(StoreEmployeeRequest $request)
    {
        try {
            DB::beginTransaction();
            
            // Get validated data
            $validated = $request->validated();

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

            // Create the employee record with all fields
            $employee = Employee::create([
                'employee_id' => $validated['employee_id'],
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'nationality_id' => $validated['nationality'] ?? null,
                'drivers_license_number' => $validated['drivers_license_number'] ?? null,
                'license_expiry_date' => $validated['license_expiry_date'] ?? null,
                'personal_email' => $validated['personal_email'],
                'work_email' => $validated['work_email'] ?? null,
                'mobile_phone' => $validated['mobile_phone'] ?? null,
                'home_phone' => $validated['home_phone'] ?? null,
                'work_phone' => $validated['work_phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'position' => $validated['position'] ?? null,
                'department' => $validated['department'] ?? null,
                'hire_date' => $validated['hire_date'],
                'status' => $validated['status'] ?? 'active',
            ]);

            // Create address if any address fields are provided
            $hasAddressData = !empty($validated['street_1']) || 
                              !empty($validated['street_2']) || 
                              !empty($validated['city']) || 
                              !empty($validated['state_province']) || 
                              !empty($validated['postal_code']) || 
                              !empty($validated['country']);

            if ($hasAddressData) {
                $employee->address()->create([
                    'street_1' => $validated['street_1'] ?? null,
                    'street_2' => $validated['street_2'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'state_province' => $validated['state_province'] ?? null,
                    'postal_code' => $validated['postal_code'] ?? null,
                    'country' => $validated['country'] ?? null,
                ]);
            }

            // Activity is automatically logged via LogsActivity trait
            
            DB::commit();

            // Log the creation for debugging
            Log::info('New employee created', [
                'employee_id' => $employee->employee_id,
                'user_id' => $user->id,
                'name' => $fullName,
                'created_by' => $request->user()->name ?? 'System'
            ]);

            // Redirect back to employee list with success message
            return redirect()->route('admin.employees')
                ->with('success', 'Employee created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create employee', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create employee: ' . $e->getMessage());
        }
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
        // Load address relationship
        $employee->load('address');
        
        // Format employee data for the edit form
        $employeeData = [
            'id' => $employee->id,
            'employee_id' => $employee->employee_id,
            'first_name' => $employee->first_name,
            'middle_name' => $employee->middle_name,
            'last_name' => $employee->last_name,
            'date_of_birth' => $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : null,
            'gender' => $employee->gender,
            'marital_status' => $employee->marital_status,
            'nationality' => $employee->nationality_id, // Maps to nationality in frontend
            'drivers_license_number' => $employee->drivers_license_number,
            'license_expiry_date' => $employee->license_expiry_date ? $employee->license_expiry_date->format('Y-m-d') : null,
            'hire_date' => $employee->hire_date ? $employee->hire_date->format('Y-m-d') : null,
            'personal_email' => $employee->personal_email,
            'work_email' => $employee->work_email,
            'mobile_phone' => $employee->mobile_phone,
            'home_phone' => $employee->home_phone,
            'work_phone' => $employee->work_phone,
            'position' => $employee->position,
            'department' => $employee->department,
            'status' => $employee->status ?? 'active',
            'termination_date' => $employee->termination_date ? $employee->termination_date->format('Y-m-d') : null,
            'termination_reason' => $employee->termination_reason,
            // Address data
            'address' => $employee->address ? [
                'street_1' => $employee->address->street_1,
                'street_2' => $employee->address->street_2,
                'city' => $employee->address->city,
                'state_province' => $employee->address->state_province,
                'postal_code' => $employee->address->postal_code,
                'country' => $employee->address->country,
            ] : null,
            // 2FA status
            'enable_2fa' => $employee->user?->two_factor_enabled ?? false,
        ];
        
        return Inertia::render('Admin/EditEmployee', [
            'employee' => $employeeData,
        ]);
    }

    /**
     * UPDATE Operation - Update an existing employee's information in the database
     * 
     * This function handles updating an employee's details along with their associated user account.
     * Now uses UpdateEmployeeRequest for validation and adds activity logging.
     * 
     * @param UpdateEmployeeRequest $request The validated HTTP request containing updated employee data
     * @param \App\Models\Employee $employee The employee to update (automatically injected)
     * @return \Illuminate\Http\RedirectResponse Redirects to admin.employees route
     */
    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        try {
            DB::beginTransaction();
            
            // Get validated data
            $validated = $request->validated();

            // Update the full name for the user account
            $fullName = trim(
                $validated['first_name'] . ' ' . 
                ($validated['middle_name'] ?? '') . ' ' . 
                $validated['last_name']
            );

            // Update the user account (if exists) - using employee_id
            $user = User::where('employee_id', $employee->employee_id)->first();
            if ($user) {
                $userUpdateData = [
                    'name' => $fullName,
                    'email' => $validated['personal_email'],
                ];
                
                // Update employee_id if changed
                if (isset($validated['employee_id']) && $validated['employee_id'] !== $employee->employee_id) {
                    $userUpdateData['employee_id'] = $validated['employee_id'];
                }
                
                $user->update($userUpdateData);
            }

            // Update the employee record - activity will be logged automatically via LogsActivity trait
            $employee->update([
                'employee_id' => $validated['employee_id'] ?? $employee->employee_id,
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'marital_status' => $validated['marital_status'] ?? null,
                'nationality_id' => $validated['nationality'] ?? null,
                'drivers_license_number' => $validated['drivers_license_number'] ?? null,
                'license_expiry_date' => $validated['license_expiry_date'] ?? null,
                'personal_email' => $validated['personal_email'],
                'work_email' => $validated['work_email'] ?? null,
                'mobile_phone' => $validated['mobile_phone'] ?? null,
                'home_phone' => $validated['home_phone'] ?? null,
                'work_phone' => $validated['work_phone'] ?? null,
                'position' => $validated['position'] ?? null,
                'department' => $validated['department'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'status' => $validated['status'],
                'termination_date' => $validated['termination_date'] ?? null,
                'termination_reason' => $validated['termination_reason'] ?? null,
            ]);

            // Update or create address if any address fields are provided
            $hasAddressData = !empty($validated['street_1']) || 
                              !empty($validated['street_2']) || 
                              !empty($validated['city']) || 
                              !empty($validated['state_province']) || 
                              !empty($validated['postal_code']) || 
                              !empty($validated['country']);

            if ($hasAddressData) {
                $employee->address()->updateOrCreate(
                    ['employee_id' => $employee->id],
                    [
                        'street_1' => $validated['street_1'] ?? null,
                        'street_2' => $validated['street_2'] ?? null,
                        'city' => $validated['city'] ?? null,
                        'state_province' => $validated['state_province'] ?? null,
                        'postal_code' => $validated['postal_code'] ?? null,
                        'country' => $validated['country'] ?? null,
                    ]
                );
            }

            DB::commit();

            // Log the update for debugging
            Log::info('Employee updated', [
                'employee_id' => $employee->employee_id,
                'name' => $fullName,
                'updated_by' => $request->user()->name ?? 'System'
            ]);

            // Redirect back to employee list with success message
            return redirect()->route('admin.employees')
                ->with('success', 'Employee updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update employee', [
                'employee_id' => $employee->employee_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update employee: ' . $e->getMessage());
        }
    }

    /**
     * TERMINATE Operation - Terminate an employee
     * 
     * This function handles employee termination by updating their status,
     * setting termination date and reason. Uses soft delete.
     * 
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Employee $employee The employee to terminate
     * @return \Illuminate\Http\RedirectResponse Redirects to admin.employees route
     */
    public function terminate(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'termination_date' => 'required|date',
            'termination_reason' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $employeeName = trim(
                $employee->first_name . ' ' . 
                ($employee->middle_name ?? '') . ' ' . 
                $employee->last_name
            );

            // Update employee record with termination details
            $employee->update([
                'status' => 'terminated',
                'termination_date' => $validated['termination_date'],
                'termination_reason' => $validated['termination_reason'],
            ]);

            // Soft delete the employee (keeps record but marks as deleted)
            $employee->delete();

            // Optionally soft delete the associated user account
            $user = User::where('employee_id', $employee->employee_id)->first();
            if ($user) {
                // You might want to keep user active or soft delete it too
                // $user->delete(); // Uncomment if you want to soft delete user
            }

            DB::commit();

            Log::info('Employee terminated', [
                'employee_id' => $employee->employee_id,
                'employee_name' => $employeeName,
                'termination_date' => $validated['termination_date'],
                'terminated_by' => $request->user()->name ?? 'System'
            ]);

            return redirect()->route('admin.employees')
                ->with('success', 'Employee terminated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to terminate employee', [
                'employee_id' => $employee->employee_id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error', 'Failed to terminate employee: ' . $e->getMessage());
        }
    }

    /**
     * DELETE Operation - Soft delete an employee from the database
     * 
     * This function soft deletes an employee record, allowing for potential recovery.
     * The record remains in the database but is marked as deleted.
     * 
     * Process:
     * 1. Stores employee name for logging
     * 2. Soft deletes the Employee record (sets deleted_at timestamp)
     * 3. Optionally soft deletes the associated User account
     * 4. Logs the deletion with activity log
     * 5. Redirects back to employee list with success message
     * 
     * Note: Soft delete allows the record to be restored later if needed.
     * Use withTrashed() to query soft deleted records.
     * 
     * @param \App\Models\Employee $employee The employee to delete (automatically injected)
     * @return \Illuminate\Http\RedirectResponse Redirects to admin.employees route
     */
    public function destroy(Employee $employee)
    {
        try {
            DB::beginTransaction();
            
            // Store employee name for logging before deletion
            $employeeName = trim(
                $employee->first_name . ' ' . 
                ($employee->middle_name ?? '') . ' ' . 
                $employee->last_name
            );
            $employeeId = $employee->employee_id;
            
            // Soft delete the employee record (sets deleted_at timestamp)
            $employee->delete();
            
            // Optionally find and soft delete the associated user account
            $user = User::where('employee_id', $employeeId)->first();
            if ($user) {
                // Uncomment if you want to soft delete user account as well
                // $user->delete();
            }
            
            DB::commit();
            
            // Log the deletion for debugging
            Log::info('Employee soft deleted', [
                'employee_id' => $employeeId,
                'employee_name' => $employeeName,
                'deleted_by' => 'Admin'
            ]);
            
            // Return success response
            return redirect()->route('admin.employees')
                ->with('success', 'Employee deleted successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete employee', [
                'employee_id' => $employee->employee_id ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->with('error', 'Failed to delete employee: ' . $e->getMessage());
        }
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
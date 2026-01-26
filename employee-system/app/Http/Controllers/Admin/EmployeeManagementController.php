<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Inertia\Inertia;
use Illuminate\Http\Request;

class EmployeeManagementController extends Controller
{
    public function index()
    {
        $employees = Employee::with('user')->get();
        
        return Inertia::render('Admin/EmployeeDashboard', [
            'employees' => $employees,
        ]);
    }

    //create Employee Function
    public function create(){
        return Inertia::render('Admin/CreateEmployee');
    }

    public function store(Request $request)
    {
        // TODO: Implement employee creation
    }

    public function update(Request $request, Employee $employee)
    {
        // TODO: Implement employee update
    }

    public function destroy(Employee $employee)
    {
        // TODO: Implement employee deletion
    }
}
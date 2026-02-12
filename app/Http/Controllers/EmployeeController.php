<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Employee::all(), 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch the first department and job from the database
        $department = Department::first();
        $job = Job::first();

        // Check if department and job exist
        if (!$department || !$job) {
            return response()->json(['error' => 'No department or job found'], 400);
        }

        // Create employee
        $employee = new Employee();
        $employee->first_name = 'John';
        $employee->last_name = 'Doe';
        $employee->hire_date = now();
        $employee->department_id = $department->id;
        $employee->job_id = $job->id;
        $employee->save();

        return response()->json($employee, 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'hire_date' => 'required|date',
            'department_id' => 'required|integer|exists:departments,id',
            'job_id' => 'required|integer|exists:jobs,id',
        ]);

        $employee = Employee::create($validated);
        return response()->json($employee, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return response()->json($employee, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $allInputs = $request->all();
        $employee->first_name = $allInputs['first_name'];
        $employee->last_name = $allInputs['last_name'];
        $employee->hire_date = $allInputs['hire_date'];
        $employee->department_id = $allInputs['department_id'];
        $employee->job_id = $allInputs['job_id'];
        $employee->save();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->json(['message' => 'Employee deleted successfully'], 200);
    }
}

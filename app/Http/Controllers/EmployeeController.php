<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{

    public function index(Request $request)
    {
        $employees = Employee::with('department')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "{$search}%");
                });
            })
            ->when($request->department_id, function ($query, $id) {
                $query->where('department_id', $id);
            })
            ->when($request->status !== null && $request->status !== '', function ($query) use ($request) {
                $query->where('status', $request->status);
            })

            ->orderBy('id', 'asc')
            // ->latest()
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::where('status', 1)->orderBy('name')->get();
        return view('employees.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:12',
            'designation' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'department_id' => 'required|exists:departments,id',
            'joining_date' => 'required|date',
            'status' => 'required|boolean',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load('department');
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(Employee $employee)
    {
        $departments = Department::where('status', 1)
            ->orWhere('id', $employee->department_id)
            ->orderBy('name')
            ->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')->ignore($employee->id),
            ],

            'phone' => 'nullable|string|max:20',
            'designation' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'department_id' => 'required|exists:departments,id',
            'joining_date' => 'required|date',
            'status' => 'required|boolean',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }

    public function toggleStatus(string $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->status = !$employee->status;

        $employee->save();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee status updated successfully!');
    }

    public function trash()
    {
        $employees = Employee::onlyTrashed()
            ->with('department')
            ->latest('deleted_at')
            ->paginate(5);

        return view('employees.trash', compact('employees'));
    }

    public function restore($id)
    {
        $employee = Employee::withTrashed()->findOrFail($id);

        $employee->restore();

        return redirect()->route('employees.trash')->with('success', 'Employee restored successfully!');
    }

    public function forceDelete($id)
    {
        $employee = Employee::withTrashed()->findOrFail($id);

        $employee->forceDelete();

        return redirect()->route('employees.trash')->with('success', 'Employee permanently deleted!');
    }
}

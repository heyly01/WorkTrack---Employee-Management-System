<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmp = Employee::count();
        $totalDept = Department::count();
        $departmentStats = Department::withCount('employees')->get();
        

        //Employee statistics
        $activeEmp = Employee::where('status', 1)->count();
        $inactiveEmp = Employee::where('status', 0)->count();

        //Department statistics
        $activeDept = Department::where('status', 1)->count();
        $inactiveDept = Department::where('status', 0)->count();

        return view('dashboard', compact(
            'totalEmp',
            'totalDept',
            'activeEmp',
            'inactiveEmp',
            'activeDept',
            'inactiveDept',
            'departmentStats'
        ));
    }
}

@extends('layouts.app')

@section('title', 'Employees - WorkTrack')
@section('header-title', 'Employee Management')

@section('header-action')
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))

        <a href="{{ route('employees.create') }}" class="btn btn-add">
            ✚ Add Employee
        </a>
    @endif
@endsection


@section('content')
    <div class="page-intro">
        <h3>All Employees</h3>
        <p>Manage and organize your organization's employees.</p>
    </div>

    @if(session('success'))

        <div class="alert success-alert alert-dismissible fade show" id="successMessage">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    @endif

    <div class="filter-card">
        <form action="{{ route('employees.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <input type="text" id="search" name="search" class="form-control" placeholder="Search name or email..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="department_id" id="department_id" class="form-select">
                    <option value="">All Departments</option>

                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{$department->name}}
                        </option>

                    @endforeach
                </select>
            </div>

            <div class="col-md-2">

                <select name="status" id="status" class="form-select">
                    <option value="">All Statues</option>

                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="col-md-auto d-flex gap-2 filter-actions">
                <button type="submit" class="btn btn-search filter-btn">
                    Apply Filters
                </button>

                @if(request()->filled('search') || request()->query('department_id') !== null || request()->query('status') !== null)
                    <a href="{{ route('employees.index') }}" class="btn btn-reset filter-btn">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>



    <div class="table-card">
        <div class="table-heading">
            <div>
                <h5>Employee List</h5>
                <small>View and Manage all employees</small>
            </div>

            <span class="total-count">
                Total: {{ $employees->total() }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table department-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>EMPLOYEE</th>
                        <th>EMAIL</th>
                        <th>DESIGNATION</th>
                        <th>DEPARTMENT</th>
                        <th>SALARY</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>

                </thead>

                <tbody>
                    @forelse($employees as $employee)

                        <tr>
                            <td>{{ $employee->id }}</td>

                            <td>
                                <strong class="department-name">
                                    {{ $employee->name }}
                                </strong>
                            </td>

                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->designation }}</td>
                            <td>{{ $employee->department->name ?? 'Not assigned'}}</td>

                            <td>
                                ₹{{ number_format((float) $employee->salary, 2) }}
                            </td>

                            <td>
                                <form action="{{ route('employees.toggleStatus', $employee->id) }}" method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <div class="form-check form-switch">

                                        <input class="form-check-input" type="checkbox" role="switch"
                                            onchange="this.form.submit()" {{ $employee->status ? 'checked' : '' }}>

                                        <label class="form-check-label">

                                            @if($employee->status)
                                                <span class="status-active">
                                                    Active
                                                </span>
                                            @else
                                                <span class="status-inactive">
                                                    Inactive
                                                </span>
                                            @endif

                                        </label>
                                    </div>
                                </form>
                            </td>



                            <td>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-edit" data-bs-toggle="modal"
                                        data-bs-target="#employeeModal{{ $employee->id }}">
                                        View
                                    </button>
                                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))

                                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-edit">Edit</a>
                                    @endif

                                    @if(auth()->user()->hasRole('admin'))

                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <h5>No Employees Found</h5>
                                <p class="text-muted mb-0">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>


                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach ($employees as $employee)

            <div class="modal fade" id="employeeModal{{ $employee->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">

                            <div>

                                <h5 class="modal-title" id="employeemodalLabel{{ $employee->id }}">
                                    Employee Details
                                </h5>
                                <small>WorkTrack Employee Profile</small>

                            </div>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="text-center mb-4">
                                <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center employee-logo"
                                    style="width:45px;height:45px;background-color:#49362E;color:white;font-size:32px;font-weight:bold;">
                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                </div>


                                <h3 class="mt-3">{{ $employee->name }}</h3>
                                <p class="text-muted mb-2">
                                    {{ $employee->designation }}
                                </p>

                                @if($employee->status)
                                    <span class="status-active">Active</span>
                                @else
                                    <span class="status-inactive">Inactive</span>
                                @endif


                            </div>

                            <hr>

                            <div class="form-card-heading">
                                <h5>Personal & Employment Information</h5>
                                <p>Employee details and organization information.</p>
                            </div>

                            <div class="row g-4">

                                <div class="col-md-6">
                                    <label class="form-label">Employee ID</label>
                                    <p>{{ $employee->id }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Employee Name</label>
                                    <p>{{ $employee->name }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <p>{{ $employee->email }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <p>{{ $employee->phone ?? 'Not Provided' }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Designation</label>
                                    <p>{{ $employee->designation }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Department</label>
                                    <p>{{ $employee->department->name ?? 'Not Assigned' }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Salary</label>
                                    <p>₹{{ number_format((float) $employee->salary, 2) }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Joining Date</label>
                                    <p>
                                        {{ $employee->joining_date ? $employee->joining_date->format('d M Y ') : 'Not Provided' }}
                                    </p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Created At</label>
                                    <p>{{ $employee->created_at->format('d M Y') }}</p>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Last Updated</label>
                                    <p>{{ $employee->updated_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>


                        <div class="modal-footer">
                            <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>

                            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))

                                <a href="{{ route('employees.edit', $employee->id) }}" class="btn-save">Edit Employee</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

        <div class="table-footer">
            <div class="pagination-wrapper">
                {{ $employees->withQueryString()->links() }}
            </div>
        </div>

    </div>
@endsection


<script>
    setTimeout(function () {
        const message = document.getElementById('successMessage');

        if (message) {
            message.style.transition = 'opacity 0.5s ease';
            message.style.opacity = '0';

            setTimeout(function () {
                message.remove();
            }, 500);
        }
    }, 3000);
</script>
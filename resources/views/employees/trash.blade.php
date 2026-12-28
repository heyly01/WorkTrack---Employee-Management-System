@extends('layouts.app')

@section('title', 'Employee Trash - WorkTrack')
@section('header-title', 'Employee Trash')

@section('content')

    <div class="page-into">
        <h3>Deleted Employees</h3>
        <p>View and manage employees you've deleted.</p>
    </div>

    <div class="table card">
        <div class="table-heading">
            <div>
                <h5>Trash List</h5>
                <small>Deleted employee records</small>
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
                        <th>DEPARTMENT</th>
                        <th>DELETED AT</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($employees as $employee)

                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->department->name ?? 'Not Assigned' }}</td>
                            <td>{{ $employee->deleted_at->format('d M Y') }}</td>


                            <td>
                                <div class="d-flex gap-2">

                                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))
                                        <form action="{{ route('employees.restore', $employee->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="btn btn-edit">
                                                Restore
                                            </button>
                                        </form>
                                    @endif

                                    @if(auth()->user()->hasRole('admin'))
                                        <form action="{{ route('employees.forceDelete', $employee->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure? This employee cannot be restored.')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-delete">
                                                Delete Permanently
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>


                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-muted text-center py-5">
                                <h5>Trash is Empty</h5>
                                <p class="text-muted mb-0">
                                    No deleted employees found.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="pagination-wrapper">
                {{$employees->links() }}
            </div>
        </div>
    </div>

@endsection
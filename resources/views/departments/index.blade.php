@extends('layouts.app')

@section('title', 'Departments - WorkTrack')
@section('header-title', 'Department Management')

@section('header-action')
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))

        <a href="{{ route('departments.create') }}" class="btn btn-add">
            ✚ Add Department
        </a>
    @endif
@endsection

@section('content')

    <div class="page-intro">
        <h3>All Department</h3>
        <p> Organize and manage your organization's departments.</p>
    </div>

    @if(session('success'))
        <div id="successMessage" class="alert success-alert alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>

    @endif

    <!-- search & filter -->
    <div class="filter-card">
        <form action="{{ route('departments.index') }}" method="GET" class="row g-3 align-items-end">

            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search department name..."
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">

                    <option value="">All Statuses</option>

                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>
            </div>

            <div class="col-md-4 d-flex gap-2 filter-actions">
                <button type="submit" class="btn btn-search filter-btn">
                    Apply Filters
                </button>

                @if(request()->filled('search') || request()->query('status') !== null)

                    <a href="{{ route('departments.index') }}" class="btn btn-reset filter-btn">
                        Clear
                    </a>

                @endif
            </div>

        </form>

    </div>

    <!--department table -->
    <div class="table-card">
        <div class="table-heading">
            <div>
                <h5>Department List</h5>
                <small>View & Manage all departments</small>
            </div>

            <span class="total-count">
                Total: {{ $departments->total() }}
            </span>
        </div>


        <div class="table-responsive">

            <table class="table department-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>DEPARTMENT</th>
                        <th>DESCRIPTION</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($departments as $department)

                        <tr>
                            <td>{{ $department->id }}</td>
                            <td>
                                <strong class="department-name">{{ $department->name }}</strong>
                            </td>
                            <td>
                                {{ $department->description ?? 'No description' }}
                            </td>

                            <!--status toggle-->
                            <td>
                                <form action="{{ route('departments.toggleStatus', $department->id) }}" method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <div class="form-check form-switch">

                                        <input class="form-check-input" type="checkbox" role="switch"
                                            onchange="this.form.submit()" {{ $department->status ? 'checked' : '' }}>

                                        <label class="form-check-label">

                                            @if($department->status)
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

                            <!--action buttons-->
                            <td>
                                <div class="d-flex gap-2">

                                    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))

                                        <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-edit">
                                            Edit
                                        </a>
                                    @endif

                                    @if(auth()->user()->hasRole('admin'))

                                        <form action="{{ route('departments.destroy', $department->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this department?')">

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
                            <td colspan="5" class="text-center py-5">
                                <h5>No Departments Found</h5>

                                <p class="text-muted mb-0">
                                    Try changing your search or filters.
                                </p>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>



        <!--pagination -->
        <div class="table-footer">
            <div class="pagination-wrapper">
                {{ $departments->links() }}
            </div>
        </div>

    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    setTimeout(function () {

        let message = document.getElementById('successMessage');

        if (message) {
            message.style.transition = 'opacity 0.5s ease';
            message.style.opacity = '0';

            setTimeout(function () {
                message.remove();
            }, 500);
        }

    }, 5000);
</script>

</body>

</html>
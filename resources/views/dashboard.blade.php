@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <div class="dashboard-header mb-4">
            <div>
                <h2>Dashboard</h2>
                <p>Welcome to WorkTrack! Here's your workforce overview.</p>
            </div>

            <div class="dashboard-date">
                <i class="bi bi-calendar3"></i>
                {{ now()->format('d M Y') }}
            </div>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-xl-4">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="bi bi-building"></i>
                        </div>
                        <p class="stats-label">Total Departments</p>
                        <h2>{{ $totalDept }}</h2>
                        <small>Available departments</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <p class="stats-label">Total Employees</p>
                        <h2>{{ $totalEmp }}</h2>
                        <small>Registered employees</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <p class="stats-label">Active Employees</p>
                        <h2>{{ $activeEmp }}</h2>
                        <small>Currently active</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="card stats-card h-100">
                    <div class="card-body">
                        <div class="stats-icon">
                            <i class="bi bi-person-x"></i>
                        </div>
                        <p class="stats-label">Inactive Employees</p>
                        <h2>{{ $inactiveEmp }}</h2>
                        <small>Currently inactive</small>
                    </div>
                </div>
            </div>



            <div class="col-md-6 col-xl-4">
                <div class="card stats-card h-100">
                    <div class="card-body">

                        <div class="stats-icon">
                            <i class="bi bi-building-check"></i>
                        </div>

                        <p class="stats-label">Active Departments</p>

                        <h2>{{ $activeDept }}</h2>

                        <small>Currently active</small>

                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-4">
                <div class="card stats-card h-100">
                    <div class="card-body">

                        <div class="stats-icon">
                            <i class="bi bi-building-dash"></i>
                        </div>

                        <p class="stats-label">Inactive Departments</p>

                        <h2>{{ $inactiveDept }}</h2>

                        <small>Currently inactive</small>

                    </div>
                </div>
            </div>


        </div>

        <div class="row mt-4">
            <div class="col-lg-8">
                <div class="card department-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5 class="fw-bold mb-1">
                                    Department Overview
                                </h5>

                                <small class="text-muted">
                                    Employee distribution across departments
                                </small>

                            </div>

                            <i class="bi bi-bar-chart-line fs-4" style="color: #A47750;"></i>
                        </div>

                        @forelse($departmentStats as $department)

                            @php 
                                 $percentage = $totalEmp > 0 ? round(($department->employees_count / $totalEmp) * 100) : 0;
                            @endphp

                            <div class="department-item mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-semibold">
                                        {{ $department->name }}
                                    </span>

                                    <small class="text-muted">
                                        {{ $department->employees_count }}
                                        Employees
                                    </small>
                                </div>

                                <div class="progress" style="height:9px;background-color:#f1ebe4;">
                                    <div class="progress-bar" role="progressbar"
                                        style="width: {{ $percentage }}%;background-color:#A47750;">

                                    </div>
                                </div>
                            </div>

                        @empty
                            <p class="text-muted mb-0">
                                No departments available.
                            </p>

                        @endforelse

                    </div>
                </div>
            </div>

        </div>


    </div>
@endsection
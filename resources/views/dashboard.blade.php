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

            <div class="col-lg-4">
                @php
                    $activePercentage = $totalEmp > 0 ? round(($activeEmp / $totalEmp) * 100, 1) : 0;
                    $inactivePercentage = 100 - $activePercentage;
                @endphp

                <div class="card department-card h-100">
                    <div class="card-body">
                        <h5 class="fw-bold mb-1">Employee Status Summary</h5>

                        <small class="text-muted">
                            Overview of active and inactive employees
                        </small>

                        <div class="employee-chart">
                            <div class="employee-donut" style="background: conic-gradient(
                                                                                    #A47750 {{ $activePercentage }}%,
                                                                                    #DED8D0 {{ $activePercentage }}% 100%
                                                                                );">

                                <div class="donut-center">
                                    <h2>{{ $totalEmp}}</h2>
                                    <small>Total Employees</small>
                                </div>
                            </div>

                            <span class="employee-active-badge">
                                {{ $activePercentage }}% Active
                            </span>

                        </div>

                        <div class="row g-3 mt-2">

                            <div class="col-6">
                                <div class="employee-box">
                                    <p>Active Employees</p>
                                    <h3>{{ $activeEmp }}</h3>
                                    <small>{{ $activePercentage }}%</small>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="employee-box">
                                    <p>Inactive Employees</p>
                                    <h3>{{ $inactiveEmp }}</h3>
                                    <small>{{ $inactivePercentage }}%</small>
                                </div>
                            </div>


                        </div>

                        <div class="mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>Status Distribution</strong>
                                <small class="text-muted">100%</small>
                            </div>

                            <div class="employee-bar">
                                <div style="width: {{ $activePercentage }}%; background: #A47750;"></div>
                                <div style="width: {{ $inactivePercentage }}%; background: #DED8D0;"></div>
                            </div>
                        </div>

                        <div class="employee-insight mt-4">
                            <strong>
                                <i class="bi bi-lightbulb"></i>
                                Workforce Insight
                            </strong>

                            <p class="mb-0 mt-1">
                                @if($totalEmp > 0)
                                    {{ $activeEmp}} out of {{ $totalEmp}}
                                    employees are currently active.
                                @else
                                    No employees are registered in the system.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card department-card">
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">Quick Actions</h5>

                            <small class="text-muted">
                                Quickly access department and employee management features.
                            </small>

                            <div class="d-flex flex-wrap gap-3 mt-4">
                                <a href="{{ route('employees.index') }}" class="btn btn-main">
                                    <i class="bi bi-people me-2"></i>
                                    View Employees
                                </a>

                                <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-building me-2"></i>
                                    Manage Departments
                                </a>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
@endsection
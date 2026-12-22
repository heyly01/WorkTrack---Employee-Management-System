@extends('layouts.app')

@section('title', 'Add Employee - WorkTrack')
@section('header-title', 'Employee Management')

@section('header-action')
    <a href="{{ route('employees.index') }}" class="btn-cancel">
        ← Back to Employees
    </a>

@endsection

@section('content')
    <div class="page-into">
        <h3>Add New Employee</h3>
        <p>Enter employee information to add them to your organization.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

    @endif

    <div class="form-card">
        <div class="form-card-heading">
            <h5>Employee Information</h5>
            <p>Complete the details below.</p>
        </div>

        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            @include('employees._form')

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    Save Employee
                </button>

                <a href="{{ route('employees.index') }}" class="btn-cancel">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
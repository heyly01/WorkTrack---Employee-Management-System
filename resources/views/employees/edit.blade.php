@extends('layouts.app')

@section('title', 'Edit Employee - WorkTrack')
@section('header-title', 'Employee Management')

@section('header-action')
    <a href="{{ route('employees.index') }}" class="btn-cancel">
        ← Back to Employees
    </a>

@endsection

@section('content')
    <div class="page-into">
        <h3>Edit Employee</h3>
        <p>Update the employee information below.</p>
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
            <h5>Update Employee Information</h5>
            <p>Make the necessary changes to employee details.</p>
        </div>

        <form action="{{ route('employees.update',$employee->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('employees._form')

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    Update Employee
                </button>

                <a href="{{ route('employees.index') }}" class="btn-cancel">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
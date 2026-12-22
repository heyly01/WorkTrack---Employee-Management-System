@extends('layouts.app')

@section('title', 'Add Department - WorkTrack')
@section('header-title', 'Department Management')
@section('header-action')
    <a href="{{ route('departments.index') }}" class="btn-cancel">
        ← Back to Departments
    </a>

@endsection

@section('content')
    <div class="page-intro">
        <h3>Add New Department</h3>
        <p>Create a new department for your organization.</p>
    </div>


    @include('departments._form', [
        'action' => route('departments.store'),
        'method' => 'POST',
        'department' => null,
        'formHeading' => 'Department Information',
        'buttonText' => 'Save Department'
    ])

@endsection
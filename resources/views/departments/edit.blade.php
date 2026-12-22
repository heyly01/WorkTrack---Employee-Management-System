@extends('layouts.app')

@section('title', 'Edit Department - WorkTrack')
@section('header-title', 'Department Management')
@section('header-action')
    <a href="{{ route('departments.index') }}" class="btn-cancel">
        ← Back to Departments
    </a>

@endsection

@section('content')
    <div class="page-intro">
        <h3>Edit Department</h3>
        <p>Update the department information below.</p>
    </div>


    @include('departments._form', [
        'action' => route('departments.update',$department->id),
        'method' => 'PUT',
        'department' => $department,
        'formHeading' => 'Department Information',
        'buttonText' => 'Update Department'
    ])

@endsection
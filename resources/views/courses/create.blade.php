@extends('layouts.app')

@section('title', 'Add Course')

@section('content')
    <div class="mb-4">
        <h1 class="mb-1">Add New Course</h1>
        <p class="text-secondary mb-0">
            Enter the course information below to add it to the system.
        </p>
    </div>

    <div class="card">
        <div class="card-header py-3">
            Course Information
        </div>

        <div class="card-body p-4">
            <form action="{{ route('courses.store') }}" method="POST">
                @include('courses._form')
            </form>
        </div>
    </div>
@endsection

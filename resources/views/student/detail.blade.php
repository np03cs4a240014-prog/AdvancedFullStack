@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="mb-1">Student Details</h1>
            <p class="text-secondary mb-0">
                View the student's personal information.
            </p>
        </div>

        <a href="{{ route('students.index') }}"
           class="btn btn-outline-secondary">
            Back to Students
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header py-3">
            Student Information
        </div>

        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="text-secondary small mb-1">Student ID</div>
                    <div class="fw-semibold">{{ $student->id }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-secondary small mb-1">Full Name</div>
                    <div class="fw-semibold">{{ $student->name }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-secondary small mb-1">Email Address</div>
                    <div class="fw-semibold">{{ $student->email }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-secondary small mb-1">Phone Number</div>
                    <div class="fw-semibold">{{ $student->phone }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-secondary small mb-1">Address</div>
                    <div>{{ $student->address ?: 'Not provided' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="text-secondary small mb-1">Date of Birth</div>
                    <div>
                        {{ $student->date_of_birth
                            ? \Illuminate\Support\Carbon::parse($student->date_of_birth)->format('d M Y')
                            : 'Not provided' }}
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('students.edit', $student->id) }}"
                   class="btn btn-primary">
                    Edit Student
                </a>

                <a href="{{ route('students.index') }}"
                   class="btn btn-outline-secondary">
                    Back to List
                </a>
            </div>
        </div>
    </div>
@endsection

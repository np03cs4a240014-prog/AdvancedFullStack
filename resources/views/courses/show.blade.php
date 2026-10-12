@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="mb-1">Course Details</h1>
            <p class="text-secondary mb-0">
                View the information for this course.
            </p>
        </div>

        <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">
            Back to Courses
        </a>
    </div>

    <div class="card">
        <div class="card-header py-3">
            Course Information
        </div>

        <div class="card-body p-4">
            <h2 class="h4 mb-4">{{ $course->name }}</h2>

            <div class="row g-4">
                <div class="col-md-6">
                    <p class="text-secondary mb-1">Course ID</p>
                    <p class="fw-semibold">{{ $course->id }}</p>
                </div>

                <div class="col-md-6">
                    <p class="text-secondary mb-1">Difficulty Level</p>
                    <p class="fw-semibold">{{ $course->difficulty }}</p>
                </div>

                <div class="col-12">
                    <p class="text-secondary mb-1">Description</p>
                    <p>{{ $course->description ?: 'No description provided.' }}</p>
                </div>

                <div class="col-md-6">
                    <p class="text-secondary mb-1">Duration</p>
                    <p class="fw-semibold">{{ $course->duration }} weeks</p>
                </div>

                <div class="col-md-6">
                    <p class="text-secondary mb-1">Course Fee</p>
                    <p class="fw-semibold">
                        {{ number_format((float) $course->fee, 2) }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-secondary mb-1">Status</p>
                    @if ($course->is_active)
                        <span class="badge text-bg-success">Active</span>
                    @else
                        <span class="badge text-bg-secondary">Inactive</span>
                    @endif
                </div>

                <div class="col-md-6">
                    <p class="text-secondary mb-1">Created</p>
                    <p class="fw-semibold">
                        {{ $course->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <p class="text-secondary mb-1">Last Updated</p>
                    <p class="fw-semibold">
                        {{ $course->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </p>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('courses.edit', $course) }}"
                   class="btn btn-primary">
                    Edit Course
                </a>

                <a href="{{ route('courses.index') }}"
                   class="btn btn-outline-secondary">
                    Back to Courses
                </a>
            </div>
        </div>
    </div>
@endsection

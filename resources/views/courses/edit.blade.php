@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mb-4">
        <h1 class="mb-1">Edit Course</h1>
        <p class="text-secondary mb-0">
            Update the details for
            <strong>{{ $course->title }}</strong>.
        </p>
    </div>

    <div class="card">
        <div class="card-header py-3">
            Update Course Information
        </div>

        <div class="card-body p-4">
            <form action="{{ route('courses.update', $course) }}" method="POST">
                @method('PUT')
                @include('courses._form')
            </form>
        </div>
    </div>
@endsection

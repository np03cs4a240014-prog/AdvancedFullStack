
@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="mb-1">Student Management</h1>
            <p class="text-secondary mb-0">
                Manage student records and personal information.
            </p>
        </div>

        <a href="{{ route('students.create') }}" class="btn btn-primary">
            + Add Student
        </a>
    </div>

    @if ($students->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <h5 class="mb-2">No students found</h5>
                <p class="text-secondary">
                    Add your first student to get started.
                </p>
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    Add First Student
                </a>
            </div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>

                            <td>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <a
                                        href="{{ route('students.show', $student->id) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        View
                                    </a>

                                    <a
                                        href="{{ route('students.edit', $student->id) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('students.destroy', $student->id) }}"
                                        method="POST"
                                        class="m-0"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $students->links() }}
        </div>
    @endif
@endsection

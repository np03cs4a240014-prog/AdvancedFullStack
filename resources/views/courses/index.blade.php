
@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <h1 class="mb-0">Courses</h1>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Add Course
        </a>
    </div>

    <!-- Course Search -->
    <div class="mb-4">
        <label for="course-search" class="form-label">Search Courses</label>

        <input
            type="search"
            id="course-search"
            class="form-control"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <!-- Course Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Course Code</th>
                    <th>Duration</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->title }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->duration_weeks }} weeks</td>
                        <td>
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <a href="{{ route('courses.show', $course) }}"
                                   class="btn btn-info btn-sm">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course) }}"
                                      method="POST"
                                      class="m-0"
                                      onsubmit="return confirm('Are you sure you want to delete this course?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Initial Server-side Pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $courses->links() }}
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('course-search');
    const courseResults = document.getElementById('course-results');

    let debounceTimer;
    let controller = null;

    const searchUrl = @json(route('courses.search'));
    const coursesUrl = @json(url('/courses'));
    const csrfToken = @json(csrf_token());

    // Display a message inside the table.
    function showMessage(message) {
        courseResults.replaceChildren();

        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.className = 'text-center';
        cell.textContent = message;

        row.appendChild(cell);
        courseResults.appendChild(row);
    }

    // Display the course search results.
    function displayCourses(courses) {
        courseResults.replaceChildren();

        if (courses.length === 0) {
            showMessage('No courses found.');
            return;
        }

        courses.forEach(function (course) {

            const row = document.createElement('tr');

            // Course ID
            const idCell = document.createElement('td');
            idCell.textContent = course.id;
            row.appendChild(idCell);

            // Course title
            const titleCell = document.createElement('td');
            titleCell.textContent = course.title;
            row.appendChild(titleCell);

            // Course code
            const codeCell = document.createElement('td');
            codeCell.textContent = course.code;
            row.appendChild(codeCell);

            // Course duration
            const durationCell = document.createElement('td');
            durationCell.textContent = course.duration_weeks + ' weeks';
            row.appendChild(durationCell);

            // Action buttons
            const actionsCell = document.createElement('td');
            const actionsDiv = document.createElement('div');

            actionsDiv.className = 'd-flex align-items-center flex-wrap gap-2';

            // View button
            const viewButton = document.createElement('a');
            viewButton.href = coursesUrl + '/' + encodeURIComponent(course.id);
            viewButton.className = 'btn btn-info btn-sm';
            viewButton.textContent = 'View';

            // Edit button
            const editButton = document.createElement('a');
            editButton.href = coursesUrl + '/' + encodeURIComponent(course.id) + '/edit';
            editButton.className = 'btn btn-warning btn-sm';
            editButton.textContent = 'Edit';

            // Delete form
            const deleteForm = document.createElement('form');
            deleteForm.action = coursesUrl + '/' + encodeURIComponent(course.id);
            deleteForm.method = 'POST';
            deleteForm.className = 'm-0';

            deleteForm.onsubmit = function () {
                return confirm('Are you sure you want to delete this course?');
            };

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.className = 'btn btn-danger btn-sm';
            deleteButton.textContent = 'Delete';

            deleteForm.appendChild(tokenInput);
            deleteForm.appendChild(methodInput);
            deleteForm.appendChild(deleteButton);

            actionsDiv.appendChild(viewButton);
            actionsDiv.appendChild(editButton);
            actionsDiv.appendChild(deleteForm);

            actionsCell.appendChild(actionsDiv);
            row.appendChild(actionsCell);

            courseResults.appendChild(row);
        });
    }

    // Fetch matching courses from the server.
    async function searchCourses() {

        const searchValue = searchInput.value.trim();

        // Cancel the previous request if it is still running.
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        showMessage('Searching...');

        try {
            const response = await fetch(
                searchUrl + '?search=' + encodeURIComponent(searchValue),
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                }
            );

            // Check whether the server returned a successful response.
            if (!response.ok) {
                throw new Error('Unable to search courses. Status: ' + response.status);
            }

            const courses = await response.json();

            displayCourses(courses);

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error('Course search error:', error);
            showMessage('Something went wrong. Please try again.');
        }
    }

    // Debounce search to avoid sending a request for every keystroke.
    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {
            searchCourses();
        }, 300);

    });

});
</script>
@endpush

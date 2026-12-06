<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn">Create Course</a>

<div class="form-group">
    <label for="course-search">Search Courses</label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
    >
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="course-results">
        @forelse($courses as $course)
            {{-- Keep your existing course row here --}}
        @empty
            <tr>
                <td colspan="6">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
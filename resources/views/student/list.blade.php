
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

    {{-- Search --}}
    <div class="mb-3">
        <input
            type="text"
            id="searchInput"
            class="form-control"
            placeholder="Search students by name..."
        >
    </div>

    {{-- Loading --}}
    <div id="loading" class="text-center py-3" style="display:none;">
        Loading students...
    </div>

    {{-- Student Table --}}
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

            <tbody id="studentTableBody">
                <tr>
                    <td colspan="5" class="text-center">
                        Loading students...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <button id="prevBtn" class="btn btn-secondary" disabled>
            Previous
        </button>

        <span id="pageInfo">Page 1 of 1</span>

        <button id="nextBtn" class="btn btn-secondary" disabled>
            Next
        </button>
    </div>

    <script>
        let currentPage = 1;
        let lastPage = 1;
        let searchTerm = '';
        let debounceTimer;
        let controller;

        // Fetch student data
        function fetchStudents() {
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const loading = document.getElementById('loading');
            const tableBody = document.getElementById('studentTableBody');

            loading.style.display = 'block';

            const url = `{{ route('students.data') }}?page=${currentPage}&search=${encodeURIComponent(searchTerm)}`;

            fetch(url, {
                signal: controller.signal
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to fetch students');
                }

                return response.json();
            })
            .then(data => {
                tableBody.innerHTML = '';

                lastPage = data.last_page;

                if (data.students.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center">
                                No students found.
                            </td>
                        </tr>
                    `;
                } else {
                    data.students.forEach(student => {
                        const row = document.createElement('tr');

                        row.innerHTML = `
                            <td>${student.id}</td>
                            <td class="fw-semibold">${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone)}</td>
                            <td>
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <a href="/students/${student.id}"
                                       class="btn btn-info btn-sm">
                                        View
                                    </a>

                                    <a href="/students/${student.id}/edit"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="/students/${student.id}"
                                          method="POST"
                                          class="m-0"
                                          onsubmit="return confirm('Are you sure you want to delete this student?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        `;

                        tableBody.appendChild(row);
                    });
                }

                updatePagination();
            })
            .catch(error => {
                if (error.name !== 'AbortError') {
                    console.error(error);

                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center text-danger">
                                Unable to load students.
                            </td>
                        </tr>
                    `;
                }
            })
            .finally(() => {
                if (!controller.signal.aborted) {
                    loading.style.display = 'none';
                }
            });
        }

        // Escape HTML
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        // Update pagination
        function updatePagination() {
            document.getElementById('pageInfo').textContent =
                `Page ${currentPage} of ${lastPage}`;

            document.getElementById('prevBtn').disabled =
                currentPage <= 1;

            document.getElementById('nextBtn').disabled =
                currentPage >= lastPage;
        }

        // Previous button
        document.getElementById('prevBtn').addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                fetchStudents();
            }
        });

        // Next button
        document.getElementById('nextBtn').addEventListener('click', function () {
            if (currentPage < lastPage) {
                currentPage++;
                fetchStudents();
            }
        });

        // Search with debounce
        document.getElementById('searchInput').addEventListener('input', function () {
            clearTimeout(debounceTimer);

            searchTerm = this.value;
            currentPage = 1;

            debounceTimer = setTimeout(() => {
                fetchStudents();
            }, 500);
        });

        // Load students when page opens
        document.addEventListener('DOMContentLoaded', function () {
            fetchStudents();
        });
    </script>
@endsection

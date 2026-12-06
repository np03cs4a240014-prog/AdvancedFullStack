<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display courses belonging to the logged-in user.
    // Admin users can see all courses.
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Course::query();

        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $courses = $query->latest()->paginate(10);

        return view('courses.index', compact('courses'));
    }

    // Display the create course form.
    public function create()
    {
        return view('courses.create');
    }

    // Save a new course.
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code',
            'description' => 'required|string',
            'duration_weeks' => 'required|integer|min:1',
        ]);

        // Automatically assign the logged-in user as the owner.
        $data['user_id'] = $request->user()->id;

        Course::create($data);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    // Display a particular course.
    public function show(Request $request, Course $course)
    {
        $this->ensureCanAccessCourse($request, $course);

        return view('courses.show', compact('course'));
    }

    // Display the edit course form.
    public function edit(Request $request, Course $course)
    {
        $this->ensureCanAccessCourse($request, $course);

        return view('courses.edit', compact('course'));
    }

    // Update an existing course.
    public function update(Request $request, Course $course)
    {
        $this->ensureCanAccessCourse($request, $course);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:courses,code,' . $course->id,
            'description' => 'required|string',
            'duration_weeks' => 'required|integer|min:1',
        ]);

        $course->update($data);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete an existing course.
    public function destroy(Request $request, Course $course)
    {
        $this->ensureCanAccessCourse($request, $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    // Search courses by title using AJAX.
    public function search(Request $request)
    {
        $search = trim($request->input('search', ''));

        $user = $request->user();

        $query = Course::query();

        // Normal users can only search their own courses.
        // Admin users can search all courses.
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $courses = $query
            ->where('title', 'like', '%' . $search . '%')
            ->latest()
            ->get();

        return response()->json($courses);
    }

    // Check whether the logged-in user can access a course.
    private function ensureCanAccessCourse(Request $request, Course $course)
    {
        $user = $request->user();

        abort_unless(
            $user->role === 'admin' || $course->user_id == $user->id,
            403
        );
    }
}

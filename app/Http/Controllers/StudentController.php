<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('student.list');
    }



    public function show($id)
    {
        $student = Student::findOrFail($id);

        return view('student.detail', [
            'student' => $student,
        ]);
    }
public function data(Request $request)
{
    // Get the search term
    $search = $request->input('search', '');

    // Get the requested page
    $page = max(1, (int) $request->input('page', 1));

    // Number of students per page
    $perPage = 10;

    // Create the student query
    $query = Student::query();

    // Search students by name
    if (!empty($search)) {
        $query->where('name', 'like', '%' . $search . '%');
    }

    // Get the total number of matching students
    $totalStudents = $query->count();

    // Calculate the last page
    $lastPage = max(1, (int) ceil($totalStudents / $perPage));

    // Retrieve students for the requested page
    $students = $query
        ->latest()
        ->take($perPage)
        ->skip(($page - 1) * $perPage)
        ->get();

    // Return the data as JSON
    return response()->json([
        'students' => $students,
        'current_page' => $page,
        'last_page' => $lastPage,
    ]);
}
    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'date_of_birth' => 'required|date|before:today',
        ]);

        $student = Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                "Student {$student->name} created successfully!"
            );
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'date_of_birth' => 'required|date|before:today',
        ]);

        $student->update($validated);

        return redirect()
            ->route('students.show', $student->id)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}

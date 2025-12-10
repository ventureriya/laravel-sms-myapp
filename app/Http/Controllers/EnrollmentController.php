<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'course'])->get();
        return view('backend.enrollment.index', compact('enrollments'));
    }

    public function create()
    {
        $isEdit = false;
        $enrollment = null;
        $students = Student::all();
        $courses = Course::all();
        
        return view('backend.enrollment.create', compact('isEdit', 'enrollment', 'students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_year' => 'required|integer|min:2000|max:' . (date('Y') + 5),
            'status' => 'required|in:active,passed,dropped'
        ]);

        // Convert YEAR to a full DATE format
        $fullDate = $request->enrollment_year . '-01-01';

        Enrollment::create([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'enrollment_year' => $fullDate,
            'status' => $request->status
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment created successfully.');
    }

    public function edit($id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $isEdit = true;
        $students = Student::all();
        $courses = Course::all();

        return view('backend.enrollment.create', compact('enrollment', 'isEdit', 'students', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'enrollment_year' => 'required|integer|min:2000|max:' . (date('Y') + 5),
            'status' => 'required|in:active,passed,dropped'
        ]);

        $enrollment = Enrollment::findOrFail($id);

        // Convert YEAR to full DATE
        $fullDate = $request->enrollment_year . '-01-01';

        $enrollment->update([
            'student_id' => $request->student_id,
            'course_id' => $request->course_id,
            'enrollment_year' => $fullDate,
            'status' => $request->status
        ]);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully.');
    }

    public function destroy($id)
    {
        $enrollment = Enrollment::findOrFail($id);
        $enrollment->delete();

        return redirect()->route('enrollments.index')->with('success', 'Enrollment deleted successfully.');
    }
}

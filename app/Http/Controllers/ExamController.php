<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('course')->get();
        return view('backend.exam.index', compact('exams'));
    }

    public function create()
    {
        $isEdit = false;
        $exam = null;
        $courses = Course::all();
        return view('backend.exam.create', compact('isEdit', 'exam', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'exam_name' => 'required|string|max:255',
            'exam_year' => 'required|integer|min:2000|max:' . (date('Y') + 5),
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        Exam::create([
            'course_id' => $request->course_id,
            'exam_name' => $request->exam_name,
            'exam_year' => $request->exam_year,
            'exam_term' => $request->exam_term,   // Default Term
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ]);

        return redirect()->route('exams.index')->with('success', 'Exam created successfully.');
    }

    public function edit($id)
    {
        $isEdit = true;
        $exam = Exam::findOrFail($id);
        $courses = Course::all();
        return view('backend.exam.create', compact('isEdit', 'exam', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'exam_name' => 'required|string|max:255',
            'exam_year' => 'required|integer|min:2000|max:' . (date('Y') + 5),
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $exam = Exam::findOrFail($id);

        $exam->update([
            'course_id' => $request->course_id,
            'exam_name' => $request->exam_name,
            'exam_year' => $request->exam_year,
            'exam_term' => $request->exam_term,   // ✅ FIX ADDED HERE
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ]);

        return redirect()->route('exams.index')->with('success', 'Exam updated successfully.');
    }

    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->delete();

        return redirect()->route('exams.index')->with('success', 'Exam deleted successfully.');
    }
}

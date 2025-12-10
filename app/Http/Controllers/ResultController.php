<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Student;
use App\Models\Exam;
use App\Models\Subject;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with(['student', 'exam', 'subject'])->get();
        return view('backend.result.index', compact('results'));
    }

    public function create()
    {
        $students = Student::all();
        $exams = Exam::all();
        $subjects = Subject::all();

        return view('backend.result.create', compact('students', 'exams', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'      => 'required',
            'exam_id'         => 'required',
            'subject_id'      => 'required',
            'marks_obtained'  => 'required|numeric',
            'full_marks'      => 'required|numeric',
            'pass_marks'      => 'required|numeric',
            'grades'          => 'required',
            'remarks'         => 'nullable',
        ]);

        Result::create($request->all());

        return redirect()->route('results.index')->with('success', 'Result added successfully.');
    }

    public function edit($id)
    {
        $result = Result::findOrFail($id);
        $students = Student::all();
        $exams = Exam::all();
        $subjects = Subject::all();

        return view('backend.result.edit', compact('result', 'students', 'exams', 'subjects'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id'      => 'required',
            'exam_id'         => 'required',
            'subject_id'      => 'required',
            'marks_obtained'  => 'required|numeric',
            'full_marks'      => 'required|numeric',
            'pass_marks'      => 'required|numeric',
            'grades'          => 'required',
            'remarks'         => 'nullable',
        ]);

        $result = Result::findOrFail($id);
        $result->update($request->all());

        return redirect()->route('results.index')->with('success', 'Result updated successfully.');
    }

    public function destroy($id)
    {
        $result = Result::findOrFail($id);
        $result->delete();

        return redirect()->route('results.index')->with('success', 'Result deleted successfully.');
    }
}

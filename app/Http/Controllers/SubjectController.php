<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with(['course', 'teacher'])->get();
        return view('backend.subject.index', compact('subjects'));

    }

    public function create()
    {
        $courses = Course::all();
        $teachers = Teacher::all();
        
        return view('backend.subject.create', [
            'courses' => $courses,
            'teachers' => $teachers,
            'isEdit' => false,
            'subject' => null
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'required|string|unique:subjects,subject_code',
            'credit_hours' => 'required|integer|min:1|max:10',
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'nullable|exists:teachers,id'
        ]);

        Subject::create($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        $courses = Course::all();
        $teachers = Teacher::all();
        
        return view('backend.subject.create', [
            'subject' => $subject,
            'courses' => $courses,
            'teachers' => $teachers,
            'isEdit' => true
        ]);
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);
        
        $validated = $request->validate([
            'subject_name' => 'required|string|max:255',
            'subject_code' => 'required|string|unique:subjects,subject_code,' . $subject->id,
            'credit_hours' => 'required|integer|min:1|max:10',
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'nullable|exists:teachers,id'
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
}
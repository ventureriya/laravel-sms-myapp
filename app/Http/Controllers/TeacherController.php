<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        return view('backend.teacher.index', compact('teachers'));
    }

    public function create()
    {
        return view('backend.teacher.create');
    }

    public function store(Request $request)
    {
        Teacher::create($request->all());
        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully.');
    }

    public function edit($teacher_code)
    {
        $teacher = Teacher::where('teacher_code', $teacher_code)->firstOrFail();
        return view('backend.teacher.create', compact('teacher'));
    }

    public function update(Request $request, $teacher_code)
    {
        $teacher = Teacher::where('teacher_code', $teacher_code)->firstOrFail();
        $teacher->update($request->all());

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy($teacher_code)
    {
        $teacher = Teacher::where('teacher_code', $teacher_code)->firstOrFail();
        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }
}

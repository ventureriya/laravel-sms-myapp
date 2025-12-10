<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // SHOW LIST
    public function index()
    {
        
        $students = Student::all();
        return view('backend.student.index', compact('students'));
    }

    // SHOW CREATE FORM (also used for edit)
    public function create()
    {
        return view('backend.student.create')->with([
            'student' => null,
            'isEdit' => false
        ]);
    }

    // STORE NEW STUDENT
    public function store(Request $request)
    {
        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }

    // SHOW EDIT FORM → using create.blade.php
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('backend.student.create')->with([
            'student' => $student,
            'isEdit' => true
        ]);
    }

    // UPDATE STUDENT
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    // DELETE STUDENT
    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}

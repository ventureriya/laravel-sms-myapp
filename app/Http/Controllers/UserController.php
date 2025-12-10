<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Show all users
    public function index()
    {
        $users = User::with('student')->get();
        return view('backend.user.index', compact('users'));
    }

    // Show create form
    public function create()
    {
        return view('backend.user.create', [
            'user'     => null,
            'students' => Student::all(),
            'isEdit'   => false
        ]);
    }

    // Store new user
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'name'       => 'required',
            'email'      => 'required|email|unique:users,email',
            'role'       => 'required',
            'status'     => 'required',
        ]);

        User::create([
            'student_id' => $request->student_id,
            'name'       => $request->name,
            'email'      => $request->email,
            'role'       => $request->role,
            'status'     => $request->status,
            'password'   => Hash::make('password123'), // default password
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('backend.user.create', [
            'user'     => $user,
            'students' => Student::all(),
            'isEdit'   => true
        ]);
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'student_id' => 'required',
            'name'       => 'required',
            'email'      => 'required|email|unique:users,email,' . $id,
            'role'       => 'required',
            'status'     => 'required',
        ]);

        $user->update([
            'student_id' => $request->student_id,
            'name'       => $request->name,
            'email'      => $request->email,
            'role'       => $request->role,
            'status'     => $request->status,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    // Delete user
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}

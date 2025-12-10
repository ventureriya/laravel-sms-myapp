@extends('backend.master')

@section('content')
<div class="p-5">
    <h1 class="text-2xl font-semibold mb-4">{{ $isEdit ? 'Edit User' : 'Create User' }}</h1>

    <form method="POST" action="{{ $isEdit ? route('users.update', $user->id) : route('users.store') }}" class="bg-white p-6 rounded shadow">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="mb-4">
            <label class="block mb-1">Select Student</label>
            <select name="student_id" required class="w-full border p-2 rounded">
                <option value="">-- Choose Student --</option>
                @foreach($students as $std)
                    <option value="{{ $std->id }}" {{ isset($user) && $user->student_id == $std->id ? 'selected' : '' }}>
                        {{ $std->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">User Name</label>
            <input type="text" name="name" value="{{ $user->name ?? '' }}" required class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Email</label>
            <input type="email" name="email" value="{{ $user->email ?? '' }}" required class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Role</label>
            <select name="role" required class="w-full border p-2 rounded">
                <option value="Student" {{ isset($user) && $user->role == 'Student' ? 'selected' : '' }}>Student</option>
                <option value="Teacher" {{ isset($user) && $user->role == 'Teacher' ? 'selected' : '' }}>Teacher</option>
                <option value="Admin" {{ isset($user) && $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" required class="w-full border p-2 rounded">
                <option value="Active" {{ isset($user) && $user->status == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ isset($user) && $user->status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">{{ $isEdit ? 'Update User' : 'Create User' }}</button>
    </form>
</div>
@endsection

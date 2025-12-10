@extends('backend.master')

@section('content')

<div class="px-8 py-6">

    <h2 class="text-2xl font-semibold mb-4">Teacher List</h2>

    {{-- Add New Teacher Button --}}
    <a href="{{ route('teachers.create') }}"
        class="mb-4 inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
        Add New Teacher
    </a>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-200">
                <tr>
                    <th class="py-2 px-4 border">ID</th>
                    <th class="py-2 px-4 border">Teacher ID</th>
                    <th class="py-2 px-4 border">First Name</th>
                    <th class="py-2 px-4 border">Last Name</th>
                    <th class="py-2 px-4 border">Email</th>
                    <th class="py-2 px-4 border">Phone Number</th>
                    <th class="py-2 px-4 border">Qualification</th>
                    <th class="py-2 px-4 border">Address</th>
                    <th class="py-2 px-4 border">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($teachers as $teacher)
                    <tr class="border">
                        <td class="py-2 px-4 border">{{ $teacher->id }}</td>
                        <td class="py-2 px-4 border">{{ $teacher->teacher_code }}</td>
                        <td class="py-2 px-4 border">{{ $teacher->first_name }}</td>
                        <td class="py-2 px-4 border">{{ $teacher->last_name }}</td>
                        <td class="py-2 px-4 border">{{ $teacher->email }}</td>
                        <td class="py-2 px-4 border">{{ $teacher->phone }}</td>
                        <td class="py-2 px-4 border">{{ $teacher->qualification }}</td>
                        <td class="py-2 px-4 border">{{ $teacher->address }}</td>

                        <td class="py-2 px-4 border flex gap-2">

                            {{-- EDIT BUTTON --}}
                            <a href="{{ route('teachers.edit', $teacher->teacher_code) }}"
                                class="px-3 py-1 bg-blue-700 text-white rounded hover:bg-blue-800">
                                Edit
                            </a>

                            {{-- DELETE BUTTON --}}
                            <form action="{{ route('teachers.destroy', $teacher->teacher_code) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this teacher?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    Delete
                                </button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

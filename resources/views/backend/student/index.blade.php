@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer">
    </div>

    <h1 class="text-2xl font-semibold">Students</h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">

    <a href="{{ route('students.create') }}" 
       class="bg-[#0F3076] text-white px-4 py-2 rounded hover:bg-[#314a88]">
        + Add Student
    </a>

    <table class="w-full mt-5 border-collapse border text-center">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">First Name</th>
                <th class="border p-2">Last Name</th>
                <th class="border p-2">Email</th>
                <th class="border p-2">Phone</th>
                <th class="border p-2">Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($students as $student)
            <tr>
                <td class="border p-2">{{ $student->id }}</td>
                <td class="border p-2">{{ $student->first_name }}</td>
                <td class="border p-2">{{ $student->last_name }}</td>
                <td class="border p-2">{{ $student->email }}</td>
                <td class="border p-2">{{ $student->phone }}</td>
                <td class="border p-2">{{ $student->dateof_birth }}</td>

                <td class="border p-2">

                    <!-- EDIT -->
                    <a href="{{ route('students.edit', $student->id) }}"
                       class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                        Edit
                    </a>

                    <!-- DELETE -->
                    <form action="{{ route('students.destroy', $student->id) }}"
                          method="POST" class="inline"
                          onsubmit="return confirm('Delete this student?');">

                        @csrf
                        @method('DELETE')

                        <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                            Delete
                        </button>

                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection

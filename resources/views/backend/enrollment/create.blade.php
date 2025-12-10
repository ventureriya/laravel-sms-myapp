@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer">
    </div>

    <h1 class="text-2xl font-semibold">
        {{ $isEdit ? 'Edit Enrollment' : 'Add New Enrollment' }}
    </h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">
    <form 
        action="{{ $isEdit ? route('enrollments.update', $enrollment->id) : route('enrollments.store') }}"
        method="POST"
        class="bg-white p-6 rounded shadow max-w-3xl"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Student *</label>
                <select name="student_id" 
                        required 
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" 
                            {{ old('student_id', $enrollment->student_id ?? '') == $student->id ? 'selected' : '' }}>
                            {{ $student->first_name }} {{ $student->last_name }}
                            @if($student->email)
                                ({{ $student->email }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Course *</label>
                <select name="course_id" 
                        required 
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Course</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" 
                            {{ old('course_id', $enrollment->course_id ?? '') == $course->id ? 'selected' : '' }}>
                            {{ $course->course_name }} ({{ $course->course_code }})
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Enrollment Year *</label>
                <input type="number" 
                       name="enrollment_year" 
                       value="{{ old('enrollment_year', $enrollment->enrollment_year ?? date('Y')) }}" 
                       required 
                       min="2000"
                       max="{{ date('Y') + 5 }}"
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('enrollment_year')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Status *</label>
                <select name="status" 
                        required 
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Status</option>
                    <option value="active" {{ old('status', $enrollment->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ old('status', $enrollment->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="dropped" {{ old('status', $enrollment->status ?? '') == 'dropped' ? 'selected' : '' }}>Dropped</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-[#0F3076] text-white px-6 py-2 rounded hover:bg-[#314a88] transition">
                {{ $isEdit ? 'Update Enrollment' : 'Save Enrollment' }}
            </button>
            <a href="{{ route('enrollments.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
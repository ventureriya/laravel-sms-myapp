@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer">
    </div>

    <h1 class="text-2xl font-semibold">
        {{ $isEdit ? 'Edit Subject' : 'Add New Subject' }}
    </h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">
    <form 
        action="{{ $isEdit ? route('subjects.update', $subject->id) : route('subjects.store') }}"
        method="POST"
        class="bg-white p-6 rounded shadow max-w-3xl"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Subject Name *</label>
                <input type="text" 
                       name="subject_name" 
                       value="{{ old('subject_name', $subject->subject_name ?? '') }}" 
                       required 
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="e.g., Advanced Database">
                @error('subject_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Subject Code *</label>
                <input type="text" 
                       name="subject_code" 
                       value="{{ old('subject_code', $subject->subject_code ?? '') }}" 
                       required 
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="e.g., CS201">
                @error('subject_code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Credit Hours *</label>
                <input type="number" 
                       name="credit_hours" 
                       value="{{ old('credit_hours', $subject->credit_hours ?? '') }}" 
                       required 
                       min="1"
                       max="10"
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="e.g., 3">
                @error('credit_hours')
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
                            {{ old('course_id', $subject->course_id ?? '') == $course->id ? 'selected' : '' }}>
                            {{ $course->course_name }} ({{ $course->course_code }})
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Assigned Teacher</label>
                <select name="teacher_id" 
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Not Assigned</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" 
                            {{ old('teacher_id', $subject->teacher_id ?? '') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->name }} ({{ $teacher->teacher_code }})
                        </option>
                    @endforeach
                </select>
                @error('teacher_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-[#0F3076] text-white px-6 py-2 rounded hover:bg-[#314a88] transition">
                {{ $isEdit ? 'Update Subject' : 'Save Subject' }}
            </button>
            <a href="{{ route('subjects.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer">
    </div>

    <h1 class="text-2xl font-semibold">
        {{ $isEdit ? 'Edit Course' : 'Add New Course' }}
    </h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">
    <form 
        action="{{ $isEdit ? route('courses.update', $course->id) : route('courses.store') }}"
        method="POST"
        class="bg-white p-6 rounded shadow"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Course Name</label>
                <input type="text" 
                       name="course_name" 
                       value="{{ old('course_name', $course->course_name ?? '') }}" 
                       required 
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('course_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Course Code</label>
                <input type="text" 
                       name="course_code" 
                       value="{{ old('course_code', $course->course_code ?? '') }}" 
                       required 
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('course_code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Duration Year/label>
                <input type="number" 
                       name="duration_year" 
                       value="{{ old('duration_year', $course->duration_year?? '') }}" 
                       required 
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="e.g., 4 years, 6 months">
                @error('duration_year')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-[#0F3076] text-white px-6 py-2 rounded hover:bg-[#314a88] transition">
                {{ $isEdit ? 'Update Course' : 'Save Course' }}
            </button>
            <a href="{{ route('courses.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
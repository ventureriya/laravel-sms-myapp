@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer">
    </div>

    <h1 class="text-2xl font-semibold">
        {{ $isEdit ? 'Edit Exam' : 'Add New Exam' }}
    </h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">
    <form 
        action="{{ $isEdit ? route('exams.update', $exam->id) : route('exams.store') }}"
        method="POST"
        class="bg-white p-6 rounded shadow max-w-3xl"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Course *</label>
                <select name="course_id" 
                        required 
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Course</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" 
                            {{ ($isEdit && $exam->course_id == $course->id) ? 'selected' : '' }}>
                            {{ $course->course_name }} ({{ $course->course_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Exam Name *</label>
                <select name="exam_name" 
                        required 
                        class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select Exam Type</option>
                    <option value="Unit Test" {{ ($isEdit && $exam->exam_name == 'Unit Test') ? 'selected' : '' }}>Unit Test</option>
                    <option value="Mid Term" {{ ($isEdit && $exam->exam_name == 'Mid Term') ? 'selected' : '' }}>Mid Term</option>
                    <option value="Final Term" {{ ($isEdit && $exam->exam_name == 'Final Term') ? 'selected' : '' }}>Final Term</option>
                    <option value="Practical" {{ ($isEdit && $exam->exam_name == 'Practical') ? 'selected' : '' }}>Practical</option>
                    <option value="Quiz" {{ ($isEdit && $exam->exam_name == 'Quiz') ? 'selected' : '' }}>Quiz</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Exam Year *</label>
                <input type="number" 
                       name="exam_year" 
                       value="{{ $isEdit ? $exam->exam_year : date('Y') }}" 
                       required 
                       min="2000"
                       max="{{ date('Y') + 5 }}"
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-medium mb-1">Exam Term</label>
                <select name="exam_term" class="w-full border border-gray-300 p-2 rounded" required>
                    <option value="1st term" {{ isset($exam) && $exam->status == '1st term' ? 'selected' : ''}}>1st term</option>
                    <option value="2nd term" {{ isset($exam) && $exam->status == '2nd term' ? 'selected' : ''}}>2nd term</option>
                    <option value="3rd term" {{ isset($exam) && $exam->status == '3rd term' ? 'selected' : ''}}>3rd term</option>
                    <option value="4th term" {{ isset($exam) && $exam->status == '4th term' ? 'selected' : ''}}>4th term</option>
                    <option value="5th term" {{ isset($exam) && $exam->status == '5th term' ? 'selected' : ''}}>5th term</option>
                    <option value="6th term" {{ isset($exam) && $exam->status == '6th term' ? 'selected' : ''}}>6th term</option>
                    <option value="7th term" {{ isset($exam) && $exam->status == '7th term' ? 'selected' : ''}}>7th term</option>
                    <option value="8th term" {{ isset($exam) && $exam->status == '8th term' ? 'selected' : ''}}>8th term</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Start Date *</label>
                <input type="date" 
                       name="start_date" 
                       value="{{ $isEdit ? $exam->start_date : '' }}" 
                       required 
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium">End Date *</label>
                <input type="date" 
                       name="end_date" 
                       value="{{ $isEdit ? $exam->end_date : '' }}" 
                       required 
                       class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-[#0F3076] text-white px-6 py-2 rounded hover:bg-[#314a88] transition">
                {{ $isEdit ? 'Update Exam' : 'Save Exam Schedule' }}
            </button>
            <a href="{{ route('exams.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
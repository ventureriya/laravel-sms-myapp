@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
    </div>
    <h1 class="text-2xl font-semibold">Add Result</h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">

<form action="{{ route('results.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf

    <div class="grid grid-cols-2 gap-4">

        <div>
            <label class="block font-medium mb-1">Student ID</label>
            <select name="student_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->student_code }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Exam</label>
            <select name="exam_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Exam --</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}">{{ $exam->exam_name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Subject</label>
            <select name="subject_id" class="w-full border p-2 rounded" required>
                <option value="">-- Select Subject --</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->subject_code }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Marks Obtained</label>
            <input type="number" name="marks_obtained" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Full Marks</label>
            <input type="number" name="full_marks" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Pass Marks</label>
            <input type="number" name="pass_marks" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Grades</label>
            <input type="text" name="grades" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Remarks</label>
            <input type="text" name="remarks" class="w-full border p-2 rounded">
        </div>

    </div>

    <button type="submit" 
            class="mt-4 bg-[#0F3076] text-white py-2 px-4 rounded hover:bg-[#284381] transition">
            {{isset($result) ? 'Update Marksheet' : 'Save Marksheet'}}
        </button>

</form>

</div>

@endsection

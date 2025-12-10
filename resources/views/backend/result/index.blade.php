@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Results</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">
    <div class="p-5">
        <div class="flex flex-row gap-5 items-center justify-end">
            @php
                $firstResult = $results->first();
            @endphp
    
            @if($firstResult)
            <div class="flex justify-end mb-3">
                <a href="{{ route('results.pdf', $firstResult->student->id) }}" 
                class="inline-flex items-center gap-1 p-2 bg-green-600 text-white cursor-pointer hover:bg-green-700 rounded-[7px]">
                    <i class="fa-solid fa-file-pdf"></i>
                    <p>Create PDF</p>
                </a>
            </div>
            @endif
            <div class="flex justify-end mb-3">
                <a href="{{ route('results.create') }}" 
                class="inline-flex items-center gap-1 p-2 bg-[#0F3076] text-white cursor-pointer hover:bg-[#284381] rounded-[7px]">
                    <i class="fa-solid fa-plus"></i>
                    <p>Create Marksheet</p>
                </a>
            </div> 
        </div>

        <div class="p-3 border-2">
            <div class="flex justify-between items-center">
                <!-- Left: Logo + University Name -->
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/New Project.png') }}" alt="Logo" class="w-24 h-24" />
                    <div>
                        <h1 class="font-semibold text-[30px] text-[#C52633] m-0">ACHS</h1>
                        <h2 class="font-semibold text-[20px] text-[#0c1be7] m-0">Asian College Of Higher Studies</h2>
                    </div>
                </div>

                <!-- Center: Report Card Title -->
                <div>
                    <h1 class="font-bold text-5xl text-gray-800 text-center">Report Card</h1>
                </div>

                <!-- Right: Date -->
                <div class="text-right">
                    <p class="text-lg font-medium text-gray-700">
                        {{ \Carbon\Carbon::now()->format('F d, Y') }}
                    </p>
                </div>
            </div>
            <hr class="border-gray-500 mt-4">

            <!-- Student Info -->
            @php
                $firstResult = $results->first();
            @endphp
            <div class="pl-5 m-3 space-y-1">
                <p class="text-lg font-medium">Student Name: {{ $firstResult->student->first_name }} {{ $firstResult->student->last_name }}</p>
                <p class="text-lg font-medium">Student ID: {{ $firstResult->student->student_code }}</p>
                <p class="text-lg font-medium">Course Name: {{ $firstResult->course->course_name }}</p>
                <p class="text-lg font-medium">Exam Name: {{ $firstResult->exam->exam_name }}</p>
            </div>
            <hr class="border-gray-500 mt-4">

            <!-- Report Card -->
            <table class="min-w-full bg-white">
                <thead>
                    <tr>
                        <th class="py-3 px-4 border-b text-left text-sm font-semibold">ID</th>
                        <th class="py-3 px-4 border-b text-left text-sm font-semibold">Subject ID/th>
                        <th class="py-3 px-4 border-b text-left text-sm font-semibold">Full Marks</th>
                        <th class="py-3 px-4 border-b text-left text-sm font-semibold">Pass Marks</th>
                        <th class="py-3 px-4 border-b text-left text-sm font-semibold">Marks Obtained</th>
                        <th class="py-3 px-4 border-b text-left text-sm font-semibold">Grades</th>
                        <th class="py-3 px-4 border-b text-left text-sm font-semibold">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalObtained = 0;
                        $totalFull = 0;
                        // $totalCredit = 0;
                    @endphp

                    @foreach($results as $result)
                        @php
                            $totalObtained += $result->marks_obtained;
                            $totalFull += $result->full_marks;
                            // $totalCredit += $result->credit_hours;
                        @endphp
                    <!-- Result Data -->
                        <tr>
                            <td class="py-2 px-4 border-b">{{ $result->id }}</td>
                            <td class="py-2 px-4 border-b">{{ $result->subject->subject_name }}</td>
                            <td class="py-2 px-4 border-b">{{ $result->full_marks }}</td>
                            <td class="py-2 px-4 border-b">{{ $result->pass_marks }}</td>
                            <td class="py-2 px-4 border-b">{{ $result->marks_obtained }}</td>
                            <td class="py-2 px-4 border-b">{{ $result->grades }}</td>
                            <td class="py-3 px-4 border-b">{{ $result->remarks }}</td>
                            <td class="py-3 px-4 border-b">
                                <a href="{{ route('results.edit', $result->id) }}"
                                    class="px-3 py-1 text-white bg-[#0F3076] rounded hover:bg-[#284381] text-sm m-1">
                                        Edit
                                </a>
                                <!-- Delete Button -->
                                <form action="{{ route('results.destroy', $result->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                    class="px-3 py-1 text-white bg-red-500 rounded hover:bg-red-600 text-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach     
                    <!-- GPA -->
                        <tr>
                            <td class="py-2 px-4 border-b"></td>
                            <td class="py-2 px-4 border-b">Grand Total:</td>
                            <td
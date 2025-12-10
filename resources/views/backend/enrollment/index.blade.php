@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer">
    </div>
    <h1 class="text-2xl font-semibold">Enrollment List</h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">
    <div class="flex justify-between items-center mb-4">
        <div>
            <a href="{{ route('enrollments.create') }}" class="bg-[#0F3076] text-white px-4 py-2 rounded hover:bg-[#314a88] flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Add New Enrollment
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($enrollments as $enrollment)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $enrollment->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="font-medium">{{ $enrollment->student->first_name ?? 'N/A' }} {{ $enrollment->student->last_name ?? '' }}</div>
                        <div class="text-gray-500 text-xs">{{ $enrollment->student->email ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $enrollment->course->course_name ?? 'N/A' }}
                        <div class="text-gray-500 text-xs">{{ $enrollment->course->course_code ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $statusColors = [
                                'active' => 'bg-green-100 text-green-800',
                                'completed' => 'bg-blue-100 text-blue-800',
                                'dropped' => 'bg-red-100 text-red-800'
                            ];
                            $color = $statusColors[$enrollment->status] ?? 'bg-gray-100 text-gray-800';
                        @endphp
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $enrollment->enrollment_year }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-center">
                        <div class="flex justify-center space-x-2">
                            <!-- Edit Button -->
                            <a href="{{ route('enrollments.edit', $enrollment->id) }}" 
                               class="text-blue-600 hover:text-blue-900 bg-blue-100 hover:bg-blue-200 px-3 py-1 rounded flex items-center gap-1">
                                <i class="fa-solid fa-edit text-sm"></i> Edit
                            </a>
                            
                            <!-- Delete Button -->
                            <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Are you sure you want to delete this enrollment?')"
                                        class="text-red-600 hover:text-red-900 bg-red-100 hover:bg-red-200 px-3 py-1 rounded flex items-center gap-1">
                                    <i class="fa-solid fa-trash text-sm"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($enrollments->isEmpty())
        <div class="text-center py-8 text-gray-500">
            No enrollments found. <a href="{{ route('enrollments.create') }}" class="text-blue-600 hover:underline">Add your first enrollment</a>
        </div>
        @endif
    </div>
</div>

@endsection
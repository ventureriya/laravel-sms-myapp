@extends('backend.master')

@section('content')

<div class="flex flex-row items-center gap-2 p-5">
    <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
        <img src="{{asset('images/sidebar.png')}}" id="toggleSlider" class="w-5 h-5 cursor-pointer">
    </div>

    <h1 class="text-2xl font-semibold">
        {{ $isEdit ? 'Edit Student' : 'Add Student' }}
    </h1>
</div>

<hr class="border-[#aca8a8] m-0 w-full">

<div class="p-5">

    <form 
        action="{{ $isEdit ? route('students.update', $student->id) : route('students.store') }}"
        method="POST"
        class="bg-white p-6 rounded shadow"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-2 gap-4">

            <div>
                <label class="block mb-1">First Name</label>
                <input type="text" 
                       name="first_name" 
                       value="{{ $student->first_name ?? '' }}" 
                       required 
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block mb-1">Last Name</label>
                <input type="text" 
                       name="last_name" 
                       value="{{ $student->last_name ?? '' }}" 
                       required 
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block mb-1">Email</label>
                <input type="email" 
                       name="email"
                       value="{{ $student->email ?? '' }}" 
                       required 
                       class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block mb-1">Phone</label>
                <input type="text" 
                       name="phone" 
                       value="{{ $student->phone ?? '' }}" 
                       required 
                       class="w-full border p-2 rounded">
            </div>

            <div class="col-span-2">
                <label class="block mb-1">Address</label>
                <input type="text" 
                       name="address" 
                       value="{{ $student->address ?? '' }}" 
                       required 
                       class="w-full border p-2 rounded">
            </div>
             <div class="col-span-2">
                <label class="block mb-1">Date of birth</label>
                <input type="date" 
                       name="date_of_birth" 
                       value="{{ $student->date_of_birth ?? '' }}" 
                       required 
                       class="w-full border p-2 rounded">
            </div>

        </div>

        <button class="bg-[#0F3076] text-white px-4 py-2 rounded mt-4 hover:bg-[#314a88]">
            {{ $isEdit ? 'Update Student' : 'Save Student' }}
        </button>

    </form>

</div>

@endsection

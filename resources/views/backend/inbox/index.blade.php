@extends('backend.master')
@section('content')
    <div class="flex flex-row items-center gap-2 p-5">
        <div class="w-8 h-8 flex items-center justify-center rounded hover:bg-[#7b92c7]">
            <img src="images/sidebar.png" id="toggleSlider" class="w-5 h-5 cursor-pointer" />
        </div>
        <h1 class="text-2xl font-semibold">Inbox</h1>
    </div>
    <hr class="border-[#aca8a8] m-0 w-full">

    <div class="p-10">
        <table class="min-w-full bg-white rounded-xl">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-200 text-left font-semibold">ID</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left font-semibold">Name</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left font-semibold">Email</th>
                    <th class="py-2 px-4 border-b border-gray-200 text-left font-semibold">Message</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inboxMsgs as $inboxMsg)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $inboxMsg->id }}</td>
                    <td class="py-2 px-4 border-b">{{ $inboxMsg->name }}</td>
                    <td class="py-2 px-4 border-b">{{ $inboxMsg->email }}</td>
                    <td class="py-2 px-4 border-b">{{ $inboxMsg->message }}</td>
                     <a href="{{ asset('storage/' . $contact->attachment) }}" target="_blank">View File</a>
                     @else
                        No Attachment
                        @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
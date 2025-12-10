@extends('backend.master')

@section('content')
<div class="p-5">
    <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add User</a>

    <table class="w-full mt-5 border-collapse border text-center">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">ID</th>
                <th class="border p-2">Student Name</th>
                <th class="border p-2">User Name</th>
                <th class="border p-2">Email</th>
                <th class="border p-2">Role</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td class="border p-2">{{ $user->id }}</td>
                <td class="border p-2">{{ $user->student->name ?? 'N/A' }}</td>
                <td class="border p-2">{{ $user->name }}</td>
                <td class="border p-2">{{ $user->email }}</td>
                <td class="border p-2">{{ ucfirst($user->role) }}</td>
                <td class="border p-2">
                    @if($user->status == 'Active')
                        <span class="text-green-700 px-2 py-1 rounded">Active</span>
                    @else
                        <span class="text-red-700 px-2 py-1 rounded">Inactive</span>
                    @endif
                </td>
                <td class="border p-2">
                    <a href="{{ route('users.edit', $user->id) }}" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Edit</a>

                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

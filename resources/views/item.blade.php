@extends('layout.base')

@section('content')
    <div class="flex justify-between items-center">

        <h1 class="text-6xl font-bold mb-8 text-center text-indigo-700">Users</h1>
        <a href="{{ route('users.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">Add User</a>
    </div>

    @session('message')
        <p class="mb-4 text-green-500 text-md font-semibold text-center">{{ $value }}</p>
    @endsession

    <table class="min-w-full bg-white rounded-lg shadow-md overflow-hidden">
        <thead class="bg-indigo-600 uppercase text-sm font-semibold">
            <tr>
                <th class="py-3 px-6 text-left text-white">Name</th>
                <th class="py-3 px-6 text-left text-white">Email</th>
                <th class="py-3 px-6 text-left text-white">Created At</th>
                <th class="py-3 px-6 text-left text-white">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr class="border-b hover:bg-indigo-50 transition-colors duration-200">
                    <td class="py-4 px-6" style="padding-y: 12px; text-align: left; padding-x: 18px;">{{ $user->name }}
                    </td>
                    <td class="py-4 px-6" style="padding-y: 12px; text-align: left; padding-x: 18px;">{{ $user->email }}
                    </td>
                    <td class="py-4 px-6" style="padding-y: 12px; text-align: left; padding-x: 18px;">
                        {{ $user->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('users.edit', $user->id) }}"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded">Edit</a>
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr class="border-b hover:bg-indigo-50 transition-colors duration-200">
                    <td class="py-4 px-6 text-center" colspan="4">No
                        users found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

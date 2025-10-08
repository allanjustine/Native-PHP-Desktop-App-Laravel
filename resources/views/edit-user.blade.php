@extends('layout.base')

@section('content')
    <div class="min-h-screen flex  justify-center p-4">
        <div class="w-full max-w-md bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 h-fit">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-gray-100 mb-6">Edit User</h1>

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <!-- Name -->
                <div class="mb-4">
                    <input type="text" name="name" placeholder="Name" value="{{ old('name', $user->name) }}"
                        class="w-full px-4 py-2 border rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('name')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <input type="email" name="email" placeholder="Email" value="{{ old('email', $user->email) }}"
                        class="w-full px-4 py-2 border rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('email')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <input type="password" name="password" placeholder="Password"
                        class="w-full px-4 py-2 border rounded-md border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('password')
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md transition duration-150">
                    Save
                </button>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Profile - NDU Law Journal')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('profile') }}" class="text-blue-900 hover:text-blue-700 font-semibold text-sm">
            ← Back to Profile
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-900 to-blue-800 px-8 py-8 text-white">
            <h1 class="text-2xl font-bold">Edit Profile</h1>
            <p class="text-blue-100 text-sm mt-1">Update your personal details or password</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition @error('name') border-red-500 @enderror"
                />
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input
                    id="email"
                    type="email"
                    value="{{ $user->email }}"
                    disabled
                    class="w-full px-4 py-3 border border-gray-200 bg-gray-50 text-gray-500 rounded-lg cursor-not-allowed"
                />
            </div>

            <div>
                <label for="institution" class="block text-sm font-semibold text-gray-700 mb-2">Institution</label>
                <input
                    id="institution"
                    type="text"
                    name="institution"
                    value="{{ old('institution', $user->institution) }}"
                    placeholder="Your University/Organization"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition @error('institution') border-red-500 @enderror"
                />
                @error('institution')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-4 border-t border-gray-200 space-y-4">
                <h2 class="text-sm font-semibold text-gray-900">Change Password (Optional)</h2>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Leave blank to keep current password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition @error('password') border-red-500 @enderror"
                    />
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Confirm new password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                    />
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4">
                <a href="{{ route('profile') }}" class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-semibold text-sm">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-blue-900 text-white rounded-lg hover:bg-blue-800 transition font-semibold text-sm shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

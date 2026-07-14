@extends('layouts.app')

@section('title', 'Register - Niger Delta University Law Journal')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-2xl">
        <!-- Card Container -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-8 py-12 text-center">
                <h1 class="text-3xl font-bold text-white mb-2">Create Account</h1>
                <p class="text-teal-100">Join our academic community</p>
            </div>

            <!-- Form Content -->
            <form method="POST" action="{{ route('register.store') }}" class="p-8 space-y-6">
                @csrf

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        Full Name
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition @error('name') border-red-500 @enderror"
                        placeholder="Your Full Name"
                    />
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Grid for Email and Institution -->
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition @error('email') border-red-500 @enderror"
                            placeholder="you@example.com"
                        />
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Institution Field -->
                    <div>
                        <label for="institution" class="block text-sm font-semibold text-gray-700 mb-2">
                            Institution
                        </label>
                        <input
                            id="institution"
                            type="text"
                            name="institution"
                            value="{{ old('institution') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition"
                            placeholder="Your University/Organization"
                        />
                    </div>
                </div>

                <!-- Grid for Password Fields -->
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition @error('password') border-red-500 @enderror"
                            placeholder="••••••••"
                        />
                        <p class="mt-2 text-xs text-gray-500">At least 8 characters</p>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Confirmation Field -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                            Confirm Password
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition"
                            placeholder="••••••••"
                        />
                    </div>
                </div>

                <!-- Terms & Conditions -->
                <div class="flex items-start space-x-3 bg-gray-50 p-4 rounded-lg">
                    <input
                        id="agree"
                        type="checkbox"
                        name="agree"
                        required
                        class="h-5 w-5 text-teal-600 focus:ring-teal-500 border-gray-300 rounded cursor-pointer mt-1"
                    />
                    <label for="agree" class="text-sm text-gray-700 cursor-pointer">
                        I agree to the <a href="/page/terms" class="text-teal-600 hover:text-teal-700 font-medium">Terms of Service</a> and 
                        <a href="/page/privacy" class="text-teal-600 hover:text-teal-700 font-medium">Privacy Policy</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-teal-600 to-teal-700 text-white font-semibold py-3 px-4 rounded-lg hover:from-teal-700 hover:to-teal-800 transition shadow-md"
                >
                    Create Account
                </button>
            </form>

            <!-- Footer Links -->
            <div class="px-8 py-6 bg-gray-50 border-t border-gray-100 text-center">
                <span class="text-gray-600 text-sm">Already have an account?</span>
                <a href="{{ route('login') }}" class="ml-1 text-teal-600 hover:text-teal-700 font-semibold transition">
                    Sign in here
                </a>
            </div>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-teal-50 shadow-md border border-teal-200 rounded-xl p-6">
            <div class="grid md:grid-cols-2 gap-6 text-sm">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-teal-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Unlimited Downloads</p>
                        <p class="text-gray-600">Access all journals as a registered user</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-teal-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <p class="font-medium text-gray-900">Track Your Reading</p>
                        <p class="text-gray-600">View your download history anytime</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

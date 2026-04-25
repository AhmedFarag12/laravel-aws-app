@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="bg-white p-6 rounded shadow max-w-md mx-auto">
        <h1 class="text-2xl font-bold mb-4">Register</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-3">
            @csrf

            <div>
                <label class="block mb-1 text-sm font-medium">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Password</label>
                <input type="password" name="password" required
                       class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 text-sm font-medium">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Register
            </button>
        </form>

        <p class="text-sm text-center mt-4">
            Already have an account? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
        </p>
    </div>
@endsection

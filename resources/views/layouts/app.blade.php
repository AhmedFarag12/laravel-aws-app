<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Todo App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow px-6 py-3 flex justify-between items-center">
        <a href="{{ route('home') }}" class="font-bold text-lg">Todos</a>
        <div class="space-x-3 flex items-center">
            @auth
                <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600 hover:underline text-sm">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline text-sm">Login</a>
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline text-sm">Register</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        @if (session('status'))
            <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>

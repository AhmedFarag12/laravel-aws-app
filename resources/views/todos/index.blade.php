@extends('layouts.app')

@section('title', 'My Todos')

@section('content')
    <h1 class="text-2xl font-bold mb-4">My Todos</h1>

    <form method="POST" action="{{ route('todos.store') }}" class="bg-white p-4 rounded shadow mb-6 space-y-3">
        @csrf

        <div>
            <input type="text" name="title" placeholder="Title" value="{{ old('title') }}" required
                   class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <textarea name="description" placeholder="Description (optional)" rows="2"
                      class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Add Todo
        </button>
    </form>

    <div class="space-y-2">
        @forelse ($todos as $todo)
            <div class="bg-white p-4 rounded shadow flex items-start justify-between gap-3">
                <div class="flex-1 flex items-start gap-3">
                    <form method="POST" action="{{ route('todos.update', $todo) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_completed" value="{{ $todo->is_completed ? 0 : 1 }}">
                        <button type="submit" class="text-xl leading-none mt-0.5">
                            {{ $todo->is_completed ? '✅' : '⬜' }}
                        </button>
                    </form>

                    <div class="flex-1">
                        <p class="{{ $todo->is_completed ? 'line-through text-gray-500' : 'font-medium' }}">
                            {{ $todo->title }}
                        </p>
                        @if ($todo->description)
                            <p class="text-sm text-gray-500 mt-1">{{ $todo->description }}</p>
                        @endif
                        <p class="text-xs text-gray-400 mt-1">{{ $todo->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('todos.destroy', $todo) }}"
                      onsubmit="return confirm('Delete this todo?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                </form>
            </div>
        @empty
            <p class="text-center text-gray-500 bg-white p-6 rounded shadow">No todos yet. Add one above!</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $todos->links() }}</div>
@endsection

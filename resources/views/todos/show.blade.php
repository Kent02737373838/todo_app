@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $todo->title }}</h2>
            <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                         {{ $todo->completed ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                {{ $todo->completed ? 'Completed' : 'Pending' }}
            </span>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('todos.edit', $todo) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">
                Edit
            </a>
            <form action="{{ route('todos.destroy', $todo) }}" method="POST" 
                  onsubmit="return confirm('Are you sure you want to delete this todo?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                    Delete
                </button>
            </form>
        </div>
    </div>

    @if($todo->description)
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Description</h3>
            <p class="text-gray-600 whitespace-pre-wrap">{{ $todo->description }}</p>
        </div>
    @endif

    <div class="border-t pt-4 text-sm text-gray-500">
        <p>Created: {{ $todo->created_at->format('M d, Y h:i A') }}</p>
        <p>Last Updated: {{ $todo->updated_at->format('M d, Y h:i A') }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('todos.index') }}" 
           class="text-blue-500 hover:text-blue-700">
            ← Back to all todos
        </a>
    </div>
</div>
@endsection 
@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">All Todos</h2>
        <a href="{{ route('todos.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
            Add New Todo
        </a>
    </div>

    @if($todos->isEmpty())
        <p class="text-gray-500 text-center py-8">No todos yet. Create your first one!</p>
    @else
        <div class="space-y-3">
            @foreach($todos as $todo)
                <div class="border border-gray-200 rounded-lg p-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center space-x-4 flex-1">
                        <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="w-6 h-6 rounded border-2 flex items-center justify-center
                                           {{ $todo->completed ? 'bg-green-500 border-green-500' : 'border-gray-300' }}">
                                @if($todo->completed)
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @endif
                            </button>
                        </form>
                        
                        <div class="flex-1">
                            <h3 class="font-semibold {{ $todo->completed ? 'line-through text-gray-500' : 'text-gray-800' }}">
                                {{ $todo->title }}
                            </h3>
                            @if($todo->description)
                                <p class="text-sm text-gray-600 mt-1">{{ Str::limit($todo->description, 100) }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('todos.show', $todo) }}" 
                           class="text-blue-500 hover:text-blue-700 px-3 py-1">
                            View
                        </a>
                        <a href="{{ route('todos.edit', $todo) }}" 
                           class="text-yellow-500 hover:text-yellow-700 px-3 py-1">
                            Edit
                        </a>
                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this todo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 px-3 py-1">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
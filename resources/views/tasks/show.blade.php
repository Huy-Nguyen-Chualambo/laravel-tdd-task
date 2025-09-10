@extends('layouts.simple')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Task Details</h1>
        <div class="flex space-x-2">
            <a href="{{ route('tasks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Back to Tasks
            </a>
            <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Edit Task
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ $task->title }}</h2>
            
            <div class="mb-4">
                <span class="inline-block px-3 py-1 text-sm rounded-full
                    @if($task->status === 'completed') bg-green-100 text-green-800
                    @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucwords(str_replace('_', ' ', $task->status)) }}
                </span>
            </div>

            @if($task->description)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Description</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $task->description }}</p>
                </div>
            @endif

            <div class="border-t pt-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
                    <div>
                        <strong>Created:</strong> {{ $task->created_at->format('F d, Y \a\t g:i A') }}
                    </div>
                    <div>
                        <strong>Last Updated:</strong> {{ $task->updated_at->format('F d, Y \a\t g:i A') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="flex space-x-4 pt-4 border-t">
            <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Edit Task
            </a>
            <form class="inline" method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Are you sure you want to delete this task?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                    Delete Task
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

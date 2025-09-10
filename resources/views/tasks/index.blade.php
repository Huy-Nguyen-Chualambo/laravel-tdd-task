@extends('layouts.simple')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">My Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Create New Task
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        @if($tasks->count() > 0)
            <div class="space-y-4">
                @foreach($tasks as $task)
                    <div class="border border-gray-200 rounded p-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-lg">{{ $task->title }}</h3>
                                @if($task->description)
                                    <p class="text-gray-600 mt-1">{{ $task->description }}</p>
                                @endif
                                <div class="mt-2">
                                    <span class="inline-block px-2 py-1 text-xs rounded-full
                                        @if($task->status === 'completed') bg-green-100 text-green-800
                                        @elseif($task->status === 'in_progress') bg-yellow-100 text-yellow-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucwords(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                    <span class="text-sm text-gray-500 ml-2">
                                        {{ $task->created_at->format('M d, Y') }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('tasks.show', $task) }}" class="text-blue-600 hover:text-blue-800">View</a>
                                <a href="{{ route('tasks.edit', $task) }}" class="text-green-600 hover:text-green-800">Edit</a>
                                <form class="inline" method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-500 text-lg">No tasks found.</p>
                <a href="{{ route('tasks.create') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Create Your First Task
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

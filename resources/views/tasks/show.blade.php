@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <section class="mb-4">
        <h1>{{ $task->title }}</h1>
        <p class="mb-2">{{ $task->description }}</p>
        <p><strong>Status:</strong> {{ $task->is_completed ? 'Completed' : 'Pending' }}</p>
        <p><strong>Created At:</strong> {{ $task->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Updated At:</strong> {{ $task->updated_at->format('Y-m-d H:i') }}</p>
    </section>
    <div>
        <a class="link" href="{{ route('tasks.index') }}">Back to Task List</a> | 
        <a class="link" href="{{ route('tasks.edit', $task) }}">Edit Task</a> | 
        <form 
        action="{{ route('tasks.destroy', $task) }}" 
        method="POST" 
        style="display:inline;"
        onsubmit="return confirm('Do you really want to delete this task?');"
        >
        @csrf
        @method('DELETE')
        <button class="btn-link" type="submit">Delete Task</button>
    </form>
</div>
@endsection
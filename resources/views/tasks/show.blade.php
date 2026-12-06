@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <h1>{{ $task->title }}</h1>
    <p>{{ $task->description }}</p>
    <p>Status: {{ $task->is_completed ? 'Completed' : 'Pending' }}</p>
    <a href="{{ route('tasks.index') }}">Back to Task List</a>
    <a href="{{ route('tasks.edit', $task->id) }}">Edit Task</a>
    <form 
        action="{{ route('tasks.destroy', $task->id) }}" 
        method="POST" 
        style="display:inline;"
        onsubmit="return confirm('Do you really want to delete this task?');"
        >
        @csrf
        @method('DELETE')
        <button class="btn-link" type="submit">Delete Task</button>
    </form>
@endsection
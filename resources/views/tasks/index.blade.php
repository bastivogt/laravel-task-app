@extends('layouts.app')

@section('title', 'Task List')

@section('content')
    <h1>Task List</h1>
    <a href="{{ route('tasks.create') }}">Create New Task</a>
    @if($tasks->isEmpty())
        <p>No tasks available.</p>
    @else
        <ul>
            @foreach($tasks as $task)
                <li><a href="{{ route('tasks.show', $task->id) }}">{{ $task->title }} - {{ $task->is_completed ? 'Completed' : 'Pending' }}</a></li>
            @endforeach
        </ul>
    @endif
@endsection
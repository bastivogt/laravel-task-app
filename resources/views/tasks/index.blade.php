@extends('layouts.app')

@section('title', 'Task List')

@section('content')
    <h1>Task List</h1>
    <a class="link" href="{{ route('tasks.create') }}">Create New Task</a>
    <br/>
    <br/>
    @if($tasks->isEmpty())
        <p>No tasks available.</p>
    @else
        <ul>
            @foreach($tasks as $task)
                <li><a class="link" href="{{ route('tasks.show', $task) }}">{{ $task->title }} - {{ $task->is_completed ? 'Completed' : 'Pending' }}</a></li>
            @endforeach
        </ul>
    @endif

    @if ($tasks->count())
        <nav>
            {{ $tasks->links() }}
        </nav>
    @endif
@endsection
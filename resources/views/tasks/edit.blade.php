@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <h1>Edit Task</h1>
    <section class="mb-4">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            @include('tasks._form', ['task' => $task])
            <button class="btn" type="submit">Update Task</button>
        </form>
    </section>
    <section class="mb-4">
        <a class="link" href="{{ route('tasks.index') }}">Back to Task List</a>
    </section>

@endsection
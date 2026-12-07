@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
    <h1>Create Task</h1>
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        @include('tasks._form', ['task' => null])
        <button class="btn" type="submit">Create Task</button>
    </form>
@endsection
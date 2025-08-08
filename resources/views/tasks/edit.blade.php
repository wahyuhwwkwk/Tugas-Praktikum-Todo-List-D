@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Edit Task</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $task->title }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $task->description }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ $task->date }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="penting" {{ $task->status == 'penting' ? 'selected' : '' }}>Penting</option>
                <option value="kurang penting" {{ $task->status == 'kurang penting' ? 'selected' : '' }}>Kurang Penting</option>
                <option value="tidak penting" {{ $task->status == 'tidak penting' ? 'selected' : '' }}>Tidak Penting</option>
            </select>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_completed" class="form-check-input" {{ $task->is_completed ? 'checked' : '' }}>
            <label class="form-check-label">Completed</label>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection

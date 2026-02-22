@extends('layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Edit Task</h1>
    </div>

    <div class="border rounded p-4">
        <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="project_id" value="{{ $task->project_id }}">

            <div>
                <label class="block mb-1 font-medium">Title</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}"
                    class="w-full border rounded px-3 py-2">
                @error('title')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="backlog" @selected(old('status', $task->status) === 'backlog')>Backlog</option>
                    <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>In progress</option>
                    <option value="completed" @selected(old('status', $task->status) === 'completed')>Completed</option>
                </select>
                @error('status')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update
                </button>

                <a href="{{ route('projects.show', $task->project_id) }}" class="px-4 py-2 border rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection

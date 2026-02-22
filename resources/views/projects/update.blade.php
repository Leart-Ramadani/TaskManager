@extends('layout')

@section('content')
    <div class="max-w-xl">
        <h1 class="text-2xl font-semibold mb-2">
            Update Project
        </h1>

        <p class="text-gray-500 text-sm mb-6">
            Editing: <span class="font-medium text-gray-700">{{ $project->title }}</span>
        </p>

        <form action="{{ route('projects.update', $project->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Title
                </label>

                <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500
                              @error('title') border-red-500 @enderror">

                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Project Type
                </label>

                <select name="project_type_id" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($types as $type)
                        <option value="{{ $type->id }}"
                            {{ old('project_type_id', $project->project_type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>

                <select name="status"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="draft" {{ $project->status === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="active" {{ $project->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ $project->status === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="archived" {{ $project->status === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Update
                </button>

                <a href="{{ route('projects.index') }}" class="text-gray-600 hover:underline text-sm">
                    Cancel
                </a>
            </div>

        </form>
    </div>
@endsection

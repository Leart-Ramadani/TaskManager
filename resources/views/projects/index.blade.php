@extends('layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">Projects</h1>

        <a href="{{ route('projects.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
            + Create
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr class="text-left text-sm font-medium text-gray-600">
                    <th class="px-4 py-3 border-b">#</th>
                    <th class="px-4 py-3 border-b">Title</th>
                    <th class="px-4 py-3 border-b">Type</th>
                    <th class="px-4 py-3 border-b">Status</th>
                    <th class="px-4 py-3 border-b">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @foreach ($projects as $project)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 border-b">{{ $project->id }}</td>
                        <td class="px-4 py-3 border-b font-medium">
                            {{ $project->title }}
                        </td>
                        <td class="px-4 py-3 border-b">
                            {{ $project->projectType?->name }}
                        </td>
                        <td class="px-4 py-3 border-b capitalize">
                            {{ $project->status }}
                        </td>
                        <td class="px-4 py-3 border-b">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('projects.edit', $project->id) }}" class="text-blue-600 hover:underline">
                                    Edit
                                </a>
                                <a href="{{ route('projects.show', $project->id) }}" class="text-green-600 hover:underline">
                                    View
                                </a>
                                <form action="{{ route('projects.delete', $project->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach

                @if ($projects->isEmpty())
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No projects found.
                        </td>
                    </tr>
                @endif

            </tbody>
        </table>
    </div>
@endsection

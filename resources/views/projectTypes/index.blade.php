@extends('layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">Project Types</h1>

        <a href="{{ route('project-types.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700 transition">
            + Create
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr class="text-left text-sm font-medium text-gray-600">
                    <th class="px-4 py-3 border-b">#</th>
                    <th class="px-4 py-3 border-b">Name</th>
                    <th class="px-4 py-3 border-b">Actions</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
                @foreach ($types as $type)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 border-b">{{ $type->id }}</td>
                        <td class="px-4 py-3 border-b">{{ $type->name }}</td>
                        <td class="px-4 py-3 border-b">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('project-types.edit', $type->id) }}"
                                    class="text-blue-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('project-types.delete', $type->id) }}" method="POST"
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

                @if ($types->isEmpty())
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                            No project types found.
                        </td>
                    </tr>
                @endif

            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
@endsection

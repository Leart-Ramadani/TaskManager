@extends('layout')

@section('content')
    <div class="max-w-xl">
        <h1 class="text-2xl font-semibold mb-2">
            Update Project Type
        </h1>
        <p class="text-gray-500 text-sm mb-6">
            Editing: <span class="font-medium text-gray-700">{{ $type->name }}</span>
        </p>

        <form action="{{ route('project-types.update', $type->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Name
                </label>

                <input type="text" name="name" value="{{ old('name', $type->name) }}"
                    placeholder="Enter project type name" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              @error('name') border-red-500 @enderror">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Update
                </button>

                <a href="{{ route('project-types.index') }}" class="text-gray-600 hover:underline text-sm">
                    Cancel
                </a>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
@endsection

@extends('layout')

@section('content')
    <div class="max-w-xl">
        <h1 class="text-2xl font-semibold mb-6">Create Project Type</h1>

        <form action="{{ route('project-types.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Name
                </label>

                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter project type name" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                              @error('name') border-red-500 @enderror">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-md text-sm hover:bg-blue-700 transition">
                    Submit
                </button>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
@endsection

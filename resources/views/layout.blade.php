<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen font-[instrument-sans] text-gray-800">

    <div class="max-w-6xl mx-auto px-6 py-8">
        <nav class="bg-white shadow-sm rounded-lg px-6 py-4 mb-8">
            <ul class="flex gap-6 text-sm font-medium">
                <li>
                    <a href="{{ route('project-types.index') }}"
                        class="text-blue-600 hover:text-blue-800 hover:underline transition">
                        Project Types
                    </a>
                </li>
                <li>
                    <a href="{{ route('projects.index') }}"
                        class="text-blue-600 hover:text-blue-800 hover:underline transition">
                        Projects
                    </a>
                </li>
            </ul>
        </nav>

        <div class="bg-white shadow-sm rounded-lg p-6">
            @yield('content')
        </div>

    </div>

    @yield('scripts')
</body>

</html>

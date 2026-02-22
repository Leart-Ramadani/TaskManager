@extends('layout')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">
            {{ $project->title }}
        </h1>
        <p class="text-gray-500 text-sm">
            Status: <span id="project-status" class="capitalize">{{ $project->status }}</span>
        </p>
    </div>

    <div class="mb-6">
        <form action="{{ route('tasks.store') }}" method="POST" class="flex gap-3">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">

            <input type="text" name="title" placeholder="New task..." class="flex-1 px-4 py-2 border rounded-md">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md">
                Add
            </button>
        </form>

        @if ($errors->any())
            <div class="mt-3 text-sm text-red-600">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="mb-4 flex gap-3">
        <input id="task-search" type="text" class="border rounded px-3 py-2 w-full" placeholder="Search tasks..." />

        <select id="filter-status" class="border rounded px-3 py-2">
            <option value="all">All</option>
            <option value="backlog">Backlog</option>
            <option value="in_progress">In progress</option>
            <option value="completed">Completed</option>
        </select>
    </div>
    <div id="tasks-list">
        @foreach ($project->tasks as $task)
            <div class="task-row flex justify-between items-center border rounded p-3 mb-2">
                <div>
                    <div class="font-medium">{{ $task->title }}</div>
                </div>

                <div class="flex items-center gap-3">
                    <select class="task-status-dropdown border rounded px-2 py-1" data-task-id="{{ $task->id }}">
                        <option value="backlog" @selected($task->status === 'backlog')>Backlog</option>
                        <option value="in_progress" @selected($task->status === 'in_progress')>In progress</option>
                        <option value="completed" @selected($task->status === 'completed')>Completed</option>
                    </select>
                    <a href="{{ route('tasks.edit', $task->id) }}" class="text-sm text-blue-600">
                        Edit
                    </a>
                    <form action="{{ route('tasks.delete', $task->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div id="task-action-error" class="mt-4 text-sm text-red-600 hidden"></div>
@endsection

@section('scripts')
    <script>
        const csrfToken = "{{ csrf_token() }}";
        const projectId = "{{ $project->id }}";

        const tasksList = document.getElementById('tasks-list');

        async function fetchTasks() {
            const searchValue = document.getElementById('task-search').value.trim();
            const statusValue = document.getElementById('filter-status').value;

            const params = new URLSearchParams();
            params.set('search', searchValue);
            params.set('status', statusValue);

            const res = await fetch(`/projects/${projectId}/tasks?` + params.toString(), {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!res.ok) return;

            const data = await res.json();
            if (!data.success) return;

            renderTasks(data.tasks);
        }

        function renderTasks(tasks) {
            tasksList.innerHTML = tasks.map(t => `
            <div class="task-row flex justify-between items-center border rounded p-3 mb-2">
                <div>
                    <div class="font-medium">${t.title}</div>
                </div>

                <div class="flex items-center gap-3">
                    <select class="task-status-dropdown border rounded px-2 py-1" data-task-id="${t.id}">
                        <option value="backlog" ${t.status === 'backlog' ? 'selected' : ''}>Backlog</option>
                        <option value="in_progress" ${t.status === 'in_progress' ? 'selected' : ''}>In progress</option>
                        <option value="completed" ${t.status === 'completed' ? 'selected' : ''}>Completed</option>
                    </select>
                    <a href="/tasks/${t.id}/edit" class="text-sm text-blue-600">Edit</a>

                    <form action="/tasks/${t.id}" method="POST">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="text-red-600">Delete</button>
                    </form>
                </div>
            </div>
        `).join('');

            bindStatusDropdowns();
        }

        function bindStatusDropdowns() {
            document.querySelectorAll('.task-status-dropdown').forEach(drop => {
                drop.addEventListener('change', async () => {
                    const taskId = drop.dataset.taskId;
                    const newStatus = drop.value;

                    const res = await fetch(`/tasks/${taskId}/status`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            status: newStatus
                        })
                    });

                    if (!res.ok) {
                        await fetchTasks();
                        return;
                    }

                    const data = await res.json();

                    if (data.project && data.project.status) {
                        const el = document.getElementById('project-status');
                        if (el) el.textContent = data.project.status;
                    }

                    await fetchTasks();
                });
            });
        }

        document.getElementById('task-search').addEventListener('input', fetchTasks);
        document.getElementById('filter-status').addEventListener('change', fetchTasks);

        bindStatusDropdowns();
    </script>
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:400,600,700&family=space-grotesk:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="tasks">
        <div class="tasks-hero">
            <div>
                <div class="tasks-title">Tasks</div>
                <div class="tasks-subtitle">Plan your day, track progress, and finish strong.</div>
            </div>
            <div class="tasks-actions">
                <a href="{{ route('tasks.create') }}">New Task</a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total</div>
                <div class="stat-number">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Todo</div>
                <div class="stat-number">{{ $stats['todo'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">In Progress</div>
                <div class="stat-number">{{ $stats['in_progress'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Done</div>
                <div class="stat-number">{{ $stats['done'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Overdue</div>
                <div class="stat-number">{{ $stats['overdue'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Completion</div>
                <div class="stat-number">{{ $stats['completion'] }}%</div>
            </div>
        </div>

        @php
            $currentStatus = request('status', 'all');
            $currentPriority = request('priority', 'all');
            $currentSearch = request('q', '');
            $currentSort = request('sort_deadline');
            $nextSort = $currentSort === 'asc' ? 'desc' : 'asc';
            $sortLabel = $currentSort === 'asc' ? 'Deadline ↓' : 'Deadline ↑';
        @endphp

        <div class="filters">
            <form method="GET" action="{{ route('tasks.index') }}" class="filters-form" id="filtersForm">
                <input
                    type="text"
                    name="q"
                    placeholder="Search title or description..."
                    value="{{ $currentSearch }}"
                    class="search-input"
                >
                <select name="priority" class="filter-select">
                    <option value="all" @selected($currentPriority === 'all')>All priorities</option>
                    <option value="low" @selected($currentPriority === 'low')>Low</option>
                    <option value="medium" @selected($currentPriority === 'medium')>Medium</option>
                    <option value="high" @selected($currentPriority === 'high')>High</option>
                </select>
                <button type="submit" class="btn-primary">Search</button>
                <a href="{{ route('tasks.index') }}" class="btn-link">Reset</a>
            </form>
            <div class="filters-right">
                <a href="{{ request()->fullUrlWithQuery(['sort_deadline' => $nextSort, 'page' => 1]) }}" class="sort-btn">
                    {{ $sortLabel }}
                </a>
            </div>
        </div>

        <div class="tabs">
            <a href="{{ request()->fullUrlWithQuery(['status' => 'all', 'page' => 1]) }}" class="tab {{ $currentStatus === 'all' ? 'active' : '' }}">All</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'todo', 'page' => 1]) }}" class="tab {{ $currentStatus === 'todo' ? 'active' : '' }}">Todo</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'in_progress', 'page' => 1]) }}" class="tab {{ $currentStatus === 'in_progress' ? 'active' : '' }}">In Progress</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'done', 'page' => 1]) }}" class="tab {{ $currentStatus === 'done' ? 'active' : '' }}">Done</a>
        </div>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($tasks->count() === 0)
        <div class="task-empty">No tasks yet.</div>
    @else
        <table class="tasks-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Deadline</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td><span class="badge {{ $task->priority }}">{{ $task->priority }}</span></td>
                        <td><span class="badge {{ $task->status }}">{{ $task->status }}</span></td>
                        <td>{{ $task->deadline ?? '-' }}</td>
                        <td class="task-links">
                            <a href="{{ route('tasks.show', $task) }}">View</a> |
                            <a href="{{ route('tasks.edit', $task) }}">Edit</a> |
                            <button type="button">Archive</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $tasks->links() }}
        </div>
    @endif
    </div>
</body>
</html>

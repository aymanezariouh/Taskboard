<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Details</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:400,600,700&family=space-grotesk:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="tasks-shell">
        <div class="form-title">Task Details</div>
        <div class="form-subtitle">Review the full task information.</div>

        <div class="detail-card">
            <div class="detail-list">
                <div><strong>Title:</strong> {{ $task->title }}</div>
                <div><strong>Description:</strong> {{ $task->description ?? '-' }}</div>
                <div><strong>Deadline:</strong> {{ $task->deadline ?? '-' }}</div>
                <div><strong>Priority:</strong> <span class="badge {{ $task->priority }}">{{ $task->priority }}</span></div>
                <div><strong>Status:</strong> <span class="badge {{ $task->status }}">{{ $task->status }}</span></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('tasks.edit', $task) }}" class="btn-primary">Edit</a>
            <a href="{{ route('tasks.index') }}" class="btn-link">Back</a>
        </div>
    </div>
</body>
</html>

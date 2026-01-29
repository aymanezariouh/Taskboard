<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:400,600,700&family=space-grotesk:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="tasks-shell">
        <div class="form-title">Edit Task</div>
        <div class="form-subtitle">Update details and keep things current.</div>

        <form action="{{ route('tasks.update', $task) }}" method="post">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-field full">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ old('title', $task->title) }}" required>
                    @error('title') <div style="color:red;">{{ $message }}</div> @enderror
                </div>

                <div class="form-field full">
                    <label>Description</label>
                    <textarea name="description" rows="3">{{ old('description', $task->description) }}</textarea>
                    @error('description') <div style="color:red;">{{ $message }}</div> @enderror
                </div>

                <div class="form-field">
                    <label>Deadline</label>
                    <input type="date" name="deadline" value="{{ old('deadline', $task->deadline) }}">
                    @error('deadline') <div style="color:red;">{{ $message }}</div> @enderror
                </div>

                <div class="form-field">
                    <label>Priority</label>
                    <select name="priority" required>
                        <option value="low" @selected(old('priority', $task->priority) === 'low')>low</option>
                        <option value="medium" @selected(old('priority', $task->priority) === 'medium')>medium</option>
                        <option value="high" @selected(old('priority', $task->priority) === 'high')>high</option>
                    </select>
                    @error('priority') <div style="color:red;">{{ $message }}</div> @enderror
                </div>

                <div class="form-field full">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="todo" @selected(old('status', $task->status) === 'todo')>todo</option>
                        <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>in_progress</option>
                        <option value="done" @selected(old('status', $task->status) === 'done')>done</option>
                    </select>
                    @error('status') <div style="color:red;">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Update</button>
                <a href="{{ route('tasks.index') }}" class="btn-link">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>

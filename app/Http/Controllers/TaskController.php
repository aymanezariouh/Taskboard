<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Task::class, 'task');
    }

    public function index()
    {
        $user = auth()->user();

        $search = trim((string) request('q'));
        $priority = request('priority', 'all');
        $status = request('status', 'all');
        $sortDeadline = request('sort_deadline');

        $query = $user->tasks();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (in_array($priority, ['low', 'medium', 'high'], true)) {
            $query->where('priority', $priority);
        }

        if (in_array($status, ['todo', 'in_progress', 'done'], true)) {
            $query->where('status', $status);
        }

        if (in_array($sortDeadline, ['asc', 'desc'], true)) {
            $query->orderByRaw('deadline is null')
                ->orderBy('deadline', $sortDeadline);
        } else {
            $query->latest();
        }

        $tasks = $query->paginate(10)->withQueryString();

        $base = $user->tasks();
        $total = $base->count();
        $todo = (clone $base)->where('status', 'todo')->count();
        $inProgress = (clone $base)->where('status', 'in_progress')->count();
        $done = (clone $base)->where('status', 'done')->count();
        $overdue = (clone $base)
            ->where('status', '!=', 'done')
            ->whereNotNull('deadline')
            ->where('deadline', '<', Carbon::today())
            ->count();
        $completion = $total > 0 ? round(($done / $total) * 100) : 0;

        $stats = [
            'total' => $total,
            'todo' => $todo,
            'in_progress' => $inProgress,
            'done' => $done,
            'overdue' => $overdue,
            'completion' => $completion,
        ];

        return view('tasks.index', compact('tasks', 'stats'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateTask($request);
        $request->user()->tasks()->create($data);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $this->validateTask($request);
        $task->update($data);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task archived successfully.');
    }

    private function validateTask(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);
    }
}

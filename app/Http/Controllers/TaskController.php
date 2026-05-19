<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Task::class);

        $tasks = Task::with('assignedTo')
            ->when(!auth()->user()->can('tasks.manage'), fn($q) => 
                $q->where(fn($query) => $query->where('assigned_to', auth()->id())->orWhere('creator_id', auth()->id()))
            )
            ->when($request->title, fn($q) => $q->where('title', 'like', "%{$request->title}%"))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->assigned_to, fn($q) => $q->where('assigned_to', $request->assigned_to))
            ->when($request->due_date_from, fn($q) => $q->whereDate('due_date', '>=', $request->due_date_from))
            ->when($request->due_date_to, fn($q) => $q->whereDate('due_date', '<=', $request->due_date_to))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Tasks/Index', [
            'tasks' => TaskResource::collection($tasks),
            'filters' => $request->only(['title', 'status', 'priority', 'assigned_to', 'due_date_from', 'due_date_to']),
            'users' => User::select('id', 'name')->get(),
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        $this->authorize('create', Task::class);

        $task = Task::create($request->validated() + ['creator_id' => auth()->id()]);

        if ($task->assigned_to && $task->assigned_to !== auth()->id()) {
            $assignee = User::find($task->assigned_to);
            if ($assignee) {
                $assignee->notify(new \App\Notifications\RecordAssigned('task', $task->id, $task->title, "/app/tasks/{$task->id}", auth()->user()->name));
            }
        }

        return back()->with('success', 'Task created.');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task);

        return Inertia::render('Tasks/Show', [
            'task' => new TaskResource($task->load('assignedTo')),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $oldAssignedTo = $task->assigned_to;
        $task->update($request->validated());

        if ($task->assigned_to && $task->assigned_to !== $oldAssignedTo && $task->assigned_to !== auth()->id()) {
            $assignee = User::find($task->assigned_to);
            if ($assignee) {
                $assignee->notify(new \App\Notifications\RecordAssigned('task', $task->id, $task->title, "/app/tasks/{$task->id}", auth()->user()->name));
            }
        }

        return back()->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return back()->with('success', 'Task deleted.');
    }
}

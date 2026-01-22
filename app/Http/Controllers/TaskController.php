<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\SaveTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Throwable;

class TaskController extends Controller
{
    public function index()
    {
        try {
            $user = Auth::user();

            $query = Task::with(['creator', 'assigned'])
                ->where('status', true)
                ->orderByDesc('created_at');

            // Si no es admin → solo tareas asignadas
            if ($user->role !== 'admin') {
                $query->where('user_assigned', $user->id);
            }

            return response()->json($query->get());

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Error al obtener tareas',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(SaveTaskRequest $request)
    {
        try {
            $user = Auth::user();
            $data = $request->validated();

            $task = Task::create([
                'title' => $data['title'],
                'description' => $data['description'],
                'task_status' => $data['task_status'] ?? Task::TASK_STATUS_PENDING,
                'status' => true,
                'user_creator' => $user->id,
                'user_assigned' => $user->role === 'admin'
                    ? ($data['user_assigned'] ?? null)
                    : $user->id,
            ]);

            $task->load(['creator', 'assigned']);

            return response()->json($task, 201);

        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Error al crear la tarea',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show(Task $task)
    {
        $task->load(['creator', 'assigned']);
        return response()->json($task);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        $task->load(['creator', 'assigned']);
        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $task->update(['status' => false]);
        return response()->json(['message' => 'Tarea eliminada']);
    }
}

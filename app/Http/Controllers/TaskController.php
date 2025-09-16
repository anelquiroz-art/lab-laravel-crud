<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\TaskRepositoryInterface;

class TaskController extends Controller
{
    protected $repo;

    // Inyección del repositorio en el constructor
    public function __construct(TaskRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    // GET /api/tasks → lista todas las tareas
    public function index()
    {
        return response()->json($this->repo->all());
    }

    // GET /api/tasks/{id} → muestra una tarea
    public function show($id)
    {
        $task = $this->repo->find((int)$id);
        if (!$task) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($task);
    }

    // POST /api/tasks → crea una nueva tarea
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'completed' => 'required|boolean'
        ]);

        $task = $this->repo->create($data);
        return response()->json($task, 201);
    }

    // PUT /api/tasks/{id} → actualiza una tarea
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'sometimes|string',
            'completed' => 'sometimes|boolean'
        ]);

        $task = $this->repo->update((int)$id, $data);
        if (!$task) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($task);
    }

    // DELETE /api/tasks/{id} → elimina una tarea
    public function destroy($id)
    {
        $deleted = $this->repo->delete((int)$id);
        if (!$deleted) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json(null, 204);
    }
}


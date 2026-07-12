<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;


class TaskController extends Controller
{


    public function index(Request $request)
    {

        $query = Task::where(
            'user_id',
            auth()->id()
        );

        // Recherche
        if ($request->search) {
            $query->where(function ($q) use ($request) {

                $q->where(
                    'title',
                    'like',
                    "%{$request->search}%"
                )
                    ->orWhere(
                        'description',
                        'like',
                        "%{$request->search}%"
                    );

            });

        }

        // Filtre statut
        if ($request->status) {
            $query->where(
                'status',
                $request->status
            );
        }


        // Filtre priorité
        if ($request->priority) {
            $query->where(
                'priority',
                $request->priority
            );
        }


        // Filtre date
        if ($request->due_date) {
            $query->whereDate(
                'due_date',
                $request->due_date
            );
        }

        // Tri

        $query->orderBy(
            'created_at',
            'desc'
        );


        return TaskResource::collection(
            $query->paginate(10)
        );

    }


    public function store(Request $request)
    {

        $data = $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'nullable|string',

            'due_date' => 'nullable|date',

            'priority' => 'in:low,medium,high',

            'status' => 'in:todo,in_progress,completed',

            'tags' => 'nullable|array'

        ]);

        $data['user_id'] = auth()->id();

        $task = Task::create($data);

        return new TaskResource($task);
    }

    public function show(Task $task)
    {

        $this->authorizeTask($task);


        return new TaskResource($task);

    }


    public function update(Request $request, Task $task)
    {

        $this->authorizeTask($task);

        $data = $request->validate([

            'title' => 'sometimes|string|max:255',

            'description' => 'nullable|string',

            'due_date' => 'nullable|date',

            'priority' => 'in:low,medium,high',

            'status' => 'in:todo,in_progress,completed',

            'tags' => 'nullable|array'

        ]);


        $task->update($data);


        return new TaskResource($task);

    }



    public function destroy(Task $task)
    {

        $this->authorizeTask($task);

        $task->delete();

        return response()->json([

            'message' => 'Task deleted successfully'

        ]);

    }





    private function authorizeTask(Task $task)
    {

        if ($task->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

    }


}
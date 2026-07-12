<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;

use App\Models\Project;

use App\Http\Requests\StoreProjectRequest;

use App\Http\Requests\UpdateProjectRequest;

use App\Http\Resources\ProjectResource;

use Illuminate\Http\Request;



class ProjectController extends Controller
{


    public function index(Request $request)
    {


        $projects = Project::where(
            'user_id',
            auth()->id()
        )


            ->when(
                $request->search,
                function ($query) use ($request) {

                    $query->where(
                        'name',
                        'like',
                        "%{$request->search}%"
                    );

                }

            )


            ->latest()

            ->paginate(10);



        return ProjectResource::collection($projects);


    }








    public function store(StoreProjectRequest $request)
    {


        $project = Project::create([

            'user_id' => auth()->id(),

            ...$request->validated()

        ]);



        return new ProjectResource($project);

    }









    public function show(Project $project)
    {


        $this->authorizeProject($project);



        return new ProjectResource($project);


    }









    public function update(
        UpdateProjectRequest $request,
        Project $project
    ) {


        $this->authorizeProject($project);



        $project->update(
            $request->validated()
        );



        return new ProjectResource($project);


    }








    public function destroy(Project $project)
    {


        $this->authorizeProject($project);



        $project->delete();



        return response()->json([

            'message' => 'Project deleted successfully'

        ]);


    }








    private function authorizeProject(Project $project)
    {


        if ($project->user_id !== auth()->id()) {


            abort(
                403,
                'Unauthorized'
            );


        }


    }


}
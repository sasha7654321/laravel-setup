<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;

class ProjectController extends Controller
{
    // список проєктів з пагінацією
    public function index()
    {
        $projects = Project::paginate(10);

        return ProjectResource::collection($projects);
    }

    // створення проєкту
    public function store(StoreProjectRequest $request)
    {
        $project = Project::create($request->validated());

        return new ProjectResource($project);
    }

    // один проєкт за id
    public function show(Project $project)
    {
        return new ProjectResource($project);
    }

    // оновлення проєкту
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $project->update($request->validated());

        return new ProjectResource($project);
    }

    // видалення проєкту
    public function destroy(Project $project)
    {
        $project->delete();

        return response()->noContent();
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectType;
use App\Services\ProjectService;

class ProjectController extends Controller
{
    public function __construct(public ProjectService $projectService) {}

    public function index()
    {
        $projects = Project::with('projectType')->latest()->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $types = ProjectType::all();

        return view('projects.create', compact('types'));
    }

    public function store(ProjectRequest $request)
    {
        $this->projectService->store($request->validated());

        return redirect()->route('projects.index');
    }

    public function edit($projectId)
    {
        $project = Project::findOrFail($projectId);
        $types = ProjectType::all();

        return view('projects.update', compact('project', 'types'));
    }

    public function update(ProjectRequest $request, $projectId)
    {
        $this->projectService->update($projectId, $request->validated());

        return redirect()->route('projects.index');
    }

    public function show($projectId)
    {
        $project = Project::with('tasks')->findOrFail($projectId);

        return view('projects.show', compact('project'));
    }

    public function destroy($projectId)
    {
        $project = Project::findOrFail($projectId);
        $project->delete();

        return redirect()->route('projects.index');
    }
}

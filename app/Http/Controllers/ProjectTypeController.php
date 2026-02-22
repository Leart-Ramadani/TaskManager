<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectTypeRequest;
use App\Models\ProjectType;
use App\Services\ProjectTypeService;
use Illuminate\Http\Request;

class ProjectTypeController extends Controller
{
    public function __construct(public ProjectTypeService $projectTypeService) {}

    public function index()
    {
        $types = ProjectType::all();

        return view('projectTypes.index', compact('types'));
    }

    public function create()
    {
        return view('projectTypes.create');
    }

    public function store(ProjectTypeRequest $request)
    {
        $this->projectTypeService->store($request->validated());

        return redirect()->route('project-types.index');
    }

    public function edit($typeId)
    {
        $type = ProjectType::findOrFail($typeId);

        return view('projectTypes.update', compact('type'));
    }

    public function update(ProjectTypeRequest $request, $typeId)
    {
        $this->projectTypeService->update($typeId, $request->validated());

        return redirect()->route('project-types.index');
    }

    public function destroy($typeId)
    {
        $type = ProjectType::findOrFail($typeId);
        $type->delete();

        return redirect()->route('project-types.index');
    }
}

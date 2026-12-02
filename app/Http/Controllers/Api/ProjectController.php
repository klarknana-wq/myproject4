<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():JsonResponse
    {
        $projects = Project::paginate(5);
        return response()->json([
            'data' => $projects->items(),
            'pagination' => [
                'total' => $projects->total(),
                'current' => $projects->currentPage(),
                'per_page' => $projects->perPage(),
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request):JsonResponse
    {
        $projects = Project::create($request->validate());
        return response()->json(['data' => $project], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project):JsonResponse
    {
        return response()->json([
            'data' => $project->load('task'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProjectRequest $request, Project $project):JsonResponse
    {
        return response()->json(['data' => $project]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): JsonResponse
    {
         $project->delete();

        return response()->json(['message' => 'Project deleted']);
    }
}

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Project::with('skills')->latest()->get(),
        ]);
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $project = DB::transaction(function () use ($validated): Project {
            $project = Project::create(Arr::except($validated, ['skill_ids']));

            if (array_key_exists('skill_ids', $validated)) {
                $project->skills()->sync($validated['skill_ids']);
            }

            return $project->load('skills');
        });

        return response()->json([
            'status' => 'success',
            'data' => $project,
        ], Response::HTTP_CREATED);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $project->load('skills'),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): JsonResponse
    {
        $validated = $request->validated();

        $project = DB::transaction(function () use ($project, $validated): Project {
            $project->update(Arr::except($validated, ['skill_ids']));

            if (array_key_exists('skill_ids', $validated)) {
                $project->skills()->sync($validated['skill_ids']);
            }

            return $project->load('skills');
        });

        return response()->json([
            'status' => 'success',
            'data' => $project,
        ]);
    }

    public function destroy(Project $project): Response
    {
        $project->delete();

        return response()->noContent();
    }
}

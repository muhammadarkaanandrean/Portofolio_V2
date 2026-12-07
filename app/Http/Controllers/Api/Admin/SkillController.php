<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SkillController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => Skill::query()->orderBy('category')->orderBy('name')->get(),
        ]);
    }

    public function store(SkillRequest $request): JsonResponse
    {
        $skill = Skill::create($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => $skill,
        ], Response::HTTP_CREATED);
    }

    public function show(Skill $skill): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $skill,
        ]);
    }

    public function update(SkillRequest $request, Skill $skill): JsonResponse
    {
        $skill->update($request->validated());

        return response()->json([
            'status' => 'success',
            'data' => $skill,
        ]);
    }

    public function destroy(Skill $skill): Response
    {
        $skill->delete();

        return response()->noContent();
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Software;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SoftwareController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Software::query()->orderBy('id')->get(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $software = Software::query()->find($id);

        if (!$software) {
            return response()->json([
                'success' => false,
                'message' => 'Software not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $software,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $name = $request->input('name');

        if (!$name) {
            return response()->json([
                'success' => false,
                'message' => 'Name is required',
            ], 400);
        }

        $software = Software::query()->create([
            'name' => $name,
            'description' => (string) $request->input('description', ''),
            'version' => (string) $request->input('version', ''),
            'category' => (string) $request->input('category', ''),
            'price' => (float) $request->input('price', 0),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Software created successfully',
            'id' => $software->id,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $software = Software::query()->find($id);

        if (!$software) {
            return response()->json([
                'success' => false,
                'message' => 'Software not found',
            ], 404);
        }

        $allowedFields = ['name', 'description', 'version', 'category', 'price'];
        $updates = [];

        foreach ($allowedFields as $field) {
            if ($request->has($field)) {
                $updates[$field] = $field === 'price'
                    ? (float) $request->input($field)
                    : (string) $request->input($field);
            }
        }

        if ($updates === []) {
            return response()->json([
                'success' => false,
                'message' => 'No fields to update',
            ], 400);
        }

        $software->update($updates);

        return response()->json([
            'success' => true,
            'message' => 'Software updated successfully',
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $software = Software::query()->find($id);

        if (!$software) {
            return response()->json([
                'success' => false,
                'message' => 'Software not found',
            ], 404);
        }

        $software->delete();

        return response()->json([
            'success' => true,
            'message' => 'Software deleted successfully',
        ]);
    }
}
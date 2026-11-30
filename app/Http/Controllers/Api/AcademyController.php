<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Academy;
use Illuminate\Http\Request;

class AcademyController extends Controller
{
    public function index()
    {
        return response()->json(Academy::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
        ]);

        $academy = $request->user()->academies()->create(
            $request->only(['name', 'description', 'address', 'phone', 'email'])
        );

        return response()->json($academy, 201);
    }

    public function show(Academy $academy)
    {
        return response()->json($academy, 200);
    }

    public function update(Request $request, Academy $academy)
    {
        if ($academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para modificar esta academia',
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'address' => 'sometimes|required|string',
            'phone' => 'sometimes|required|string',
            'email' => 'sometimes|required|email',
        ]);

        $academy->update($request->only([
            'name', 'description', 'address', 'phone', 'email'
        ]));

        return response()->json($academy, 200);
    }

    public function destroy(Request $request, Academy $academy)
    {
        if ($academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para eliminar esta academia',
            ], 403);
        }

        $academy->delete();

        return response()->json([
            'message' => 'Academia eliminada correctamente',
        ], 200);
    }

    public function courses(Academy $academy)
{
    return response()->json($academy->courses, 200);
}
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Academy;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return response()->json(Course::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'academy_id' => 'required|exists:academies,id',
            'name' => 'required|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'capacity' => 'required|integer|min:1',
        ]);

        $academy = Academy::findOrFail($request->academy_id);

        if ($academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para crear cursos en esta academia',
            ], 403);
        }

        $course = $academy->courses()->create(
            $request->only([
                'name',
                'description',
                'start_date',
                'end_date',
                'capacity',
            ])
        );

        return response()->json($course, 201);
    }

    public function show(Course $course)
    {
        return response()->json($course, 200);
    }

    public function update(Request $request, Course $course)
    {
        if ($course->academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para modificar este curso',
            ], 403);
        }

        $request->validate([
            'name' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'capacity' => 'sometimes|required|integer|min:1',
        ]);

        $course->update($request->only([
            'name',
            'description',
            'start_date',
            'end_date',
            'capacity',
        ]));

        return response()->json($course, 200);
    }

    public function destroy(Request $request, Course $course)
    {
        if ($course->academy->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permiso para eliminar este curso',
            ], 403);
        }

        $course->delete();

        return response()->json([
            'message' => 'Curso eliminado correctamente',
        ], 200);
    }
}

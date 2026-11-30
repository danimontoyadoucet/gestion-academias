<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Academy;
use Illuminate\Http\Request;
use App\Models\Student;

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
        'end_date' => 'sometimes|required|date',
        'capacity' => 'sometimes|required|integer|min:1',
    ]);

    $startDate = $request->input('start_date', $course->start_date);
    $endDate = $request->input('end_date', $course->end_date);

    if (strtotime($endDate) < strtotime($startDate)) {
        return response()->json([
            'message' => 'La fecha de fin debe ser posterior o igual a la fecha de inicio',
        ], 422);
    }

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

    public function students(Course $course)
{
    return response()->json($course->students, 200);
}

    public function enroll(Request $request, Course $course, Student $student)
{
    if ($course->academy->user_id !== $request->user()->id) {
        return response()->json([
            'message' => 'No tienes permiso para matricular estudiantes en este curso',
        ], 403);
    }

    if ($course->students()->where('student_id', $student->id)->exists()) {
        return response()->json([
            'message' => 'El estudiante ya está matriculado en este curso',
        ], 409);
    }

    $course->students()->attach($student->id, [
        'enrolled_at' => now(),
    ]);

    return response()->json([
        'message' => 'Estudiante matriculado correctamente',
    ], 201);
}

    public function unenroll(Request $request, Course $course, Student $student)
{
    if ($course->academy->user_id !== $request->user()->id) {
        return response()->json([
            'message' => 'No tienes permiso para desmatricular estudiantes de este curso',
        ], 403);
    }

    if (!$course->students()->where('student_id', $student->id)->exists()) {
        return response()->json([
            'message' => 'El estudiante no está matriculado en este curso',
        ], 404);
    }

    $course->students()->detach($student->id);

    return response()->json([
        'message' => 'Estudiante desmatriculado correctamente',
    ], 200);
}
}

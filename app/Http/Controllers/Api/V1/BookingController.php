<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'teacher_profile_id' => ['required', 'integer', 'exists:teacher_profiles,id'],
            'student_id' => ['nullable', 'integer', 'exists:students,id'],
            'subject_id' => ['nullable', 'integer', 'exists:subjects,id'],
            'subject' => ['nullable', 'string', 'max:150'],
            'frequence' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $tutor = TeacherProfile::with('subjects:id,nom')->where('validation', true)->findOrFail($validated['teacher_profile_id']);

        $studentId = $validated['student_id'] ?? $user->students()->value('id');
        if (! $studentId) {
            $student = Student::create([
                'user_id' => $user->id,
                'first_name' => 'Élève',
                'last_name' => $user->name,
                'grade_level' => 'À préciser',
            ]);
            $studentId = $student->id;
        }

        $subjectName = $validated['subject']
            ?? (! empty($validated['subject_id']) ? Subject::where('id', $validated['subject_id'])->value('nom') : null)
            ?? $tutor->subjects->first()?->nom
            ?? 'Accompagnement général';

        $booking = Booking::create([
            'user_id' => $user->id,
            'parent_id' => $user->id,
            'teacher_profile_id' => $tutor->id,
            'student_id' => $studentId,
            'subject' => $subjectName,
            'monthly_rate' => $tutor->tarif ?? 0,
            'status' => 'pending',
            'schedule_preferences' => $validated['frequence'] ?? '3 séances / semaine',
            'message' => $validated['message'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Demande de réservation enregistrée avec succès.',
            'data' => $booking,
        ], 201);
    }
}

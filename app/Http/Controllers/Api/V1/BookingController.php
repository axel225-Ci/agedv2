<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Student;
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
            'frequence' => ['nullable', 'string', 'max:100'],
            'date_debut' => ['nullable', 'date'],
        ]);

        $user = $request->user();
        $tutor = TeacherProfile::where('validation', true)->findOrFail($validated['teacher_profile_id']);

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

        $booking = Booking::create([
            'user_id' => $user->id,
            'parent_id' => $user->id,
            'teacher_profile_id' => $tutor->id,
            'student_id' => $studentId,
            'subject_id' => $validated['subject_id'] ?? null,
            'status' => 'pending',
            'montant_total' => $tutor->tarif ?? 0,
            'frequence' => $validated['frequence'] ?? '3 séances / semaine',
            'date_debut' => $validated['date_debut'] ?? now()->addDays(2)->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Demande de réservation enregistrée avec succès.',
            'data' => $booking->load('subject:id,nom'),
        ], 201);
    }
}

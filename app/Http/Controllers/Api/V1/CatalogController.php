<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\TeacherProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function subjects(): JsonResponse
    {
        $subjects = Subject::orderBy('nom')->get(['id', 'nom', 'description']);

        return response()->json([
            'success' => true,
            'data' => $subjects,
        ]);
    }

    public function tutors(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:100'],
            'commune' => ['nullable', 'string', 'max:100'],
            'niveau' => ['nullable', 'string', 'max:100'],
            'max_tarif' => ['nullable', 'numeric', 'min:0'],
            'lat' => ['nullable', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $query = TeacherProfile::with(['user:id,name,email,avatar_path', 'subjects:id,nom,description'])
            ->where('validation', true);

        if (isset($validated['lat'], $validated['lng'])) {
            $query->nearby((float) $validated['lat'], (float) $validated['lng'], 15);
        }

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhere('commune', 'like', "%{$search}%")
                    ->orWhereHas('subjects', fn ($sq) => $sq->where('nom', 'like', "%{$search}%"));
            });
        }

        if (! empty($validated['subject'])) {
            $subject = $validated['subject'];
            $query->whereHas('subjects', fn ($sq) => $sq->where('nom', $subject));
        }

        if (! empty($validated['commune'])) {
            $query->where('commune', $validated['commune']);
        }

        if (! empty($validated['niveau'])) {
            $query->whereJsonContains('niveaux', $validated['niveau']);
        }

        if (isset($validated['max_tarif'])) {
            $query->where('tarif', '<=', (float) $validated['max_tarif']);
        }

        $tutors = $query->paginate(12);

        return response()->json([
            'success' => true,
            'data' => $tutors->items(),
            'meta' => [
                'current_page' => $tutors->currentPage(),
                'last_page' => $tutors->lastPage(),
                'per_page' => $tutors->perPage(),
                'total' => $tutors->total(),
            ],
        ]);
    }

    public function showTutor(int $id): JsonResponse
    {
        $tutor = TeacherProfile::with(['user:id,name,email,avatar_path', 'subjects:id,nom,description'])
            ->where('validation', true)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $tutor,
        ]);
    }
}

<?php

use App\Models\TeacherProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes API & Benchmarking
|--------------------------------------------------------------------------
|
| Route de test de charge (k6) répliquant fidèlement la requête Eloquent & Haversine
| de la recherche de tuteurs géolocalisés (/parent/directory) sans middleware auth.
|
*/

Route::get('/benchmark/haversine', function (Request $request) {
    // Validation stricte des coordonnées et filtres
    $validated = $request->validate([
        'lat'     => ['nullable', 'numeric', 'between:-90,90'],
        'lng'     => ['nullable', 'numeric', 'between:-180,180'],
        'search'  => ['nullable', 'string', 'max:255'],
        'subject' => ['nullable', 'string', 'max:100'],
        'commune' => ['nullable', 'string', 'max:100'],
    ]);

    $search   = $validated['search'] ?? null;
    $subject  = $validated['subject'] ?? null;
    $commune  = $validated['commune'] ?? null;
    $userLat  = isset($validated['lat']) ? (float) $validated['lat'] : null;
    $userLng  = isset($validated['lng']) ? (float) $validated['lng'] : null;
    $nearbyMode = !is_null($userLat) && !is_null($userLng);

    $query = TeacherProfile::with(['user', 'subjects'])
        ->where('validation', true);

    // Recherche géolocalisée (formule Haversine, rayon 10 km)
    if ($nearbyMode) {
        $query->nearby($userLat, $userLng, 10);
    }

    // Recherche textuelle multi-critères
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
              ->orWhere('commune', 'like', "%{$search}%")
              ->orWhereHas('subjects', fn ($sq) => $sq->where('nom', 'like', "%{$search}%"));
        });
    }

    if ($subject) {
        $query->whereHas('subjects', fn ($sq) => $sq->where('nom', $subject));
    }

    if ($commune) {
        $query->where('commune', $commune);
    }

    $tutors = $query->paginate(12);

    return response()->json([
        'success' => true,
        'count'   => $tutors->count(),
        'total'   => $tutors->total(),
        'nearby'  => $nearbyMode,
        'data'    => $tutors->items(),
    ]);
});

/*
|--------------------------------------------------------------------------
| Webhook Genius Pay (Exempté CSRF, 100% Stateless)
|--------------------------------------------------------------------------
*/
Route::post('/webhooks/genius-pay', [\App\Http\Controllers\WebhookController::class, 'handle'])->name('api.webhooks.genius-pay');


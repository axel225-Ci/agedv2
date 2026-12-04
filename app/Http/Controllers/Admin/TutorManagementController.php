<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeacherProfile;
use App\Notifications\TutorApprovedNotification;
use App\Notifications\TutorRejectedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TutorManagementController extends Controller
{
    /**
     * Afficher la liste et la gestion des tuteurs avec recherche et filtres.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:active,pending,draft'],
        ]);

        $search = isset($validated['search']) ? trim($validated['search']) : null;
        $status = $validated['status'] ?? null;

        $query = TeacherProfile::with(['user', 'subjects']);

        // Recherche textuelle sur le nom, l'email, la commune ou les matières
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('commune', 'like', "%{$search}%")
                ->orWhereHas('subjects', function ($sq) use ($search) {
                    $sq->where('nom', 'like', "%{$search}%");
                });
            });
        }

        // Filtre par statut métier
        if ($status === 'pending') {
            $query->where('validation', false)->whereNotNull('submitted_at');
        } elseif ($status === 'active') {
            $query->where('validation', true);
        } elseif ($status === 'draft') {
            $query->where('validation', false)->whereNull('submitted_at');
        }

        $tutors = $query->latest()->get();

        // Statistiques réelles calculées directement depuis la base de données
        $stats = [
            'total' => TeacherProfile::count(),
            'active' => TeacherProfile::where('validation', true)->count(),
            'pending' => TeacherProfile::where('validation', false)->whereNotNull('submitted_at')->count(),
            'draft' => TeacherProfile::where('validation', false)->whereNull('submitted_at')->count(),
        ];

        return view('dashboards.admin.tutors', compact('tutors', 'stats'));
    }

    /**
     * Afficher le détail d'un dossier tuteur pour examen par l'administrateur.
     */
    public function show(string $id): View
    {
        $profile = TeacherProfile::with(['user', 'subjects'])->findOrFail($id);

        return view('dashboards.admin.tutors.show', compact('profile'));
    }

    /**
     * Retourner de manière sécurisée un document KYC (CNI, diplôme, CV) pour l'administrateur.
     */
    public function document(string $id, string $type)
    {
        $allowedTypes = ['id_card', 'diploma', 'cv'];
        if (!in_array($type, $allowedTypes, true)) {
            abort(404, 'Type de document invalide.');
        }

        $profile = TeacherProfile::findOrFail($id);

        $path = match ($type) {
            'id_card' => $profile->id_card_path,
            'diploma' => $profile->diploma_path,
            'cv' => $profile->cv_path,
        };

        if (!$path) {
            abort(404, 'Aucun document associé à ce profil.');
        }

        // Vérifier d'abord sur le disque local privé, puis fallback sur public (rétrocompatibilité)
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->response($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response($path);
        }

        abort(404, 'Fichier introuvable sur le serveur.');
    }

    /**
     * Retourner un document KYC sécurisé par son nom de fichier (assaini).
     */
    public function documentByFilename(string $type, string $filename)
    {
        $safeFilename = basename($filename);
        $path = "tutors/documents/{$safeFilename}";

        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->response($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response($path);
        }

        abort(404, 'Fichier introuvable sur le serveur.');
    }

    /**
     * Approuver le profil d'un tuteur (passer validation à true).
     */
    public function approve(Request $request, string $id): RedirectResponse
    {
        $profile = TeacherProfile::with('user')->findOrFail($id);
        $profile->update(['validation' => true]);

        // Envoi de la notification au tuteur (Email + Database)
        if ($profile->user) {
            $profile->user->notify(new TutorApprovedNotification($profile));
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Le profil de ' . ($profile->user->name ?? 'ce tuteur') . ' a été approuvé avec succès.');
    }

    /**
     * Rejeter le dossier d'un tuteur (remet submitted_at à null et validation à false).
     */
    public function reject(Request $request, string $id): RedirectResponse
    {
        $profile = TeacherProfile::with('user')->findOrFail($id);
        $profile->update([
            'validation' => false,
            'submitted_at' => null,
        ]);

        // Envoi de la notification au tuteur (Email + Database)
        if ($profile->user) {
            $profile->user->notify(new TutorRejectedNotification($profile));
        }

        return redirect()
            ->route('admin.tutors')
            ->with('warning', 'Le dossier de ' . ($profile->user->name ?? 'ce tuteur') . ' a été rejeté et renvoyé en statut brouillon pour correction.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * Afficher le journal d'audit des activités de la plateforme.
     */
    public function index(Request $request): View
    {
        // Validation explicite et stricte des paramètres d'entrée (Audit de sécurité Herozion)
        $validated = $request->validate([
            'log_name' => 'nullable|string|max:50',
            'event' => 'nullable|string|in:created,updated,deleted',
            'search' => 'nullable|string|max:255',
        ]);

        $query = Activity::with(['causer', 'subject'])->latest();

        // Filtre par catégorie / log_name
        if (!empty($validated['log_name'])) {
            $query->where('log_name', $validated['log_name']);
        }

        // Filtre par type d'événement (created, updated, deleted)
        if (!empty($validated['event'])) {
            $query->where('event', $validated['event']);
        }

        // Recherche par mot-clé dans la description
        if (!empty($validated['search'])) {
            $search = $validated['search'];
            $query->where('description', 'like', "%{$search}%");
        }

        $logs = $query->paginate(15)->withQueryString();

        // Statistiques globales du journal
        $stats = [
            'total_logs' => Activity::count(),
            'today_logs' => Activity::whereDate('created_at', today())->count(),
            'settings_logs' => Activity::where('log_name', 'settings')->count(),
            'tutors_logs' => Activity::where('log_name', 'tutor')->count(),
        ];

        return view('dashboards.admin.logs', compact('logs', 'stats'));
    }
}

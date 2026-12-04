<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FamilyManagementController extends Controller
{
    /**
     * Afficher la liste et la gestion des familles & élèves.
     */
    public function index(Request $request): View
    {
        // Récupération paginée et optimisée des comptes parents avec profils et enfants
        $families = User::where('role', 'parent')
            ->with(['parentProfile', 'students'])
            ->withCount('students')
            ->latest()
            ->paginate(10);

        // Métriques réelles de la plateforme
        $totalFamilies = User::where('role', 'parent')->count();
        $totalChildren = Student::count();
        $activeBookings = Booking::whereIn('status', ['pending', 'accepted', 'paid', 'active'])->count();
        $activePackages = Booking::whereIn('status', ['paid', 'active'])->count();

        $stats = [
            'total_families' => $totalFamilies,
            'total_children' => $totalChildren,
            'active_bookings' => $activeBookings,
            'active_packages' => $activePackages,
        ];

        return view('dashboards.admin.families', compact(
            'families',
            'stats',
            'totalFamilies',
            'totalChildren',
            'activeBookings',
            'activePackages'
        ));
    }
}

<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Afficher la liste des enfants du parent et le formulaire d'ajout.
     */
    public function index(Request $request): View
    {
        $students = $request->user()->students()->latest()->get();

        return view('dashboards.parent.students', compact('students'));
    }

    /**
     * Enregistrer un nouvel élève pour le parent connecté.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'grade_level' => ['required', 'string', 'max:100'],
            'academic_difficulties' => ['nullable', 'string', 'max:1000'],
        ], [
            'first_name.required' => 'Le prénom de l\'élève est obligatoire.',
            'last_name.required' => 'Le nom de famille de l\'élève est obligatoire.',
            'grade_level.required' => 'Veuillez sélectionner la classe ou le niveau scolaire.',
            'academic_difficulties.max' => 'La description des besoins ne doit pas dépasser 1000 caractères.',
        ]);

        $student = $request->user()->students()->create($validated);

        return redirect()
            ->route('parent.students.index')
            ->with('success', 'L\'élève ' . $student->first_name . ' ' . $student->last_name . ' a été enregistré(e) avec succès.');
    }

    /**
     * Supprimer un profil élève.
     */
    public function destroy(Request $request, string $id): RedirectResponse
    {
        $student = $request->user()->students()->findOrFail($id);
        $name = $student->full_name;
        $student->delete();

        return redirect()
            ->route('parent.students.index')
            ->with('success', 'Le profil de l\'élève ' . $name . ' a été supprimé.');
    }
}

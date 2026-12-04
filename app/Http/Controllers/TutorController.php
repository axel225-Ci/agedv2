<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\TeacherProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TutorController extends Controller
{
    /**
     * Liste des communes d'Abidjan prises en charge.
     */
    public const COMMUNES = [
        'Cocody',
        'Yopougon',
        'Marcory',
        'Plateau',
        'Treichville',
        'Abobo',
        'Koumassi',
        'Port-Bouët',
        'Adjamé',
        'Attécoubé',
        'Bingerville',
        'Songon',
    ];

    /**
     * Niveaux scolaires disponibles.
     */
    public const NIVEAUX = [
        'Primaire',
        'Collège',
        'Lycée',
    ];

    /**
     * Matières par défaut au cas où la table est vide.
     */
    public const DEFAULT_SUBJECTS = [
        ['nom' => 'Mathématiques', 'description' => 'Algèbre, géométrie, analyse et résolution de problèmes'],
        ['nom' => 'Physique-Chimie', 'description' => 'Mécanique, électricité, optique et réactions chimiques'],
        ['nom' => 'Français', 'description' => 'Grammaire, conjugaison, orthographe et dissertation'],
        ['nom' => 'Anglais', 'description' => 'Expression orale, compréhension écrite et grammaire'],
        ['nom' => 'Philosophie', 'description' => 'Méthodologie philosophique, réflexion critique et textes'],
        ['nom' => 'SVT', 'description' => 'Sciences de la Vie et de la Terre, génétique et géologie'],
    ];

    /**
     * Tableau de bord de l'Espace Tuteur (Étape 6.2 & 6.2.C).
     * Récupère le profil du tuteur connecté pour pré-remplir le formulaire ou afficher la salle d'attente.
     */
    public function index(): View
    {
        $user = Auth::user();

        // Récupération ou initialisation du profil tuteur associé
        $teacherProfile = $user->teacherProfile;
        if (! $teacherProfile) {
            $teacherProfile = TeacherProfile::create([
                'user_id' => $user->id,
                'validation' => false,
                'experience' => 0,
                'tarif' => 50000,
                'commune' => 'Cocody',
                'niveaux' => ['Collège', 'Lycée'],
            ]);
        }

        $teacherProfile->load('subjects');

        // S'assurer que les matières de base existent en BDD
        if (Subject::count() === 0) {
            foreach (self::DEFAULT_SUBJECTS as $sub) {
                Subject::firstOrCreate(['nom' => $sub['nom']], $sub);
            }
        }

        $allSubjects = Subject::all();
        $communes = self::COMMUNES;
        $niveauxOptions = self::NIVEAUX;
        $selectedSubjectIds = $teacherProfile->subjects->pluck('id')->toArray();
        $selectedNiveaux = is_array($teacherProfile->niveaux) ? $teacherProfile->niveaux : [];

        // KPIs du dashboard tuteur (Étape 8.1)
        $pendingBookingsCount = $teacherProfile->bookings()->where('status', 'pending')->count();
        $activeStudentsCount = $teacherProfile->bookings()->whereIn('status', ['paid', 'active'])->count();
        $estimatedMonthlyRevenue = $teacherProfile->bookings()->whereIn('status', ['paid', 'active'])->sum('monthly_rate');

        // Demandes de cours récentes avec relations pour l'affichage
        $pendingBookings = $teacherProfile->bookings()
            ->where('status', 'pending')
            ->with(['student', 'parent'])
            ->latest()
            ->get();

        return view('dashboards.tutor', compact(
            'teacherProfile',
            'allSubjects',
            'communes',
            'niveauxOptions',
            'selectedSubjectIds',
            'selectedNiveaux',
            'pendingBookingsCount',
            'activeStudentsCount',
            'estimatedMonthlyRevenue',
            'pendingBookings'
        ));
    }

    /**
     * Mettre à jour le profil tuteur et soumettre le dossier avec les pièces justificatives (Étape 6.2.C).
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $teacherProfile = $user->teacherProfile;

        if (! $teacherProfile) {
            $teacherProfile = new TeacherProfile();
            $teacherProfile->user_id = $user->id;
            $teacherProfile->validation = false;
        }

        // Si le profil est déjà soumis et non encore validé par l'admin, empêcher toute altération
        if ($teacherProfile->isSubmitted() && ! $teacherProfile->isValidated()) {
            return redirect()->route('tutor.dashboard')->with('status', 'Votre dossier est actuellement en cours d\'examen par l\'équipe AGED.');
        }

        $validated = $request->validate([
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*' => ['integer', 'exists:subjects,id'],
            'niveaux' => ['required', 'array', 'min:1'],
            'niveaux.*' => ['string', 'in:Primaire,Collège,Lycée'],
            'commune' => ['required', 'string', 'max:100'],
            'quartier' => ['nullable', 'string', 'max:100'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'tarif' => ['required', 'numeric', 'min:10000', 'max:1000000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'experience' => ['nullable', 'integer', 'min:0', 'max:50'],
            // Documents obligatoires pour la validation de la candidature
            'avatar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'id_card' => [
                $teacherProfile->id_card_path ? 'nullable' : 'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
            'diploma' => [
                $teacherProfile->diploma_path ? 'nullable' : 'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048'
            ],
            'cv' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:2048'],
        ], [
            'subjects.required' => 'Veuillez cocher au moins une matière enseignée.',
            'subjects.min' => 'Veuillez cocher au moins une matière enseignée.',
            'subjects.*.exists' => 'Matière sélectionnée invalide.',
            'niveaux.required' => 'Veuillez sélectionner au moins un niveau scolaire.',
            'niveaux.min' => 'Veuillez sélectionner au moins un niveau scolaire.',
            'commune.required' => 'Veuillez sélectionner votre commune d\'intervention à Abidjan.',
            'tarif.required' => 'Veuillez renseigner votre tarif mensuel de base.',
            'tarif.numeric' => 'Le tarif mensuel doit être une valeur numérique.',
            'tarif.min' => 'Le tarif mensuel minimum est de 10 000 FCFA.',
            'id_card.required' => 'La pièce d\'identité (CNI / Passeport) est obligatoire pour valider votre dossier.',
            'id_card.mimes' => 'La pièce d\'identité doit être au format PDF, JPG ou PNG.',
            'id_card.max' => 'La pièce d\'identité ne doit pas dépasser 2 Mo.',
            'diploma.required' => 'Le diplôme principal (ou attestation) est obligatoire pour valider votre dossier.',
            'diploma.mimes' => 'Le diplôme doit être au format PDF, JPG ou PNG.',
            'diploma.max' => 'Le diplôme ne doit pas dépasser 2 Mo.',
            'avatar.mimes' => 'La photo de profil doit être au format JPG ou PNG.',
            'avatar.max' => 'La photo de profil ne doit pas dépasser 2 Mo.',
            'cv.mimes' => 'Le CV doit être au format PDF, JPG, PNG ou DOC/DOCX.',
            'cv.max' => 'Le CV ne doit pas dépasser 2 Mo.',
        ]);

        $teacherProfile->tarif = $validated['tarif'];
        $teacherProfile->commune = $validated['commune'];
        $teacherProfile->quartier = $validated['quartier'] ?? null;
        $teacherProfile->latitude = $validated['latitude'] ?? $teacherProfile->latitude;
        $teacherProfile->longitude = $validated['longitude'] ?? $teacherProfile->longitude;
        $teacherProfile->bio = $validated['bio'] ?? $teacherProfile->bio;
        $teacherProfile->experience = $validated['experience'] ?? ($teacherProfile->experience ?? 0);
        $teacherProfile->niveaux = $validated['niveaux'];

        // Traitement sécurisé des fichiers téléversés
        if ($request->hasFile('avatar')) {
            if ($teacherProfile->avatar_path && Storage::disk('public')->exists($teacherProfile->avatar_path)) {
                Storage::disk('public')->delete($teacherProfile->avatar_path);
            }
            $avatarPath = $request->file('avatar')->store('tutors/avatars', 'public');
            $teacherProfile->avatar_path = $avatarPath;
        }

        if ($request->hasFile('id_card')) {
            if ($teacherProfile->id_card_path && Storage::disk('local')->exists($teacherProfile->id_card_path)) {
                Storage::disk('local')->delete($teacherProfile->id_card_path);
            } elseif ($teacherProfile->id_card_path && Storage::disk('public')->exists($teacherProfile->id_card_path)) {
                Storage::disk('public')->delete($teacherProfile->id_card_path);
            }
            $idCardPath = $request->file('id_card')->store('tutors/documents', 'local');
            $teacherProfile->id_card_path = $idCardPath;
        }

        if ($request->hasFile('diploma')) {
            if ($teacherProfile->diploma_path && Storage::disk('local')->exists($teacherProfile->diploma_path)) {
                Storage::disk('local')->delete($teacherProfile->diploma_path);
            } elseif ($teacherProfile->diploma_path && Storage::disk('public')->exists($teacherProfile->diploma_path)) {
                Storage::disk('public')->delete($teacherProfile->diploma_path);
            }
            $diplomaPath = $request->file('diploma')->store('tutors/documents', 'local');
            $teacherProfile->diploma_path = $diplomaPath;
        }

        if ($request->hasFile('cv')) {
            if ($teacherProfile->cv_path && Storage::disk('local')->exists($teacherProfile->cv_path)) {
                Storage::disk('local')->delete($teacherProfile->cv_path);
            } elseif ($teacherProfile->cv_path && Storage::disk('public')->exists($teacherProfile->cv_path)) {
                Storage::disk('public')->delete($teacherProfile->cv_path);
            }
            $cvPath = $request->file('cv')->store('tutors/documents', 'local');
            $teacherProfile->cv_path = $cvPath;
        }

        // Marquer le dossier comme formellement soumis pour examen
        $teacherProfile->submitted_at = now();
        $teacherProfile->save();

        // Synchroniser les matières dans la table pivot
        $teacherProfile->subjects()->sync($validated['subjects']);

        return redirect()->route('tutor.dashboard')->with('status', 'Votre dossier de candidature a été soumis avec succès ! Notre équipe pédagogique va procéder à sa vérification.');
    }

    /**
     * Display a listing of tutors for public catalog.
     */
    public function publicIndex(): View
    {
        $tutors = TeacherProfile::with(['user', 'subjects'])->where('validation', true)->get();

        return view('tutors.index', compact('tutors'));
    }

    /**
     * Display the specified tutor profile for public view.
     */
    public function show($id)
    {
        // Try finding real database record first
        $teacher = TeacherProfile::with(['user', 'subjects', 'availabilities'])->find($id);

        if ($teacher) {
            return view('tutors.show', [
                'tutor' => [
                    'id' => $teacher->id,
                    'name' => $teacher->user?->name ?? 'Tuteur Certifié',
                    'title' => 'Enseignant Certifié — AGED',
                    'bio' => $teacher->bio ?? "Enseignant passionné avec plusieurs années d'expérience dans l'accompagnement personnalisé des élèves en Côte d'Ivoire.",
                    'location' => ($teacher->commune ? 'Abidjan, ' . $teacher->commune : 'Abidjan'),
                    'rate' => number_format($teacher->tarif ?? 50000, 0, ',', ' ') . ' FCFA/mois',
                    'rating' => number_format($teacher->note ?? 4.9, 1),
                    'reviews_count' => 24,
                    'experience' => $teacher->experience ?? 5,
                    'subjects' => $teacher->subjects->pluck('nom')->toArray(),
                    'degrees' => ['Diplôme universitaire certifié', 'Habilitation enseignant AGED'],
                    'commune' => $teacher->commune ?? 'Cocody',
                ]
            ]);
        }

        // Demo sample profiles fallback for static cards (IDs 1 to 6)
        $sampleTutors = [
            1 => [
                'id' => 1,
                'name' => 'Kouassi Jean',
                'title' => 'Expert Mathématiques & Physique-Chimie',
                'bio' => "Bonjour ! Je suis Kouassi Jean, professeur passionné avec plus de 6 ans d'expérience dans l'enseignement des sciences au collège et lycée. Ma méthode est axée sur la compréhension conceptuelle, la résolution méthodique d'exercices et le renforcement de la confiance en soi.",
                'location' => 'Abidjan, Cocody',
                'rate' => '60 000 FCFA/mois',
                'rating' => '4.9',
                'reviews_count' => 32,
                'experience' => 6,
                'subjects' => ['Mathématiques', 'Physique-Chimie', 'Algèbre', 'Géométrie'],
                'degrees' => ['Master en Sciences Physiques (Université Félix Houphouët-Boigny)', 'Certification Enseignant Certifié AGED'],
                'commune' => 'Cocody',
            ],
            2 => [
                'id' => 2,
                'name' => 'Konan Marie',
                'title' => 'Spécialiste Français & Philosophie',
                'bio' => "Enseignante diplômée en Lettres Modernes, j'accompagne les élèves du secondaire dans la maîtrise de la langue française, la méthodologie de la dissertation et la préparation intensive au BAC et BEPC.",
                'location' => 'Abidjan, Marcory',
                'rate' => '50 000 FCFA/mois',
                'rating' => '5.0',
                'reviews_count' => 18,
                'experience' => 5,
                'subjects' => ['Français', 'Philosophie', 'Littérature', 'Rédaction & Synthèse'],
                'degrees' => ['Licence en Lettres Modernes', 'Attestation de Formation Pédagogique'],
                'commune' => 'Marcory',
            ],
            3 => [
                'id' => 3,
                'name' => 'Yao Hermann',
                'title' => 'Tuteur Bilingue Anglais & SVT',
                'bio' => "Spécialiste de l'accompagnement scolaire pour le niveau primaire et collège. J'aide vos enfants à développer un réel intérêt pour les sciences de la vie et à parler anglais avec aisance.",
                'location' => 'Abidjan, Yopougon',
                'rate' => '45 000 FCFA/mois',
                'rating' => '4.8',
                'reviews_count' => 27,
                'experience' => 4,
                'subjects' => ['Anglais', 'SVT', 'Soutien Scolaire Primaire'],
                'degrees' => ['Licence en Langues Vivantes (Anglais)', 'Diplôme d’Éducation et Pédagogie'],
                'commune' => 'Yopougon',
            ],
            4 => [
                'id' => 4,
                'name' => 'Bamba Salif',
                'title' => 'Enseignant Histoire-Géographie',
                'bio' => "Professeur d'Histoire-Géographie passionné par la transmission des savoirs et la préparation méthodologique aux épreuves du BEPC et du Baccalauréat.",
                'location' => 'Abidjan, Riviera 3',
                'rate' => '55 000 FCFA/mois',
                'rating' => '4.9',
                'reviews_count' => 41,
                'experience' => 7,
                'subjects' => ['Histoire-Géographie', 'Culture Générale'],
                'degrees' => ['Master en Histoire Contemporaine', 'Certificat d’Aptitude Pédagogique'],
                'commune' => 'Riviera 3',
            ],
            5 => [
                'id' => 5,
                'name' => 'Diallo Fatou',
                'title' => 'Tutrice SVT & Chimie',
                'bio' => "Spécialisée en Biologie et Chimie pour les séries C et D. J'aide les lycéens à assimiler les cours de chimie et de SVT avec rigueur et enthousiasme.",
                'location' => 'Abidjan, Angré',
                'rate' => '50 000 FCFA/mois',
                'rating' => '4.9',
                'reviews_count' => 19,
                'experience' => 5,
                'subjects' => ['SVT', 'Chimie', 'Biologie'],
                'degrees' => ['Master en Biochimie', 'Formatrice Certifiée AGED'],
                'commune' => 'Angré',
            ],
            6 => [
                'id' => 6,
                'name' => 'Koffi Paul',
                'title' => 'Professeur de Mathématiques',
                'bio' => "Spécialiste de la préparation aux concours et aux épreuves terminales C/D. Pédagogie rigoureuse axée sur la résolution de problèmes.",
                'location' => 'Abidjan, Plateau',
                'rate' => '70 000 FCFA/mois',
                'rating' => '5.0',
                'reviews_count' => 54,
                'experience' => 10,
                'subjects' => ['Mathématiques', 'Analyse', 'Algèbre Linéaire'],
                'degrees' => ['Master en Mathématiques Appliquées', 'Enseignant Certifié de l\'Éducation Nationale'],
                'commune' => 'Plateau',
            ],
        ];

        if (isset($sampleTutors[$id])) {
            return view('tutors.show', ['tutor' => $sampleTutors[$id]]);
        }

        abort(404, 'Répétiteur non trouvé.');
    }
}

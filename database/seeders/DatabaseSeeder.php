<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@aged.ci'],
            [
                'name' => 'Admin AGED',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'parent@aged.ci'],
            [
                'name' => 'Parent AGED',
                'password' => Hash::make('password'),
                'role' => 'parent',
                'email_verified_at' => now(),
            ]
        );

        $tutor = User::updateOrCreate(
            ['email' => 'tutor@aged.ci'],
            [
                'name' => 'Répétiteur Démo',
                'password' => Hash::make('password'),
                'role' => 'repetiteur',
                'email_verified_at' => now(),
            ]
        );

        // Matières académiques de référence AGED
        $subjects = [
            ['nom' => 'Mathématiques', 'description' => 'Algèbre, géométrie, analyse et résolution de problèmes'],
            ['nom' => 'Physique-Chimie', 'description' => 'Mécanique, électricité, optique et réactions chimiques'],
            ['nom' => 'Français', 'description' => 'Grammaire, conjugaison, orthographe et dissertation'],
            ['nom' => 'Anglais', 'description' => 'Expression orale, compréhension écrite et grammaire'],
            ['nom' => 'Philosophie', 'description' => 'Méthodologie philosophique, réflexion critique et textes'],
            ['nom' => 'SVT', 'description' => 'Sciences de la Vie et de la Terre, génétique et géologie'],
        ];

        $createdSubjects = [];
        foreach ($subjects as $subject) {
            $createdSubjects[] = \App\Models\Subject::firstOrCreate(
                ['nom' => $subject['nom']],
                $subject
            );
        }

        // Assigner le profil au Répétiteur Démo pour qu'il apparaisse dans la liste
        $tutorProfile = \App\Models\TeacherProfile::updateOrCreate(
            ['user_id' => $tutor->id],
            [
                'validation' => true, // Validé par défaut pour la démo
                'experience' => 5,
                'tarif' => 60000,
                'commune' => 'Cocody',
                'niveaux' => ['Primaire', 'Collège', 'Lycée'],
                'bio' => 'Bonjour ! Je suis le répétiteur de démonstration de la plateforme AGED.',
                'latitude' => 5.359951,
                'longitude' => -4.008256,
            ]
        );

        // Attacher quelques matières (ex: Mathématiques et Physique)
        $tutorProfile->subjects()->sync([$createdSubjects[0]->id, $createdSubjects[1]->id]);

        $this->call(SystemSettingSeeder::class);
    }
}

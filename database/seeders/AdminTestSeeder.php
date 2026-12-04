<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * AdminTestSeeder — COMPTE DE TEST DEV UNIQUEMENT.
 *
 * ⚠️  NE PAS UTILISER EN PRODUCTION.
 *
 * Ce seeder crée un compte administrateur de test pour valider
 * visuellement le dashboard admin en environnement local.
 * Il est conçu pour être exécuté uniquement dans APP_ENV=local.
 *
 * Utilisation :
 *   php artisan db:seed --class=AdminTestSeeder
 *
 * Suppression :
 *   User::where('email', 'admin.test@aged.local')->delete();
 */
class AdminTestSeeder extends Seeder
{
    public function run(): void
    {
        // Sécurité : refus d'exécution hors environnement local.
        if (app()->environment('production')) {
            $this->command->error('AdminTestSeeder refusé : environnement production détecté.');
            return;
        }

        $email = 'admin.test@aged.local';

        // Idempotent : ne recrée pas si le compte existe déjà.
        if (User::where('email', $email)->exists()) {
            $this->command->info("Compte admin de test déjà existant ({$email}), aucune action.");
            return;
        }

        User::create([
            'name'              => 'Admin Test',
            'email'             => $email,
            'password'          => Hash::make('AdminTest1234!'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->command->info("✅ Compte admin de test créé : {$email} / AdminTest1234!");
        $this->command->warn('⚠️  Compte DEV uniquement — ne pas utiliser en production.');
    }
}

<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    /**
     * Nom et signature de la commande Artisan.
     *
     * @var string
     */
    protected $signature = 'aged:create-admin
                            {--name= : Nom de l\'administrateur}
                            {--email= : Adresse email de l\'administrateur}
                            {--password= : Mot de passe de l\'administrateur}';

    /**
     * Description de la commande.
     *
     * @var string
     */
    protected $description = 'Créer un compte administrateur AGED (usage local uniquement)';

    /**
     * Exécuter la commande.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?? $this->ask('Nom de l\'administrateur');
        $email = $this->option('email') ?? $this->ask('Adresse email');
        $password = $this->option('password') ?? $this->secret('Mot de passe');

        // Vérifier que l'email n'existe pas déjà
        if (User::where('email', $email)->exists()) {
            $this->error("Un utilisateur avec l'email [{$email}] existe déjà.");
            return self::FAILURE;
        }

        // Création de l'admin directement en base (sans passer par l'inscription publique)
        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ]);

        $this->info("✅ Compte administrateur [{$email}] créé avec succès.");
        $this->warn('⚠️  Cette commande est réservée à un usage local/staging.');

        return self::SUCCESS;
    }
}

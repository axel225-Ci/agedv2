<?php

namespace App\Notifications;

use App\Models\TeacherProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TutorRejectedNotification extends Notification
{
    use Queueable;

    /**
     * Le profil tuteur rejeté pour correction.
     */
    public TeacherProfile $profile;

    /**
     * Crée une nouvelle instance de notification.
     */
    public function __construct(TeacherProfile $profile)
    {
        $this->profile = $profile;
    }

    /**
     * Définit les canaux de diffusion de la notification.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Représentation email de la notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $dashboardUrl = route('tutor.dashboard');

        return (new MailMessage)
            ->subject('Mise à jour concernant votre dossier de candidature — AGED')
            ->greeting('Bonjour ' . ($notifiable->name ?? 'Cher enseignant') . ',')
            ->line('Notre équipe pédagogique a examiné votre dossier de candidature.')
            ->line('Certaines pièces justificatives (CNI, diplôme, CV) ou informations pédagogiques nécessitent des ajustements ou une meilleure lisibilité avant que votre profil ne puisse être validé.')
            ->action('Mettre à jour mon dossier', $dashboardUrl)
            ->line('Votre dossier a été placé en statut brouillon afin que vous puissiez téléverser les documents manquants ou corrigés.')
            ->salutation('Cordialement, L\'équipe pédagogique AGED');
    }

    /**
     * Représentation en base de données de la notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'teacher_profile_id' => $this->profile->id,
            'title' => 'Dossier de candidature à corriger',
            'message' => 'Votre dossier nécessite des ajustements. Veuillez vérifier et mettre à jour vos pièces justificatives.',
            'action_url' => route('tutor.dashboard'),
            'icon' => 'warning',
            'type' => 'tutor_rejected',
        ];
    }

    /**
     * Alias pour toDatabase.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}

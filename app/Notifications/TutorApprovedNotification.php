<?php

namespace App\Notifications;

use App\Models\TeacherProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TutorApprovedNotification extends Notification
{
    use Queueable;

    /**
     * Le profil tuteur validé.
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
            ->subject('Félicitations ! Votre profil de répétiteur AGED a été validé')
            ->greeting('Bonjour ' . ($notifiable->name ?? 'Cher enseignant') . ',')
            ->line('Excellente nouvelle ! Votre dossier de candidature et vos pièces justificatives ont été examinés et validés par l\'équipe pédagogique AGED.')
            ->line('Votre profil est désormais visible par les familles dans notre catalogue de répétiteurs à Abidjan.')
            ->action('Accéder à mon espace Tuteur', $dashboardUrl)
            ->line('Vous pouvez désormais recevoir des demandes de cours de parents d\'élèves et organiser vos créneaux d\'accompagnement.')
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
            'title' => 'Profil tuteur validé !',
            'message' => 'Félicitations ! Votre profil a été validé par la direction pédagogique AGED. Vous êtes désormais visible dans le catalogue.',
            'action_url' => route('tutor.dashboard'),
            'icon' => 'verified',
            'type' => 'tutor_approved',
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

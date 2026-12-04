<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingAcceptedNotification extends Notification
{
    use Queueable;

    /**
     * La réservation acceptée.
     */
    public Booking $booking;

    /**
     * Crée une nouvelle instance de notification.
     */
    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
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
        $tutorName = $this->booking->teacherProfile->user->name ?? $this->booking->teacher->user->name ?? 'Votre tuteur AGED';
        $studentName = $this->booking->student->first_name ?? 'votre enfant';
        $rateFormatted = number_format($this->booking->monthly_rate ?: 50000, 0, ',', ' ');
        $checkoutUrl = route('parent.payments.checkout', $this->booking->id);

        return (new MailMessage)
            ->subject('Demande de cours acceptée par ' . $tutorName . ' — AGED')
            ->greeting('Bonjour ' . ($notifiable->name ?? 'Parent') . ',')
            ->line('Bonne nouvelle ! ' . $tutorName . ' a accepté votre demande de cours de ' . $this->booking->subject . ' pour ' . $studentName . '.')
            ->line('Tarif mensuel convenu : ' . $rateFormatted . ' FCFA')
            ->action('Procéder au paiement sous séquestre', $checkoutUrl)
            ->line('Rappel : Votre paiement est conservé sous séquestre sécurisé par AGED et ne sera reversé au professeur qu\'à la fin du mois de cours.')
            ->salutation('Cordialement, L\'équipe AGED');
    }

    /**
     * Représentation en base de données de la notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $tutorName = $this->booking->teacherProfile->user->name ?? $this->booking->teacher->user->name ?? 'Votre tuteur AGED';
        $studentName = $this->booking->student->first_name ?? 'votre enfant';

        return [
            'booking_id' => $this->booking->id,
            'tutor_name' => $tutorName,
            'tutor_id' => $this->booking->teacher_profile_id,
            'monthly_rate' => $this->booking->monthly_rate ?: 50000,
            'subject' => $this->booking->subject,
            'student_name' => $studentName,
            'title' => 'Demande de cours acceptée !',
            'message' => $tutorName . ' a accepté votre demande de cours de ' . $this->booking->subject . ' pour ' . $studentName . '.',
            'action_url' => route('parent.payments.checkout', $this->booking->id),
            'icon' => 'check_circle',
            'type' => 'booking_accepted',
        ];
    }

    /**
     * Alias générique pour toArray.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}

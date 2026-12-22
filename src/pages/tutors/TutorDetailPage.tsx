import React, { useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  ShieldCheck,
  MapPin,
  Star,
  Users,
  GraduationCap,
  Globe,
  Clock,
  Calendar,
  Lock,
  CheckCircle2,
} from 'lucide-react';
import { useAppData } from '@/context/AppDataContext';
import { Avatar } from '@/components/Avatar';
import { MaskedImageReveal, MaskedTextReveal } from '@/components/MotionPrimitives';
import { BookingModal } from '@/components/BookingModal';
import { formatFCFA } from '@/constants';

export const TutorDetailPage: React.FC = () => {
  const { id } = useParams();
  const { tutors, reviews } = useAppData();
  const [bookingOpen, setBookingOpen] = useState(false);

  const tutor = tutors.find((t) => t.id === Number(id));

  if (!tutor) {
    return (
      <div className="mx-auto max-w-3xl px-4 py-20 text-center">
        <h1 className="font-['Poppins'] text-2xl font-bold text-text-primary">Profil introuvable</h1>
        <p className="mt-2 text-sm text-text-secondary">
          Ce répétiteur n’existe plus ou n’est pas encore publié.
        </p>
        <Link
          to="/repetiteurs"
          className="mt-6 inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white"
        >
          <ArrowLeft className="h-4 w-4" />
          Retour au catalogue
        </Link>
      </div>
    );
  }

  const tutorReviews = reviews.filter((r) => r.tutorId === tutor.id);

  const avgCriteria =
    tutorReviews.length > 0
      ? {
          punctuality:
            tutorReviews.reduce((acc, r) => acc + r.criteria.punctuality, 0) / tutorReviews.length,
          pedagogy:
            tutorReviews.reduce((acc, r) => acc + r.criteria.pedagogy, 0) / tutorReviews.length,
          respect:
            tutorReviews.reduce((acc, r) => acc + r.criteria.respect, 0) / tutorReviews.length,
          communication:
            tutorReviews.reduce((acc, r) => acc + r.criteria.communication, 0) /
            tutorReviews.length,
        }
      : { punctuality: 4.9, pedagogy: 4.9, respect: 5.0, communication: 4.8 };

  return (
    <div className="bg-surface-muted py-10 sm:py-14">
      <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <Link
          to="/repetiteurs"
          className="inline-flex items-center gap-2 text-sm font-semibold text-interactive hover:underline"
        >
          <ArrowLeft className="h-4 w-4" />
          Retour à la recherche de répétiteurs
        </Link>

        <div className="mt-6 grid gap-8 lg:grid-cols-12">
          {/* Main Profile Column */}
          <div className="min-w-0 space-y-6 lg:col-span-8">
            <section className="rounded-2xl border border-border bg-white p-4 sm:p-8">
              <div className="flex flex-col gap-5 sm:flex-row sm:items-start">
                <MaskedImageReveal trigger="mount" delay={0.08} className="w-fit shrink-0 overflow-hidden rounded-xl">
                  <Avatar src={tutor.avatarUrl} name={tutor.name} size="xl" />
                </MaskedImageReveal>
                <div className="min-w-0 flex-1">
                  <div className="flex flex-wrap items-center gap-2.5">
                    <MaskedTextReveal
                      as="h1"
                      trigger="mount"
                      className="font-['Poppins'] text-xl sm:text-2xl font-extrabold text-text-primary break-words"
                    >
                      {tutor.name}
                    </MaskedTextReveal>
                    {tutor.validationStatus === 'validated' && (
                      <span className="inline-flex items-center gap-1 rounded-md bg-brand-soft px-2.5 py-1 text-xs font-semibold text-interactive">
                        <ShieldCheck className="h-4 w-4" />
                        Vérifié AGED
                      </span>
                    )}
                  </div>

                  <p className="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-text-secondary">
                    <span className="inline-flex items-center gap-1.5">
                      <MapPin className="h-4 w-4 text-text-muted" />
                      {tutor.city}, {tutor.commune} · {tutor.quartier}
                    </span>
                    <span className="inline-flex items-center gap-1 font-semibold text-text-primary tabular-nums">
                      <Star className="h-4 w-4 fill-brand text-brand" />
                      {tutor.rating > 0 ? tutor.rating.toFixed(1) : 'Nouveau'} ({tutor.reviewCount} avis)
                    </span>
                    <span className="inline-flex items-center gap-1.5 tabular-nums">
                      <Users className="h-4 w-4 text-text-muted" />
                      {tutor.studentsCount} élèves suivis
                    </span>
                  </p>

                  <p className="mt-4 text-sm leading-relaxed text-text-secondary break-words">{tutor.bio}</p>

                  <div className="mt-5 grid gap-3 border-t border-border pt-5 text-xs sm:grid-cols-3">
                    <div>
                      <p className="text-text-muted">Expérience</p>
                      <p className="mt-0.5 font-semibold text-text-primary tabular-nums">
                        {tutor.experienceYears} ans d’enseignement
                      </p>
                    </div>
                    <div>
                      <p className="text-text-muted">Langues parlées</p>
                      <p className="mt-0.5 flex items-center gap-1 font-semibold text-text-primary">
                        <Globe className="h-3.5 w-3.5 text-text-muted" />
                        {tutor.languages.join(', ')}
                      </p>
                    </div>
                    <div>
                      <p className="text-text-muted">Modalités</p>
                      <p className="mt-0.5 font-semibold text-text-primary">
                        {[tutor.teachesAtHome && 'À domicile', tutor.teachesOnline && 'En ligne']
                          .filter(Boolean)
                          .join(' · ')}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* Diplomas, Subjects & Grade Levels */}
            <section className="rounded-2xl border border-border bg-white p-4 sm:p-7 space-y-6">
              <div>
                <h2 className="flex items-center gap-2 font-['Poppins'] text-base font-bold text-text-primary">
                  <GraduationCap className="h-5 w-5 text-interactive" />
                  Diplômes vérifiés par AGED
                </h2>
                <ul className="mt-3 space-y-2 text-sm text-text-secondary">
                  {tutor.diplomas.map((d) => (
                    <li key={d} className="flex items-start gap-2">
                      <CheckCircle2 className="mt-0.5 h-4 w-4 text-success shrink-0" />
                      <span>{d}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="grid gap-5 border-t border-border pt-5 sm:grid-cols-2">
                <div>
                  <h3 className="text-xs font-semibold uppercase tracking-wider text-text-muted">
                    Matières enseignées
                  </h3>
                  <p className="mt-2 text-sm font-medium text-text-primary">
                    {tutor.subjects.join(' · ')}
                  </p>
                </div>
                <div>
                  <h3 className="text-xs font-semibold uppercase tracking-wider text-text-muted">
                    Niveaux pris en charge
                  </h3>
                  <p className="mt-2 text-sm font-medium text-text-primary">
                    {tutor.gradeLevels.join(' · ')}
                  </p>
                </div>
              </div>
            </section>

            {/* Weekly Availabilities */}
            <section className="rounded-2xl border border-border bg-white p-4 sm:p-7">
              <h2 className="flex items-center gap-2 font-['Poppins'] text-base font-bold text-text-primary">
                <Calendar className="h-5 w-5 text-interactive" />
                Grille des disponibilités hebdomadaires
              </h2>
              <div className="mt-4 grid gap-3 sm:grid-cols-2">
                {tutor.availabilities.map((slot) => (
                  <div
                    key={slot.id}
                    className="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-border bg-surface-muted px-4 py-3 text-sm"
                  >
                    <span className="font-semibold text-text-primary">{slot.day}</span>
                    <span className="inline-flex items-center gap-1.5 text-text-secondary tabular-nums">
                      <Clock className="h-3.5 w-3.5 text-interactive" />
                      {slot.startTime} – {slot.endTime}
                    </span>
                  </div>
                ))}
              </div>
            </section>

            {/* Detailed 4-Criteria Reviews */}
            <section className="rounded-2xl border border-border bg-white p-4 sm:p-7">
              <h2 className="font-['Poppins'] text-base font-bold text-text-primary">
                Avis vérifiés des parents ({tutorReviews.length})
              </h2>

              <div className="mt-4 grid gap-4 rounded-xl bg-surface-muted p-4 sm:grid-cols-2">
                {(
                  [
                    { label: 'Ponctualité', score: avgCriteria.punctuality },
                    { label: 'Pédagogie', score: avgCriteria.pedagogy },
                    { label: 'Respect & tenue', score: avgCriteria.respect },
                    { label: 'Communication', score: avgCriteria.communication },
                  ] as const
                ).map((item) => (
                  <div key={item.label}>
                    <div className="flex items-center justify-between text-xs font-medium text-text-secondary">
                      <span>{item.label}</span>
                      <span className="font-bold text-text-primary tabular-nums">
                        {item.score.toFixed(1)} / 5
                      </span>
                    </div>
                    <div className="mt-1.5 h-2 overflow-hidden rounded-full bg-border">
                      <div
                        className="h-full rounded-full bg-interactive"
                        style={{ width: `${(item.score / 5) * 100}%` }}
                      />
                    </div>
                  </div>
                ))}
              </div>

              <div className="mt-6 space-y-4">
                {tutorReviews.length === 0 ? (
                  <p className="text-sm text-text-muted">
                    Aucun avis publié pour le moment sur ce profil.
                  </p>
                ) : (
                  tutorReviews.map((rev) => (
                    <div key={rev.id} className="border-t border-border pt-4">
                      <div className="flex flex-wrap items-center justify-between gap-2">
                        <div>
                          <p className="text-sm font-bold text-text-primary">{rev.parentName}</p>
                          <p className="text-xs text-text-muted">
                            {rev.parentCommune} · {rev.subject} · {rev.createdAt}
                          </p>
                        </div>
                        <span className="inline-flex items-center gap-1 text-xs font-bold text-text-primary tabular-nums">
                          <Star className="h-3.5 w-3.5 fill-brand text-brand" />
                          {rev.rating.toFixed(1)} / 5
                        </span>
                      </div>
                      <p className="mt-2 text-sm leading-relaxed text-text-secondary">{rev.comment}</p>
                    </div>
                  ))
                )}
              </div>
            </section>
          </div>

          {/* Sticky Booking Card */}
          <aside className="min-w-0 lg:col-span-4">
            <div className="sticky top-24 rounded-2xl border border-border bg-white p-4 sm:p-6 shadow-xs">
              <p className="text-xs font-medium text-text-muted">Tarif horaire encadré</p>
              <p className="mt-1 font-['Poppins'] text-3xl font-extrabold text-text-primary tabular-nums">
                {formatFCFA(tutor.hourlyRate)}
                <span className="text-sm font-normal text-text-muted"> / heure</span>
              </p>
              <p className="mt-1 text-xs text-text-muted tabular-nums">
                Forfait mensuel estimé (22h) : {formatFCFA(tutor.monthlyRateEstimate)}
              </p>

              <button
                type="button"
                onClick={() => setBookingOpen(true)}
                className="aged-focus btn-primary mt-6 w-full rounded-lg px-5 py-3.5 text-sm font-medium"
              >
                Réserver ce répétiteur
              </button>

              <div className="mt-5 space-y-3 border-t border-border pt-5 text-xs text-text-secondary">
                <p className="flex items-start gap-2">
                  <Lock className="mt-0.5 h-4 w-4 text-success shrink-0" />
                  <span>
                    Paiement centralisé exclusivement auprès d’AGED (Wave, Orange Money, MTN MoMo).
                  </span>
                </p>
                <p className="flex items-start gap-2">
                  <ShieldCheck className="mt-0.5 h-4 w-4 text-interactive shrink-0" />
                  <span>
                    CV, diplômes et CNI contrôlés. Remplacement gratuit sous 48h en cas d’insatisfaction.
                  </span>
                </p>
              </div>
            </div>
          </aside>
        </div>
      </div>

      <BookingModal tutor={bookingOpen ? tutor : null} onClose={() => setBookingOpen(false)} />
    </div>
  );
};

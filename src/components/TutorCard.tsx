import React from 'react';
import { Link } from 'react-router-dom';
import { Star, ShieldCheck, ArrowRight } from 'lucide-react';
import { TeacherProfile } from '@/types';
import { Avatar } from '@/components/Avatar';
import { MaskedImageReveal } from '@/components/MotionPrimitives';
import { formatFCFA } from '@/constants';

interface TutorCardProps {
  tutor: TeacherProfile;
  onBook: (tutor: TeacherProfile) => void;
  /** Active le Masked Reveal horizontal sur le portrait (réservé aux cartes phares). */
  maskedPhoto?: boolean;
  photoDelay?: number;
}

const focusRing =
  'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy/40 focus-visible:ring-offset-2';

export const TutorCard: React.FC<TutorCardProps> = ({
  tutor,
  onBook,
  maskedPhoto = false,
  photoDelay = 0,
}) => {
  const isVerified = tutor.validationStatus === 'validated';

  const portrait = (
    <Avatar
      src={tutor.avatarUrl}
      name={tutor.name}
      size="xl"
      className="h-20! w-20! rounded-none! border-0! transition-transform duration-500 ease-premium group-hover:scale-102 motion-reduce:transition-none motion-reduce:group-hover:scale-100"
    />
  );

  return (
    <article className="group flex h-full min-w-0 flex-col rounded-xl border border-line bg-white transition duration-300 ease-premium hover:-translate-y-1 hover:border-line-strong hover:shadow-card motion-reduce:transition-none motion-reduce:hover:translate-y-0">
      {/* En-tête : portrait + identité */}
      <div className="flex gap-4 p-5 sm:p-6">
        <div className="h-20 w-20 shrink-0 overflow-hidden rounded-lg bg-ivory-deep">
          {maskedPhoto ? (
            <MaskedImageReveal delay={photoDelay} duration={0.85} className="h-full w-full">
              {portrait}
            </MaskedImageReveal>
          ) : (
            portrait
          )}
        </div>

        <div className="min-w-0 flex-1">
          <p className="truncate text-xs font-medium uppercase tracking-wider text-accent-ink">
            {tutor.subjects.join(' · ')}
          </p>
          <h3 className="mt-1.5 truncate font-serif text-xl font-medium leading-snug text-navy">
            {tutor.name}
          </h3>
          <p className="mt-1 truncate text-sm text-ink-soft">
            {tutor.commune} · {tutor.quartier}
          </p>
          {isVerified && (
            <p className="mt-2 inline-flex items-center gap-1 text-xs font-medium text-navy-soft">
              <ShieldCheck className="h-3.5 w-3.5" aria-hidden="true" />
              Vérifié AGED
            </p>
          )}
        </div>
      </div>

      <p className="line-clamp-2 px-5 text-sm leading-relaxed text-ink-soft sm:px-6">{tutor.shortBio}</p>

      {/* Indicateurs factuels */}
      <dl className="mx-5 mt-5 grid grid-cols-3 divide-x divide-line border-y border-line py-3 text-center sm:mx-6">
        <div className="px-1">
          <dt className="text-xs text-ink-faint">Note</dt>
          <dd className="mt-0.5 inline-flex items-center gap-1 text-sm font-semibold text-navy tabular-nums">
            <Star className="h-3.5 w-3.5 fill-accent text-accent" aria-hidden="true" />
            {tutor.rating > 0 ? tutor.rating.toFixed(1) : 'Nouveau'}
          </dd>
          {tutor.reviewCount > 0 && (
            <dd className="text-xs text-ink-faint tabular-nums">{tutor.reviewCount} avis</dd>
          )}
        </div>
        <div className="px-1">
          <dt className="text-xs text-ink-faint">Expérience</dt>
          <dd className="mt-0.5 text-sm font-semibold text-navy tabular-nums">{tutor.experienceYears} ans</dd>
        </div>
        <div className="px-1">
          <dt className="text-xs text-ink-faint">Élèves suivis</dt>
          <dd className="mt-0.5 text-sm font-semibold text-navy tabular-nums">{tutor.studentsCount}</dd>
        </div>
      </dl>

      <p className="mt-3 truncate px-5 text-xs text-ink-faint sm:px-6">
        {tutor.gradeLevels.slice(0, 3).join(' / ')}
      </p>

      {/* Pied : tarif + actions */}
      <div className="mt-auto flex flex-col gap-3 p-5 pt-5 sm:flex-row sm:items-end sm:justify-between sm:p-6 sm:pt-5">
        <div className="shrink-0">
          <p className="text-xs text-ink-faint">Tarif horaire</p>
          <p className="mt-0.5 whitespace-nowrap text-base font-semibold text-navy tabular-nums">
            {formatFCFA(tutor.hourlyRate)}
            <span className="text-xs font-normal text-ink-faint"> /h</span>
          </p>
        </div>

        <div className="grid grid-cols-2 gap-2 sm:flex sm:shrink-0">
          <Link
            to={`/repetiteurs/${tutor.id}`}
            className={`inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-line px-3 py-2 text-xs font-medium text-navy transition duration-150 hover:border-navy/40 hover:bg-ivory active:scale-98 ${focusRing}`}
          >
            Voir le profil
          </Link>
          <button
            type="button"
            onClick={() => onBook(tutor)}
            className={`inline-flex items-center justify-center gap-1 whitespace-nowrap rounded-lg bg-navy px-3 py-2 text-xs font-medium text-white transition duration-150 hover:bg-navy-deep active:scale-98 ${focusRing}`}
          >
            Réserver
            <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
          </button>
        </div>
      </div>
    </article>
  );
};

import { BadgeCheck, BookOpen, MapPin, Star } from 'lucide-react';
import type { TeacherProfile } from '@aged/shared';

interface TutorCardProps {
  tutor: TeacherProfile;
  onSelect?: (tutor: TeacherProfile) => void;
}

export function TutorCard({ tutor, onSelect }: TutorCardProps) {
  const name = tutor.user?.name ?? 'Répétiteur AGED';
  const initials = name
    .split(' ')
    .map((p) => p[0])
    .join('')
    .slice(0, 2)
    .toUpperCase();

  const formattedTarif = new Intl.NumberFormat('fr-FR').format(Number(tutor.tarif || 0));

  return (
    <article className="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-5 shadow-subtle transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/30 hover:shadow-card">
      <div>
        <div className="flex items-start justify-between gap-3">
          <div className="flex items-center gap-3.5">
            {tutor.user?.avatar_url ? (
              <img
                src={tutor.user.avatar_url}
                alt={name}
                className="h-12 w-12 rounded-2xl object-cover ring-2 ring-primary-50"
              />
            ) : (
              <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-primary to-primary-700 text-sm font-bold text-white">
                {initials}
              </div>
            )}
            <div>
              <div className="flex items-center gap-1.5">
                <h3 className="text-base font-bold text-ink">{name}</h3>
                {tutor.validation && (
                  <span title="Profil vérifié par AGED">
                    <BadgeCheck className="h-4 w-4 text-tertiary" />
                  </span>
                )}
              </div>
              <div className="mt-0.5 flex items-center gap-2 text-xs font-medium text-ink-muted">
                <span className="inline-flex items-center gap-1">
                  <MapPin className="h-3.5 w-3.5 text-secondary" />
                  {tutor.commune || 'Abidjan'}
                </span>
                {tutor.distance_km !== undefined && (
                  <span className="rounded-full bg-surface-low px-2 py-0.5 text-[11px] font-semibold text-primary">
                    {tutor.distance_km.toFixed(1)} km
                  </span>
                )}
              </div>
            </div>
          </div>

          <div className="flex items-center gap-1 rounded-full bg-secondary-50 px-2.5 py-1 text-xs font-bold text-secondary-700">
            <Star className="h-3.5 w-3.5 fill-secondary text-secondary" />
            <span>{tutor.note ? Number(tutor.note).toFixed(1) : '5.0'}</span>
          </div>
        </div>

        <p className="mt-3.5 line-clamp-2 text-sm leading-relaxed text-ink-muted">
          {tutor.bio || 'Accompagnement scolaire personnalisé à domicile en Côte d’Ivoire.'}
        </p>

        <div className="mt-4 flex flex-wrap gap-1.5">
          {tutor.subjects?.slice(0, 3).map((subj) => (
            <span
              key={subj.id}
              className="inline-flex items-center gap-1 rounded-lg bg-primary-50 px-2.5 py-1 text-xs font-semibold text-primary-700"
            >
              <BookOpen className="h-3 w-3" />
              {subj.nom}
            </span>
          ))}
          {tutor.niveaux?.slice(0, 2).map((niv) => (
            <span
              key={niv}
              className="rounded-lg bg-surface-low px-2.5 py-1 text-xs font-medium text-ink-muted"
            >
              {niv}
            </span>
          ))}
        </div>
      </div>

      <div className="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
        <div>
          <p className="text-[11px] font-medium uppercase tracking-wider text-ink-muted">
            Forfait mensuel
          </p>
          <p className="text-base font-extrabold text-ink">
            {formattedTarif} <span className="text-xs font-semibold text-ink-muted">FCFA</span>
          </p>
        </div>
        <button
          type="button"
          onClick={() => onSelect?.(tutor)}
          className="rounded-xl bg-primary px-4 py-2 text-xs font-bold text-white transition hover:bg-primary-600"
        >
          Réserver
        </button>
      </div>
    </article>
  );
}

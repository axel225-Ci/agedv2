import React, { useMemo, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { Search, SlidersHorizontal, RotateCcw, ShieldCheck } from 'lucide-react';
import {
  COMMUNES_ABIDJAN,
  JOURS_SEMAINE,
  MATIERES_LISTE,
  NIVEAUX_SCOLAIRES,
  QUARTIERS_PAR_COMMUNE,
  VILLES,
  formatFCFA,
} from '@/constants';
import { TeacherProfile, TutorFilters } from '@/types';
import { useAppData } from '@/context/AppDataContext';
import { TutorCard } from '@/components/TutorCard';
import { BookingModal } from '@/components/BookingModal';
import { MaskedTextReveal } from '@/components/MotionPrimitives';

const DEFAULT_FILTERS: TutorFilters = {
  search: '',
  subject: '',
  level: '',
  city: '',
  commune: '',
  quartier: '',
  gender: '',
  availabilityDay: '',
  maxRate: 10000,
  minExperience: 0,
  minRating: 0,
};

export const TutorsPage: React.FC = () => {
  const [searchParams] = useSearchParams();
  const { tutors } = useAppData();

  const [filters, setFilters] = useState<TutorFilters>({
    ...DEFAULT_FILTERS,
    subject: searchParams.get('subject') || '',
    commune: searchParams.get('commune') || '',
    level: searchParams.get('level') || '',
  });
  const [sortBy, setSortBy] = useState<'rating' | 'rate_asc' | 'experience'>('rating');
  const [mobileFiltersOpen, setMobileFiltersOpen] = useState(false);
  const [bookingTutor, setBookingTutor] = useState<TeacherProfile | null>(null);

  const quartiersForCommune = filters.commune ? QUARTIERS_PAR_COMMUNE[filters.commune] || [] : [];

  const filteredTutors = useMemo(() => {
    const validated = tutors.filter((t) => t.validationStatus === 'validated');
    const matches = validated.filter((t) => {
      const q = filters.search.trim().toLowerCase();
      if (
        q &&
        !(
          t.name.toLowerCase().includes(q) ||
          t.shortBio.toLowerCase().includes(q) ||
          t.subjects.some((s) => s.toLowerCase().includes(q)) ||
          t.commune.toLowerCase().includes(q) ||
          t.quartier.toLowerCase().includes(q)
        )
      ) {
        return false;
      }
      if (filters.subject && !t.subjects.includes(filters.subject)) return false;
      if (filters.level && !t.gradeLevels.includes(filters.level)) return false;
      if (filters.city && t.city !== filters.city) return false;
      if (filters.commune && t.commune !== filters.commune) return false;
      if (filters.quartier && t.quartier !== filters.quartier) return false;
      if (filters.gender && t.gender !== filters.gender) return false;
      if (
        filters.availabilityDay &&
        !t.availabilities.some((a) => a.day === filters.availabilityDay)
      ) {
        return false;
      }
      if (t.hourlyRate > filters.maxRate) return false;
      if (t.experienceYears < filters.minExperience) return false;
      if (t.rating < filters.minRating) return false;
      return true;
    });

    return [...matches].sort((a, b) => {
      if (sortBy === 'rate_asc') return a.hourlyRate - b.hourlyRate;
      if (sortBy === 'experience') return b.experienceYears - a.experienceYears;
      return b.rating - a.rating;
    });
  }, [tutors, filters, sortBy]);

  const resetFilters = () => setFilters(DEFAULT_FILTERS);

  return (
    <div className="bg-surface-muted py-10 sm:py-12">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {/* Header & Search */}
        <div className="flex flex-col justify-between gap-4 border-b border-border pb-6 lg:flex-row lg:items-end">
          <div>
            <p className="inline-flex items-center gap-1.5 text-xs font-semibold text-interactive">
              <ShieldCheck className="h-4 w-4" />
              Catalogue des répétiteurs certifiés AGED
            </p>
            <MaskedTextReveal
              as="h1"
              trigger="mount"
              className="mt-1 font-['Poppins'] text-2xl font-extrabold text-text-primary sm:text-3xl"
            >
              Trouver un répétiteur qualifié à Abidjan
            </MaskedTextReveal>
          </div>

          <div className="flex flex-wrap items-center gap-3">
            <div className="relative flex-1 sm:w-72">
              <Search className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted" />
              <input
                type="search"
                value={filters.search}
                onChange={(e) => setFilters((f) => ({ ...f, search: e.target.value }))}
                placeholder="Nom, matière, quartier..."
                className="w-full rounded-xl border border-border bg-white py-2.5 pl-9 pr-3 text-sm"
              />
            </div>

            <button
              type="button"
              onClick={() => setMobileFiltersOpen((prev) => !prev)}
              className="inline-flex items-center gap-2 rounded-xl border border-border bg-white px-4 py-2.5 text-sm font-semibold text-text-primary lg:hidden"
            >
              <SlidersHorizontal className="h-4 w-4" />
              Filtres
            </button>
          </div>
        </div>

        <div className="mt-8 grid gap-8 lg:grid-cols-12">
          {/* Sidebar Filters */}
          <aside
            className={`min-w-0 lg:col-span-3 ${mobileFiltersOpen ? 'block' : 'hidden lg:block'}`}
            aria-label="Filtres de recherche"
          >
            <div className="sticky top-24 space-y-4 rounded-2xl border border-border bg-white p-5">
              <div className="flex items-center justify-between border-b border-border pb-3">
                <h2 className="text-sm font-bold text-text-primary">Affiner la recherche</h2>
                <button
                  type="button"
                  onClick={resetFilters}
                  className="inline-flex items-center gap-1 text-xs font-semibold text-interactive hover:underline"
                >
                  <RotateCcw className="h-3.5 w-3.5" />
                  Réinitialiser
                </button>
              </div>

              <div>
                <label className="block text-xs font-semibold text-text-secondary">Matière</label>
                <select
                  value={filters.subject}
                  onChange={(e) => setFilters((f) => ({ ...f, subject: e.target.value }))}
                  className="mt-1 w-full rounded-lg border border-border bg-white px-3 py-2 text-xs"
                >
                  <option value="">Toutes les matières</option>
                  {MATIERES_LISTE.map((m) => (
                    <option key={m} value={m}>{m}</option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-semibold text-text-secondary">Niveau scolaire</label>
                <select
                  value={filters.level}
                  onChange={(e) => setFilters((f) => ({ ...f, level: e.target.value }))}
                  className="mt-1 w-full rounded-lg border border-border bg-white px-3 py-2 text-xs"
                >
                  <option value="">Tous les niveaux</option>
                  {NIVEAUX_SCOLAIRES.map((n) => (
                    <option key={n} value={n}>{n}</option>
                  ))}
                </select>
              </div>

              <div className="grid grid-cols-2 gap-2">
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Ville</label>
                  <select
                    value={filters.city}
                    onChange={(e) => setFilters((f) => ({ ...f, city: e.target.value }))}
                    className="mt-1 w-full rounded-lg border border-border bg-white px-2.5 py-2 text-xs"
                  >
                    <option value="">Toutes</option>
                    {VILLES.map((v) => (
                      <option key={v} value={v}>{v}</option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Commune</label>
                  <select
                    value={filters.commune}
                    onChange={(e) =>
                      setFilters((f) => ({ ...f, commune: e.target.value, quartier: '' }))
                    }
                    className="mt-1 w-full rounded-lg border border-border bg-white px-2.5 py-2 text-xs"
                  >
                    <option value="">Toutes</option>
                    {COMMUNES_ABIDJAN.map((c) => (
                      <option key={c} value={c}>{c}</option>
                    ))}
                  </select>
                </div>
              </div>

              {quartiersForCommune.length > 0 && (
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Quartier</label>
                  <select
                    value={filters.quartier}
                    onChange={(e) => setFilters((f) => ({ ...f, quartier: e.target.value }))}
                    className="mt-1 w-full rounded-lg border border-border bg-white px-3 py-2 text-xs"
                  >
                    <option value="">Tous les quartiers</option>
                    {quartiersForCommune.map((q) => (
                      <option key={q} value={q}>{q}</option>
                    ))}
                  </select>
                </div>
              )}

              <div className="grid grid-cols-2 gap-2">
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Sexe</label>
                  <select
                    value={filters.gender}
                    onChange={(e) =>
                      setFilters((f) => ({ ...f, gender: e.target.value as '' | 'M' | 'F' }))
                    }
                    className="mt-1 w-full rounded-lg border border-border bg-white px-2.5 py-2 text-xs"
                  >
                    <option value="">Indifférent</option>
                    <option value="M">Homme</option>
                    <option value="F">Femme</option>
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Disponibilité</label>
                  <select
                    value={filters.availabilityDay}
                    onChange={(e) => setFilters((f) => ({ ...f, availabilityDay: e.target.value }))}
                    className="mt-1 w-full rounded-lg border border-border bg-white px-2.5 py-2 text-xs"
                  >
                    <option value="">Tous jours</option>
                    {JOURS_SEMAINE.map((d) => (
                      <option key={d} value={d}>{d}</option>
                    ))}
                  </select>
                </div>
              </div>

              <div>
                <div className="flex items-center justify-between text-xs">
                  <span className="font-semibold text-text-secondary">Tarif horaire max</span>
                  <span className="font-bold text-interactive tabular-nums">
                    {formatFCFA(filters.maxRate)}
                  </span>
                </div>
                <input
                  type="range"
                  min={3000}
                  max={10000}
                  step={500}
                  value={filters.maxRate}
                  onChange={(e) => setFilters((f) => ({ ...f, maxRate: Number(e.target.value) }))}
                  className="mt-2 w-full accent-interactive"
                />
              </div>

              <div className="grid grid-cols-2 gap-2">
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Expérience min</label>
                  <select
                    value={filters.minExperience}
                    onChange={(e) =>
                      setFilters((f) => ({ ...f, minExperience: Number(e.target.value) }))
                    }
                    className="mt-1 w-full rounded-lg border border-border bg-white px-2.5 py-2 text-xs"
                  >
                    <option value={0}>Toutes</option>
                    <option value={3}>3+ ans</option>
                    <option value={5}>5+ ans</option>
                    <option value={7}>7+ ans</option>
                  </select>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Note minimale</label>
                  <select
                    value={filters.minRating}
                    onChange={(e) => setFilters((f) => ({ ...f, minRating: Number(e.target.value) }))}
                    className="mt-1 w-full rounded-lg border border-border bg-white px-2.5 py-2 text-xs"
                  >
                    <option value={0}>Toutes</option>
                    <option value={4.5}>4,5+ ★</option>
                    <option value={4.8}>4,8+ ★</option>
                  </select>
                </div>
              </div>
            </div>
          </aside>

          {/* Results Grid */}
          <div className="min-w-0 lg:col-span-9">
            <div className="mb-5 flex flex-wrap items-center justify-between gap-3">
              <p className="text-sm text-text-secondary tabular-nums">
                <strong className="text-text-primary">{filteredTutors.length}</strong> répétiteur
                {filteredTutors.length > 1 ? 's' : ''} vérifié
                {filteredTutors.length > 1 ? 's' : ''} disponible
                {filteredTutors.length > 1 ? 's' : ''}
              </p>

              <div className="flex items-center gap-2 text-xs">
                <label htmlFor="sort-tutors" className="text-text-muted">Trier par :</label>
                <select
                  id="sort-tutors"
                  value={sortBy}
                  onChange={(e) => setSortBy(e.target.value as 'rating' | 'rate_asc' | 'experience')}
                  className="rounded-lg border border-border bg-white px-3 py-1.5 font-medium text-text-primary"
                >
                  <option value="rating">Meilleure note</option>
                  <option value="rate_asc">Tarif croissant</option>
                  <option value="experience">Plus expérimenté</option>
                </select>
              </div>
            </div>

            {filteredTutors.length === 0 ? (
              <div className="rounded-2xl border border-border bg-white p-12 text-center">
                <h2 className="text-base font-bold text-text-primary">
                  Aucun répétiteur ne correspond exactement à ces critères
                </h2>
                <p className="mt-2 text-sm text-text-secondary">
                  Essayez d’élargir votre budget horaire, votre commune ou la disponibilité choisie.
                </p>
                <button
                  type="button"
                  onClick={resetFilters}
                  className="mt-5 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
                >
                  Afficher tous les répétiteurs vérifiés
                </button>
              </div>
            ) : (
              <div className="grid gap-6 md:grid-cols-2">
                {filteredTutors.map((tutor) => (
                  <TutorCard key={tutor.id} tutor={tutor} onBook={(t) => setBookingTutor(t)} />
                ))}
              </div>
            )}
          </div>
        </div>
      </div>

      <BookingModal tutor={bookingTutor} onClose={() => setBookingTutor(null)} />
    </div>
  );
};

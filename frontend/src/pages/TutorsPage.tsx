import { useEffect, useState } from 'react';
import { useNavigate, useSearchParams } from 'react-router-dom';
import { Compass, Filter, Loader2, Search, X } from 'lucide-react';
import {
  ABIDJAN_COMMUNES,
  SCHOOL_LEVELS,
  type Subject,
  type TeacherProfile,
} from '@aged/shared';
import { apiClient } from '@/lib/api';
import { useAuth } from '@/context/AuthContext';
import { TutorCard } from '@/components/TutorCard';

export function TutorsPage() {
  const [searchParams, setSearchParams] = useSearchParams();
  const navigate = useNavigate();
  const { user } = useAuth();

  const [search, setSearch] = useState(searchParams.get('search') ?? '');
  const [commune, setCommune] = useState(searchParams.get('commune') ?? '');
  const [subject, setSubject] = useState(searchParams.get('subject') ?? '');
  const [niveau, setNiveau] = useState(searchParams.get('niveau') ?? '');
  const [coords, setCoords] = useState<{ lat: number; lng: number } | null>(null);

  const [subjects, setSubjects] = useState<Subject[]>([]);
  const [tutors, setTutors] = useState<TeacherProfile[]>([]);
  const [total, setTotal] = useState(0);
  const [loading, setLoading] = useState(true);
  const [selectedTutor, setSelectedTutor] = useState<TeacherProfile | null>(null);
  const [bookingMsg, setBookingMsg] = useState<string | null>(null);
  const [bookingLoading, setBookingLoading] = useState(false);

  useEffect(() => {
    apiClient
      .getSubjects()
      .then((res) => setSubjects(res.data))
      .catch(() => setSubjects([]));
  }, []);

  useEffect(() => {
    setLoading(true);
    apiClient
      .getTutors({
        search: search || undefined,
        commune: commune || undefined,
        subject: subject || undefined,
        niveau: niveau || undefined,
        lat: coords?.lat,
        lng: coords?.lng,
      })
      .then((res) => {
        setTutors(res.data);
        setTotal(res.meta.total);
      })
      .catch(() => {
        setTutors([]);
        setTotal(0);
      })
      .finally(() => setLoading(false));
  }, [search, commune, subject, niveau, coords]);

  const handleLocate = () => {
    if (!navigator.geolocation) return;
    navigator.geolocation.getCurrentPosition((pos) => {
      setCoords({ lat: pos.coords.latitude, lng: pos.coords.longitude });
    });
  };

  const resetFilters = () => {
    setSearch('');
    setCommune('');
    setSubject('');
    setNiveau('');
    setCoords(null);
    setSearchParams({});
  };

  const handleBook = async () => {
    if (!selectedTutor) return;
    if (!user) {
      navigate('/login');
      return;
    }
    setBookingLoading(true);
    setBookingMsg(null);
    try {
      const res = await apiClient.createBooking({
        teacher_profile_id: selectedTutor.id,
        subject_id: selectedTutor.subjects?.[0]?.id,
        frequence: '3 séances / semaine',
      });
      setBookingMsg(res.message || 'Demande de réservation envoyée avec succès !');
    } catch (err) {
      setBookingMsg(err instanceof Error ? err.message : 'Erreur lors de la réservation.');
    } finally {
      setBookingLoading(false);
    }
  };

  return (
    <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
      <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
          <h1 className="text-3xl font-extrabold tracking-tight text-ink">
            Annuaire des répétiteurs
          </h1>
          <p className="mt-1 text-sm text-ink-muted">
            {total} répétiteur{total > 1 ? 's' : ''} validé{total > 1 ? 's' : ''} disponible
            {total > 1 ? 's' : ''}
          </p>
        </div>
        <button
          type="button"
          onClick={handleLocate}
          className={`inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-xs font-bold transition ${
            coords
              ? 'border-tertiary bg-tertiary-50 text-tertiary-700'
              : 'border-slate-200 bg-white text-ink hover:border-primary/40'
          }`}
        >
          <Compass className="h-4 w-4" />
          <span>{coords ? 'Trié par proximité GPS' : 'Répétiteurs autour de moi'}</span>
        </button>
      </div>

      {/* Filtres */}
      <div className="mt-6 grid gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-subtle sm:grid-cols-2 lg:grid-cols-5">
        <div className="flex items-center gap-2 rounded-xl bg-surface-low px-3 py-2 lg:col-span-2">
          <Search className="h-4 w-4 text-ink-muted" />
          <input
            type="text"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Nom, matière, commune…"
            className="w-full bg-transparent text-sm text-ink placeholder:text-slate-400 focus:outline-none"
          />
        </div>

        <select
          value={commune}
          onChange={(e) => setCommune(e.target.value)}
          className="rounded-xl bg-surface-low px-3 py-2 text-sm font-medium text-ink focus:outline-none"
        >
          <option value="">Toutes communes</option>
          {ABIDJAN_COMMUNES.map((c) => (
            <option key={c} value={c}>
              {c}
            </option>
          ))}
        </select>

        <select
          value={subject}
          onChange={(e) => setSubject(e.target.value)}
          className="rounded-xl bg-surface-low px-3 py-2 text-sm font-medium text-ink focus:outline-none"
        >
          <option value="">Toutes matières</option>
          {subjects.map((s) => (
            <option key={s.id} value={s.nom}>
              {s.nom}
            </option>
          ))}
        </select>

        <div className="flex gap-2">
          <select
            value={niveau}
            onChange={(e) => setNiveau(e.target.value)}
            className="w-full rounded-xl bg-surface-low px-3 py-2 text-sm font-medium text-ink focus:outline-none"
          >
            <option value="">Tous niveaux</option>
            {SCHOOL_LEVELS.map((n) => (
              <option key={n} value={n}>
                {n}
              </option>
            ))}
          </select>
          {(search || commune || subject || niveau || coords) && (
            <button
              type="button"
              onClick={resetFilters}
              className="rounded-xl border border-slate-200 px-3 text-ink-muted hover:text-ink"
              title="Réinitialiser"
            >
              <X className="h-4 w-4" />
            </button>
          )}
        </div>
      </div>

      {/* Résultats */}
      {loading ? (
        <div className="flex items-center justify-center py-20 text-ink-muted">
          <Loader2 className="mr-2 h-5 w-5 animate-spin text-primary" />
          <span>Chargement des répétiteurs…</span>
        </div>
      ) : tutors.length === 0 ? (
        <div className="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
          <Filter className="mx-auto h-8 w-8 text-slate-400" />
          <p className="mt-3 text-base font-bold text-ink">Aucun répétiteur trouvé</p>
          <p className="mt-1 text-sm text-ink-muted">
            Essayez d’élargir vos critères de recherche ou de réinitialiser les filtres.
          </p>
        </div>
      ) : (
        <div className="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {tutors.map((t) => (
            <TutorCard
              key={t.id}
              tutor={t}
              onSelect={(tutor) => {
                setBookingMsg(null);
                setSelectedTutor(tutor);
              }}
            />
          ))}
        </div>
      )}

      {/* Modale de réservation rapide */}
      {selectedTutor && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-ink/50 p-4 backdrop-blur-sm">
          <div className="w-full max-w-md rounded-3xl bg-white p-6 shadow-elevated">
            <div className="flex items-start justify-between">
              <div>
                <p className="text-xs font-bold uppercase tracking-wider text-primary">
                  Réservation rapide
                </p>
                <h3 className="mt-1 text-xl font-extrabold text-ink">
                  {selectedTutor.user?.name ?? 'Répétiteur AGED'}
                </h3>
                <p className="text-xs text-ink-muted">
                  {selectedTutor.commune || 'Abidjan'} •{' '}
                  {new Intl.NumberFormat('fr-FR').format(Number(selectedTutor.tarif || 0))} FCFA/mois
                </p>
              </div>
              <button
                onClick={() => setSelectedTutor(null)}
                className="rounded-xl p-1.5 text-ink-muted hover:bg-surface-low"
              >
                <X className="h-5 w-5" />
              </button>
            </div>

            <p className="mt-4 text-sm leading-relaxed text-ink-muted">
              {selectedTutor.bio || 'Accompagnement personnalisé à domicile.'}
            </p>

            {bookingMsg && (
              <div className="mt-4 rounded-xl bg-primary-50 p-3 text-xs font-semibold text-primary-700">
                {bookingMsg}
              </div>
            )}

            <div className="mt-6 flex gap-3">
              <button
                type="button"
                onClick={() => setSelectedTutor(null)}
                className="flex-1 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-ink"
              >
                Fermer
              </button>
              <button
                type="button"
                disabled={bookingLoading}
                onClick={handleBook}
                className="flex-1 rounded-xl bg-primary py-2.5 text-sm font-bold text-white transition hover:bg-primary-600 disabled:opacity-60"
              >
                {bookingLoading ? 'Envoi…' : user ? 'Confirmer la demande' : 'Se connecter pour réserver'}
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

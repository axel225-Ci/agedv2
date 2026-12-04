import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { CalendarCheck, GraduationCap, Loader2, Sparkles, Users } from 'lucide-react';
import type { Booking, Student } from '@aged/shared';
import { apiClient } from '@/lib/api';
import { useAuth } from '@/context/AuthContext';

export function DashboardPage() {
  const { user } = useAuth();
  const [loading, setLoading] = useState(true);
  const [stats, setStats] = useState<Record<string, number | string>>({});
  const [bookings, setBookings] = useState<Booking[]>([]);
  const [students, setStudents] = useState<Student[]>([]);

  useEffect(() => {
    apiClient
      .getDashboard()
      .then((res) => {
        setStats(res.stats || {});
        setBookings(res.recent_bookings || []);
        setStudents(res.students || []);
      })
      .finally(() => setLoading(false));
  }, []);

  if (loading) {
    return (
      <div className="flex items-center justify-center py-24 text-ink-muted">
        <Loader2 className="mr-2 h-5 w-5 animate-spin text-primary" />
        <span>Chargement de votre espace…</span>
      </div>
    );
  }

  return (
    <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
      <div className="flex flex-col justify-between gap-4 rounded-3xl bg-gradient-to-r from-primary to-primary-700 p-7 text-white shadow-card sm:flex-row sm:items-center">
        <div>
          <div className="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-bold">
            <Sparkles className="h-3.5 w-3.5 text-secondary-100" />
            <span className="uppercase">{user?.role}</span>
          </div>
          <h1 className="mt-2 text-2xl font-extrabold sm:text-3xl">Bonjour, {user?.name}</h1>
          <p className="mt-1 text-sm text-primary-100">
            Bienvenue sur votre tableau de bord AGED v2 (React + TypeScript).
          </p>
        </div>
        <Link
          to="/tutors"
          className="inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-primary shadow-sm transition hover:bg-primary-50"
        >
          Explorer les répétiteurs
        </Link>
      </div>

      {/* Cartes statistiques */}
      <div className="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {Object.entries(stats).map(([key, value]) => (
          <div
            key={key}
            className="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-subtle"
          >
            <p className="text-xs font-bold uppercase tracking-wider text-ink-muted">
              {key.replace(/_/g, ' ')}
            </p>
            <p className="mt-2 text-2xl font-extrabold text-ink">{String(value)}</p>
          </div>
        ))}
      </div>

      <div className="mt-8 grid gap-6 lg:grid-cols-2">
        {/* Réservations récentes */}
        <section className="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-subtle">
          <div className="flex items-center gap-2">
            <CalendarCheck className="h-5 w-5 text-primary" />
            <h2 className="text-lg font-bold text-ink">Réservations récentes</h2>
          </div>
          {bookings.length === 0 ? (
            <p className="mt-4 text-sm text-ink-muted">Aucune réservation pour le moment.</p>
          ) : (
            <ul className="mt-4 space-y-3">
              {bookings.map((b) => (
                <li
                  key={b.id}
                  className="flex items-center justify-between rounded-xl bg-surface-low px-4 py-3 text-sm"
                >
                  <div>
                    <p className="font-bold text-ink">
                      {b.subject || 'Accompagnement'} • #{b.id}
                    </p>
                    <p className="text-xs text-ink-muted">
                      {b.schedule_preferences || 'Forfait mensuel'}
                    </p>
                  </div>
                  <span className="rounded-full bg-white px-3 py-1 text-xs font-bold text-primary">
                    {b.status}
                  </span>
                </li>
              ))}
            </ul>
          )}
        </section>

        {/* Élèves ou infos */}
        <section className="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-subtle">
          <div className="flex items-center gap-2">
            {user?.role === 'parent' ? (
              <Users className="h-5 w-5 text-secondary" />
            ) : (
              <GraduationCap className="h-5 w-5 text-secondary" />
            )}
            <h2 className="text-lg font-bold text-ink">
              {user?.role === 'parent' ? 'Vos élèves' : 'Informations du compte'}
            </h2>
          </div>
          {user?.role === 'parent' ? (
            students.length === 0 ? (
              <p className="mt-4 text-sm text-ink-muted">
                Aucun élève enregistré pour l’instant.
              </p>
            ) : (
              <ul className="mt-4 space-y-3">
                {students.map((s) => (
                  <li key={s.id} className="rounded-xl bg-surface-low px-4 py-3 text-sm">
                    <p className="font-bold text-ink">
                      {s.first_name} {s.last_name}
                    </p>
                    <p className="text-xs text-ink-muted">{s.grade_level}</p>
                  </li>
                ))}
              </ul>
            )
          ) : (
            <div className="mt-4 space-y-2 text-sm text-ink-muted">
              <p>
                <span className="font-semibold text-ink">Email :</span> {user?.email}
              </p>
              <p>
                <span className="font-semibold text-ink">Rôle :</span> {user?.role}
              </p>
            </div>
          )}
        </section>
      </div>
    </div>
  );
}

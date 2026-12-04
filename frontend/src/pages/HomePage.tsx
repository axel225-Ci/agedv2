import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  ArrowRight,
  Award,
  CheckCircle2,
  MapPin,
  Search,
  ShieldCheck,
  Smartphone,
  Sparkles,
} from 'lucide-react';
import { ABIDJAN_COMMUNES, type TeacherProfile } from '@aged/shared';
import { apiClient } from '@/lib/api';
import { TutorCard } from '@/components/TutorCard';

export function HomePage() {
  const navigate = useNavigate();
  const [search, setSearch] = useState('');
  const [commune, setCommune] = useState('');
  const [tutors, setTutors] = useState<TeacherProfile[]>([]);

  useEffect(() => {
    apiClient
      .getTutors()
      .then((res) => setTutors(res.data.slice(0, 3)))
      .catch(() => setTutors([]));
  }, []);

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const params = new URLSearchParams();
    if (search) params.set('search', search);
    if (commune) params.set('commune', commune);
    navigate(`/tutors?${params.toString()}`);
  };

  return (
    <div>
      {/* Hero asymétrique */}
      <section className="relative overflow-hidden bg-gradient-to-b from-surface-low/80 via-surface to-surface pb-16 pt-12 sm:pt-20">
        <div className="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl" />
        <div className="pointer-events-none absolute -left-24 top-40 h-72 w-72 rounded-full bg-secondary/10 blur-3xl" />

        <div className="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
          <div className="lg:col-span-7">
            <div className="inline-flex items-center gap-2 rounded-full border border-primary/15 bg-white px-3.5 py-1.5 text-xs font-bold text-primary shadow-subtle">
              <Sparkles className="h-3.5 w-3.5 text-secondary" />
              <span>Côte d’Ivoire • Répétiteurs certifiés à domicile</span>
            </div>

            <h1 className="mt-5 text-4xl font-extrabold leading-[1.12] tracking-tight text-ink sm:text-5xl">
              L’excellence scolaire à domicile,{' '}
              <span className="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                en toute confiance
              </span>
              .
            </h1>

            <p className="mt-5 max-w-2xl text-base leading-relaxed text-ink-muted sm:text-lg">
              AGED v2 connecte les familles d’Abidjan et de Côte d’Ivoire aux meilleurs répétiteurs
              vérifiés : suivi pédagogique structuré, géolocalisation par commune et paiement
              sécurisé.
            </p>

            {/* Barre de recherche rapide */}
            <form
              onSubmit={handleSearch}
              className="mt-8 flex flex-col gap-3 rounded-2xl border border-slate-200/90 bg-white p-2.5 shadow-card sm:flex-row sm:items-center"
            >
              <div className="flex flex-1 items-center gap-2.5 px-3">
                <Search className="h-4 w-4 shrink-0 text-ink-muted" />
                <input
                  type="text"
                  value={search}
                  onChange={(e) => setSearch(e.target.value)}
                  placeholder="Matière (Maths, Physique, Français…)"
                  className="w-full border-0 bg-transparent py-2 text-sm text-ink placeholder:text-slate-400 focus:outline-none"
                />
              </div>

              <div className="flex items-center gap-2 border-t border-slate-100 px-3 pt-2 sm:border-l sm:border-t-0 sm:pt-0">
                <MapPin className="h-4 w-4 shrink-0 text-secondary" />
                <select
                  value={commune}
                  onChange={(e) => setCommune(e.target.value)}
                  className="bg-transparent py-2 text-sm font-medium text-ink focus:outline-none"
                >
                  <option value="">Toutes les communes</option>
                  {ABIDJAN_COMMUNES.map((c) => (
                    <option key={c} value={c}>
                      {c}
                    </option>
                  ))}
                </select>
              </div>

              <button
                type="submit"
                className="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-6 py-3 text-sm font-bold text-white transition hover:bg-primary-600"
              >
                <span>Rechercher</span>
                <ArrowRight className="h-4 w-4" />
              </button>
            </form>

            <div className="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-semibold text-ink-muted">
              <span className="inline-flex items-center gap-1.5">
                <CheckCircle2 className="h-4 w-4 text-tertiary" />
                Identité & diplômes vérifiés
              </span>
              <span className="inline-flex items-center gap-1.5">
                <CheckCircle2 className="h-4 w-4 text-tertiary" />
                Wave, Orange, MTN & Moov
              </span>
              <span className="inline-flex items-center gap-1.5">
                <CheckCircle2 className="h-4 w-4 text-tertiary" />
                Suivi des séances en ligne
              </span>
            </div>
          </div>

          {/* Carte visuelle droite */}
          <div className="lg:col-span-5">
            <div className="relative rounded-3xl border border-slate-200/80 bg-white p-6 shadow-elevated">
              <div className="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                  <p className="text-xs font-bold uppercase tracking-wider text-primary">
                    Tableau de suivi AGED
                  </p>
                  <p className="mt-0.5 text-lg font-extrabold text-ink">
                    Progression trimestrielle
                  </p>
                </div>
                <span className="rounded-xl bg-tertiary-50 px-3 py-1 text-xs font-bold text-tertiary-700">
                  +3.4 pts moyenne
                </span>
              </div>

              <div className="mt-5 space-y-4">
                {[
                  { subject: 'Mathématiques — Terminale C', score: '16.5 / 20', pct: '84%' },
                  { subject: 'Physique-Chimie', score: '15.0 / 20', pct: '76%' },
                  { subject: 'Français & Méthodologie', score: '14.5 / 20', pct: '72%' },
                ].map((item) => (
                  <div key={item.subject} className="rounded-2xl bg-surface-low p-3.5">
                    <div className="flex items-center justify-between text-xs font-bold text-ink">
                      <span>{item.subject}</span>
                      <span className="text-primary">{item.score}</span>
                    </div>
                    <div className="mt-2 h-2 w-full overflow-hidden rounded-full bg-white">
                      <div
                        className="h-full rounded-full bg-gradient-to-r from-primary to-tertiary"
                        style={{ width: item.pct }}
                      />
                    </div>
                  </div>
                ))}
              </div>

              <div className="mt-5 flex items-center justify-between rounded-2xl bg-ink px-4 py-3.5 text-white">
                <div className="flex items-center gap-2.5">
                  <Smartphone className="h-5 w-5 text-secondary" />
                  <div>
                    <p className="text-xs font-bold">Architecture prête pour le Mobile</p>
                    <p className="text-[11px] text-slate-300">
                      API Laravel + TypeScript partagé (React Native / Expo)
                    </p>
                  </div>
                </div>
                <ShieldCheck className="h-5 w-5 text-tertiary" />
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Répétiteurs en vedette */}
      <section className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <p className="text-xs font-bold uppercase tracking-wider text-primary">
              Annuaire vérifié
            </p>
            <h2 className="mt-1 text-2xl font-extrabold text-ink sm:text-3xl">
              Répétiteurs recommandés à Abidjan
            </h2>
          </div>
          <button
            onClick={() => navigate('/tutors')}
            className="inline-flex items-center gap-1.5 text-sm font-bold text-primary hover:underline"
          >
            <span>Voir tout l’annuaire</span>
            <ArrowRight className="h-4 w-4" />
          </button>
        </div>

        {tutors.length > 0 ? (
          <div className="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            {tutors.map((t) => (
              <TutorCard key={t.id} tutor={t} onSelect={() => navigate('/tutors')} />
            ))}
          </div>
        ) : (
          <div className="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-ink-muted">
            Démarrez le serveur Laravel (`php artisan serve`) pour afficher les répétiteurs en
            direct depuis la base de données.
          </div>
        )}
      </section>

      {/* Pourquoi AGED v2 */}
      <section className="border-t border-slate-200/70 bg-white py-14">
        <div className="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 md:grid-cols-3 lg:px-8">
          {[
            {
              icon: ShieldCheck,
              title: 'Profils contrôlés',
              desc: 'Chaque répétiteur soumet sa CNI, ses diplômes et son parcours avant validation.',
            },
            {
              icon: Award,
              title: 'Suivi orienté résultats',
              desc: 'Bilans réguliers pour les parents, gestion des élèves et planification simplifiée.',
            },
            {
              icon: Smartphone,
              title: 'Web & Mobile unifiés',
              desc: 'TypeScript strict et client API partagé pour passer facilement à l’application mobile.',
            },
          ].map((feat) => (
            <div key={feat.title} className="rounded-2xl bg-surface p-6">
              <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-primary-50 text-primary">
                <feat.icon className="h-5 w-5" />
              </div>
              <h3 className="mt-4 text-lg font-bold text-ink">{feat.title}</h3>
              <p className="mt-2 text-sm leading-relaxed text-ink-muted">{feat.desc}</p>
            </div>
          ))}
        </div>
      </section>
    </div>
  );
}

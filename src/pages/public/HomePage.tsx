import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { AnimatePresence, motion } from 'framer-motion';
import {
  Search,
  ShieldCheck,
  Lock,
  GraduationCap,
  Clock,
  ArrowRight,
  Star,
  ChevronDown,
  Phone,
  MessageCircle,
} from 'lucide-react';
import {
  COMMUNES_ABIDJAN,
  MATIERES_LISTE,
  NIVEAUX_SCOLAIRES,
  SERVICES_AGED,
} from '@/constants';
import heroBrandImg from '@/assets/images/hero-aged-brand.jpg';
import { useAppData } from '@/context/AppDataContext';
import { TeacherProfile } from '@/types';
import { TutorCard } from '@/components/TutorCard';
import { BookingModal } from '@/components/BookingModal';
import {
  AnimatedCounter,
  MaskedImageReveal,
  MaskedSectionReveal,
  MaskedTextReveal,
  MOTION_DURATION,
  MOTION_EASE,
  StaggerContainer,
  StaggerItem,
} from '@/components/MotionPrimitives';

const KEY_FIGURES: { target: number; suffix: string; unit?: string; decimals: number; label: string }[] = [
  { target: 1480, suffix: '+', decimals: 0, label: 'Élèves accompagnés depuis 2023' },
  { target: 240, suffix: '+', decimals: 0, label: 'Répétiteurs vérifiés (CNI & diplômes)' },
  { target: 96.4, suffix: ' %', decimals: 1, label: 'Taux de satisfaction familles' },
  { target: 12, suffix: '', unit: 'communes', decimals: 0, label: 'Couvertes dans le Grand Abidjan' },
];

const GUARANTEES = [
  {
    icon: ShieldCheck,
    title: 'Vérification CNI & Diplômes',
    text: 'Chaque répétiteur dépose son CV, ses diplômes académiques et sa CNI avant validation officielle par la direction pédagogique.',
  },
  {
    icon: Lock,
    title: 'Paiement centralisé sécurisé',
    text: 'Tous les règlements se font auprès d’AGED via Wave, Orange Money ou MTN MoMo. Jamais de paiement direct au répétiteur.',
  },
  {
    icon: GraduationCap,
    title: 'Suivi pédagogique réel',
    text: 'Déclaration des séances effectuées, évaluations sur 4 critères et suivi des progrès trimestriels depuis votre espace parent.',
  },
  {
    icon: Clock,
    title: 'Ponctualité & médiation',
    text: 'Messagerie encadrée avec AGED et module officiel de réclamations (retard, absence) traité sous 24 heures.',
  },
];

const STEPS = [
  {
    step: '01',
    title: 'Choisissez le profil adapté',
    desc: 'Filtrez par matière, niveau scolaire (CP1 à Terminale), commune d’Abidjan, disponibilités et budget en FCFA.',
  },
  {
    step: '02',
    title: 'Configurez votre planning',
    desc: 'Sélectionnez votre enfant, le nombre d’heures, la fréquence et la date de début des cours à domicile ou en ligne.',
  },
  {
    step: '03',
    title: 'Réglez en sécurité via AGED',
    desc: 'Payez en un clic par Wave, Orange Money ou MTN MoMo auprès d’AGED et téléchargez immédiatement votre reçu.',
  },
  {
    step: '04',
    title: 'Suivez les progrès',
    desc: 'Consultez le calendrier des séances, notez le répétiteur et échangez à tout moment avec votre conseiller AGED.',
  },
];

interface SectionHeaderProps {
  eyebrow: string;
  title: string;
  lines?: readonly string[];
  id: string;
  onMuted?: boolean;
  children?: React.ReactNode;
}

const SectionHeader: React.FC<SectionHeaderProps> = ({
  eyebrow,
  title,
  lines,
  id,
  onMuted = false,
  children,
}) => (
  <div className="max-w-2xl">
    <MaskedSectionReveal y={8} duration={0.4}>
      <p className={`eyebrow ${onMuted ? 'text-interactive-hover' : 'text-brand'}`}>{eyebrow}</p>
    </MaskedSectionReveal>
    <MaskedTextReveal
      as="h2"
      id={id}
      lines={lines}
      delay={0.05}
      className="mt-4 text-balance font-serif text-3xl font-medium leading-tight text-text-primary sm:text-4xl"
    >
      {title}
    </MaskedTextReveal>
    {children}
  </div>
);

const SearchField: React.FC<{
  id: string;
  label: string;
  value: string;
  onChange: (value: string) => void;
  placeholder: string;
  options: readonly string[];
}> = ({ id, label, value, onChange, placeholder, options }) => (
  <div className="relative flex-1 rounded-lg border border-transparent px-4 py-3 transition-colors duration-150 focus-within:border-interactive focus-within:bg-interactive-soft/40 hover:bg-surface-subtle md:px-5">
    <label htmlFor={id} className="block text-xs font-medium text-text-muted">
      {label}
    </label>
    <select
      id={id}
      value={value}
      onChange={(e) => onChange(e.target.value)}
      className="mt-1 w-full cursor-pointer appearance-none truncate border-0 bg-transparent p-0 pr-6 text-base font-medium text-text-primary focus:outline-none focus:ring-0"
    >
      <option value="">{placeholder}</option>
      {options.map((opt) => (
        <option key={opt} value={opt}>
          {opt}
        </option>
      ))}
    </select>
    <ChevronDown
      className="pointer-events-none absolute bottom-4 right-4 h-4 w-4 text-interactive md:right-5"
      aria-hidden="true"
    />
  </div>
);

export const HomePage: React.FC = () => {
  const { tutors, testimonials, faqs, siteSettings } = useAppData();
  const navigate = useNavigate();

  const [subject, setSubject] = useState('');
  const [commune, setCommune] = useState('');
  const [level, setLevel] = useState('');
  const [openFaqId, setOpenFaqId] = useState<number | null>(faqs[0]?.id ?? null);
  const [bookingTutor, setBookingTutor] = useState<TeacherProfile | null>(null);

  const validatedTutors = tutors.filter((t) => t.validationStatus === 'validated');
  const recommendedTutors = validatedTutors.slice(0, 3);

  const handleQuickSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const params = new URLSearchParams();
    if (subject) params.set('subject', subject);
    if (commune) params.set('commune', commune);
    if (level) params.set('level', level);
    navigate(`/repetiteurs${params.toString() ? `?${params.toString()}` : ''}`);
  };

  return (
    <div className="bg-canvas text-text-primary">
      {/* ─────────────── 2. HERO (60 % Blanc #FFFFFF) ─────────────── */}
      <section aria-labelledby="hero-title" className="relative bg-canvas">
        <div className="mx-auto max-w-7xl px-4 pt-10 sm:px-6 sm:pt-14 lg:px-8 lg:pt-20">
          <div className="grid items-center gap-10 lg:grid-cols-12 lg:gap-16">
            <div className="min-w-0 lg:col-span-6">
              <MaskedSectionReveal trigger="mount" y={8} duration={0.42}>
                <p className="eyebrow text-brand">Excellence Académique à Domicile</p>
              </MaskedSectionReveal>

              <MaskedTextReveal
                as="h1"
                id="hero-title"
                trigger="mount"
                delay={0.06}
                lines={['L’excellence académique', 'à domicile, encadrée', 'de bout en bout.']}
                className="mt-5 font-serif text-4xl font-medium leading-tight text-text-primary sm:text-5xl xl:text-6xl"
              />

              <MaskedSectionReveal trigger="mount" delay={0.26} y={10}>
                <p className="mt-6 max-w-xl text-lg leading-relaxed text-text-secondary">
                  AGED met en relation les familles ivoiriennes avec des répétiteurs vérifiés (CV,
                  diplômes et CNI contrôlés), avec suivi pédagogique continu et paiements centralisés
                  par Wave, Orange Money et MTN MoMo.
                </p>
              </MaskedSectionReveal>

              <MaskedSectionReveal
                trigger="mount"
                delay={0.34}
                y={10}
                className="mt-9 flex flex-col gap-3 sm:flex-row sm:items-center"
              >
                <Link
                  to="/repetiteurs"
                  className="aged-focus btn-primary inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg px-6 py-3.5 text-sm font-medium"
                >
                  Trouver un répétiteur
                  <ArrowRight className="h-4 w-4" aria-hidden="true" />
                </Link>
                <Link
                  to="/choisir-profil"
                  className="aged-focus btn-secondary inline-flex items-center justify-center whitespace-nowrap rounded-lg px-6 py-3.5 text-sm font-medium"
                >
                  Choisir mon espace
                </Link>
              </MaskedSectionReveal>
            </div>

            <figure className="relative min-w-0 lg:col-span-6">
              <MaskedImageReveal
                trigger="mount"
                delay={0.14}
                duration={MOTION_DURATION.media}
                className="overflow-hidden rounded-xl border border-border bg-surface shadow-card"
              >
                <div className="flex flex-col">
                  <div className="flex aspect-4/3 items-center justify-center bg-surface p-8 sm:p-10">
                    <img
                      src={heroBrandImg}
                      alt="Emblème officiel AGED — Excellence Académique à Domicile"
                      className="max-h-64 w-auto object-contain sm:max-h-72"
                      fetchPriority="high"
                      decoding="async"
                    />
                  </div>
                  <figcaption className="border-t border-border bg-surface-muted px-6 py-4">
                    <p className="text-sm font-semibold text-text-primary">
                      Préparation CEPE · BEPC · BAC A, C, D à Abidjan
                    </p>
                    <p className="mt-1 text-xs text-text-secondary">
                      Cours à domicile dans 12 communes ou en ligne · Factures et reçus officiels
                    </p>
                  </figcaption>
                </div>
              </MaskedImageReveal>
            </figure>
          </div>

          {/* ─────────────── 3. BARRE DE RECHERCHE ─────────────── */}
          <MaskedSectionReveal trigger="mount" delay={0.4} y={10}>
            <form
              onSubmit={handleQuickSearch}
              role="search"
              aria-label="Rechercher un répétiteur"
              className="relative z-10 mt-12 -mb-16 flex flex-col gap-1 rounded-xl border border-border bg-surface p-2 shadow-float md:flex-row md:items-stretch md:divide-x md:divide-border lg:mt-16"
            >
              <SearchField
                id="hero-subject"
                label="Matière"
                value={subject}
                onChange={setSubject}
                placeholder="Toutes les matières"
                options={MATIERES_LISTE}
              />
              <SearchField
                id="hero-commune"
                label="Commune"
                value={commune}
                onChange={setCommune}
                placeholder="Toutes les communes"
                options={COMMUNES_ABIDJAN}
              />
              <SearchField
                id="hero-level"
                label="Niveau scolaire"
                value={level}
                onChange={setLevel}
                placeholder="Tous les niveaux"
                options={NIVEAUX_SCOLAIRES}
              />
              <div className="p-1 md:border-l-0 md:pl-2">
                <button
                  type="submit"
                  className="aged-focus btn-primary inline-flex h-full w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg px-7 py-4 text-sm font-medium"
                >
                  <Search className="h-4 w-4" aria-hidden="true" />
                  Rechercher
                </button>
              </div>
            </form>
          </MaskedSectionReveal>
        </div>
      </section>

      {/* ─────────────── 4. CHIFFRES CLÉS (30 % Gris bleuté clair #EEF1F5) ─────────────── */}
      <section aria-labelledby="figures-title" className="border-y border-border bg-surface-muted pb-16 pt-32 lg:pb-20">
        <h2 id="figures-title" className="sr-only">
          AGED en chiffres
        </h2>
        <dl className="mx-auto grid max-w-7xl grid-cols-2 gap-x-6 gap-y-10 px-4 sm:px-6 lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-border lg:px-8">
          {KEY_FIGURES.map((stat) => (
            <div key={stat.label} className="flex flex-col-reverse lg:px-8 lg:first:pl-0">
              <dt className="mt-2 text-sm leading-snug text-text-secondary">{stat.label}</dt>
              <dd className="whitespace-nowrap font-serif text-4xl font-medium text-text-primary tabular-nums sm:text-5xl">
                <AnimatedCounter target={stat.target} suffix={stat.suffix} decimals={stat.decimals} />
                {stat.unit && (
                  <span className="ml-2 text-2xl font-normal text-text-secondary sm:text-3xl">{stat.unit}</span>
                )}
              </dd>
            </div>
          ))}
        </dl>
      </section>

      {/* ─────────────── 5. GARANTIES (60 % Blanc #FFFFFF) ─────────────── */}
      <section aria-labelledby="guarantees-title" className="bg-canvas py-20 lg:py-28">
        <div className="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
          <div className="lg:col-span-4">
            <SectionHeader
              id="guarantees-title"
              eyebrow="Pourquoi choisir AGED"
              title="Une organisation structurée qui remplace l’informel"
              lines={['Une organisation', 'structurée qui', 'remplace l’informel']}
            >
              <MaskedSectionReveal delay={0.18}>
                <p className="mt-5 text-base leading-relaxed text-text-secondary">
                  Fini les recherches incertaines par WhatsApp et les règlements sans garantie. AGED
                  encadre chaque étape pour protéger les familles comme les enseignants.
                </p>
              </MaskedSectionReveal>
            </SectionHeader>
          </div>

          <StaggerContainer className="grid gap-px overflow-hidden rounded-xl border border-border bg-border sm:grid-cols-2 lg:col-span-8">
            {GUARANTEES.map((item) => {
              const Icon = item.icon;
              return (
                <StaggerItem key={item.title} className="bg-surface p-7 sm:p-8">
                  <Icon className="h-5 w-5 text-brand" strokeWidth={1.75} aria-hidden="true" />
                  <h3 className="mt-5 text-base font-semibold text-text-primary">{item.title}</h3>
                  <p className="mt-2 text-sm leading-relaxed text-text-secondary">{item.text}</p>
                </StaggerItem>
              );
            })}
          </StaggerContainer>
        </div>
      </section>

      {/* ─────────────── 6. FONCTIONNEMENT (30 % Gris bleuté clair #EEF1F5) ─────────────── */}
      <section aria-labelledby="steps-title" className="border-y border-border bg-surface-muted py-20 lg:py-28">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <SectionHeader
              id="steps-title"
              onMuted
              eyebrow="Comment ça fonctionne"
              title="Démarrez les cours en 4 étapes simples"
            />
            <MaskedSectionReveal delay={0.14}>
              <Link
                to="/repetiteurs"
                className="aged-focus group inline-flex shrink-0 items-center gap-1.5 rounded-sm text-sm font-medium text-interactive-hover underline decoration-brand-border underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive"
              >
                Explorer les répétiteurs disponibles
                <ArrowRight className="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true" />
              </Link>
            </MaskedSectionReveal>
          </div>

          <StaggerContainer className="mt-14 grid lg:grid-cols-4">
            {STEPS.map((item, idx) => (
              <StaggerItem
                key={item.step}
                className={`relative border-l-2 border-border pl-8 lg:border-l-0 lg:border-t-2 lg:pl-0 lg:pr-8 lg:pt-8 ${
                  idx === STEPS.length - 1 ? 'pb-0' : 'pb-10 lg:pb-0'
                }`}
              >
                <span
                  className="absolute -left-1.5 top-1 h-2.5 w-2.5 rounded-full bg-interactive ring-4 ring-surface-muted lg:-top-1.5 lg:left-0"
                  aria-hidden="true"
                />
                <p className="font-serif text-sm font-medium text-interactive-hover tabular-nums">
                  Étape {item.step}
                </p>
                <h3 className="mt-2 text-lg font-semibold text-text-primary">{item.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-text-secondary">{item.desc}</p>
              </StaggerItem>
            ))}
          </StaggerContainer>
        </div>
      </section>

      {/* ─────────────── 7. RÉPÉTITEURS RECOMMANDÉS (60 % Blanc #FFFFFF) ─────────────── */}
      <section aria-labelledby="tutors-title" className="bg-canvas py-20 lg:py-28">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <SectionHeader id="tutors-title" eyebrow="Répétiteurs certifiés" title="Profils recommandés à Abidjan" />
            <MaskedSectionReveal delay={0.14}>
              <Link
                to="/repetiteurs"
                className="aged-focus group inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-sm text-sm font-medium text-interactive underline decoration-brand-border underline-offset-4 transition-colors hover:text-interactive-hover hover:decoration-interactive"
              >
                Voir tout le catalogue ({validatedTutors.length})
                <ArrowRight className="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true" />
              </Link>
            </MaskedSectionReveal>
          </div>

          <StaggerContainer className="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            {recommendedTutors.map((tutor, idx) => (
              <StaggerItem key={tutor.id} className="min-w-0">
                <TutorCard
                  tutor={tutor}
                  onBook={(t) => setBookingTutor(t)}
                  maskedPhoto
                  photoDelay={0.08 + idx * 0.09}
                />
              </StaggerItem>
            ))}
          </StaggerContainer>
        </div>
      </section>

      {/* ─────────────── 8. PROGRAMMES SCOLAIRES (30 % Gris bleuté clair #EEF1F5) ─────────────── */}
      <section aria-labelledby="programs-title" className="border-y border-border bg-surface-muted py-20 lg:py-28">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div className="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <SectionHeader
              id="programs-title"
              onMuted
              eyebrow="Nos programmes"
              title="Du CP1 jusqu’aux séries scientifiques et littéraires du BAC"
              lines={['Du CP1 jusqu’aux séries', 'scientifiques et littéraires du BAC']}
            />
            <MaskedSectionReveal delay={0.14}>
              <Link
                to="/services"
                className="aged-focus group inline-flex shrink-0 items-center gap-1.5 rounded-sm text-sm font-medium text-interactive-hover underline decoration-brand-border underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive"
              >
                Découvrir tous nos services
                <ArrowRight className="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true" />
              </Link>
            </MaskedSectionReveal>
          </div>

          <StaggerContainer className="mt-14 grid border-t border-border sm:grid-cols-2 lg:grid-cols-4">
            {SERVICES_AGED.slice(0, 4).map((svc, idx) => (
              <StaggerItem
                key={svc.id}
                className={`flex flex-col border-b border-border py-8 sm:px-6 lg:border-b-0 lg:py-10 ${
                  [
                    'sm:pl-0 lg:pl-0',
                    'sm:border-l',
                    'sm:pl-0 lg:border-l lg:pl-6',
                    'sm:border-l lg:border-l',
                  ][idx] ?? ''
                }`}
              >
                <p className="text-xs font-semibold uppercase tracking-widest text-interactive-hover">
                  {svc.level}
                </p>
                <h3 className="mt-3 font-serif text-xl font-medium leading-snug text-text-primary">
                  {svc.title}
                </h3>
                <p className="mt-3 flex-1 text-sm leading-relaxed text-text-secondary">{svc.summary}</p>
                <p className="mt-6 text-sm font-semibold text-text-primary tabular-nums">{svc.rate}</p>
                <Link
                  to="/services"
                  className="aged-focus mt-3 inline-flex w-fit items-center gap-1 rounded-sm text-sm font-medium text-interactive-hover transition-colors hover:text-interactive hover:underline underline-offset-4"
                >
                  En savoir plus
                  <span className="sr-only"> sur {svc.title}</span>
                  <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
                </Link>
              </StaggerItem>
            ))}
          </StaggerContainer>
        </div>
      </section>

      {/* ─────────────── 9. TÉMOIGNAGES (60 % Blanc #FFFFFF) ─────────────── */}
      <section aria-labelledby="testimonials-title" className="bg-canvas py-20 lg:py-28">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <SectionHeader id="testimonials-title" eyebrow="Témoignages vérifiés" title="La parole aux parents d’Abidjan" />

          <StaggerContainer className="mt-14 grid gap-12 md:grid-cols-3 md:gap-0 md:divide-x md:divide-border">
            {testimonials.slice(0, 3).map((item) => (
              <StaggerItem key={item.id} className="min-w-0 md:px-8 md:first:pl-0 md:last:pr-0">
                <figure className="flex h-full flex-col">
                  <p className="border-l-2 border-brand pl-3 text-sm font-semibold text-text-primary">
                    {item.studentOutcome}
                  </p>
                  <blockquote className="mt-6 flex-1 font-serif text-lg leading-relaxed text-text-primary">
                    « {item.quote} »
                  </blockquote>
                  <figcaption className="mt-8 border-t border-border pt-5">
                    <div className="flex items-center gap-0.5 text-brand" role="img" aria-label={`Note ${item.rating} sur 5`}>
                      {Array.from({ length: item.rating }).map((_, idx) => (
                        <Star key={idx} className="h-3.5 w-3.5 fill-current" aria-hidden="true" />
                      ))}
                    </div>
                    <p className="mt-3 text-sm font-semibold text-text-primary">{item.parentName}</p>
                    <p className="mt-0.5 text-sm text-text-secondary">
                      {item.role} · {item.commune}
                    </p>
                  </figcaption>
                </figure>
              </StaggerItem>
            ))}
          </StaggerContainer>
        </div>
      </section>

      {/* ─────────────── 10. FAQ (30 % Gris bleuté clair #EEF1F5) ─────────────── */}
      <section aria-labelledby="faq-title" className="border-y border-border bg-surface-muted py-20 lg:py-28">
        <div className="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
          <div className="lg:col-span-4">
            <SectionHeader
              id="faq-title"
              onMuted
              eyebrow="Questions fréquentes"
              title="Tout savoir sur le fonctionnement d’AGED"
              lines={['Tout savoir sur', 'le fonctionnement', 'd’AGED']}
            />
            <MaskedSectionReveal delay={0.18}>
              <Link
                to="/faq"
                className="aged-focus group mt-8 inline-flex items-center gap-1.5 rounded-sm text-sm font-medium text-interactive-hover underline decoration-brand-border underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive"
              >
                Voir toutes les questions
                <ArrowRight className="h-4 w-4 transition-transform duration-150 group-hover:translate-x-0.5" aria-hidden="true" />
              </Link>
            </MaskedSectionReveal>
          </div>

          <div className="divide-y divide-border rounded-xl border border-border bg-surface px-6 lg:col-span-8">
            {faqs.slice(0, 5).map((item) => {
              const isOpen = openFaqId === item.id;
              const panelId = `faq-panel-${item.id}`;
              const buttonId = `faq-button-${item.id}`;
              return (
                <div key={item.id}>
                  <h3>
                    <button
                      id={buttonId}
                      type="button"
                      onClick={() => setOpenFaqId(isOpen ? null : item.id)}
                      aria-expanded={isOpen}
                      aria-controls={panelId}
                      className="aged-focus flex w-full items-center justify-between gap-6 py-5 text-left text-base font-medium text-text-primary transition-colors duration-150 hover:text-interactive"
                    >
                      <span>{item.question}</span>
                      <ChevronDown
                        className={`h-5 w-5 shrink-0 transition-transform duration-300 ease-premium ${
                          isOpen ? 'rotate-180 text-interactive' : 'text-interactive/70'
                        }`}
                        aria-hidden="true"
                      />
                    </button>
                  </h3>
                  <AnimatePresence initial={false}>
                    {isOpen && (
                      <motion.div
                        id={panelId}
                        role="region"
                        aria-labelledby={buttonId}
                        initial={{ height: 0, opacity: 0 }}
                        animate={{ height: 'auto', opacity: 1 }}
                        exit={{ height: 0, opacity: 0 }}
                        transition={{ duration: 0.28, ease: MOTION_EASE.ui }}
                        className="overflow-hidden"
                      >
                        <p className="max-w-2xl pb-6 text-sm leading-relaxed text-text-secondary">
                          {item.answer}
                        </p>
                      </motion.div>
                    )}
                  </AnimatePresence>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* ─────────────── 11. CONTACT (60 % Blanc #FFFFFF + bloc informatif #EEF1F5) ─────────────── */}
      <section aria-labelledby="contact-title" className="bg-canvas py-16 lg:py-24">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <MaskedSectionReveal>
            <div className="relative grid gap-10 overflow-hidden rounded-xl border border-border bg-surface-muted p-8 sm:p-10 lg:grid-cols-12 lg:items-center lg:p-14">
              <span aria-hidden="true" className="pointer-events-none absolute inset-x-0 top-0 h-1 bg-brand" />
              <div className="lg:col-span-7">
                <p className="eyebrow text-interactive-hover">Conseil pédagogique</p>
                <MaskedTextReveal
                  as="h2"
                  id="contact-title"
                  delay={0.08}
                  lines={['Besoin d’un conseil pédagogique', 'pour choisir le bon répétiteur ?']}
                  className="mt-4 text-balance font-serif text-3xl font-medium leading-tight text-text-primary sm:text-4xl"
                />
                <p className="mt-5 max-w-xl text-base leading-relaxed text-text-secondary">
                  Notre équipe basée à Cocody Deux-Plateaux vous accompagne du lundi au samedi pour
                  établir un bilan gratuit adapté à la classe de votre enfant.
                </p>
                <p className="mt-4 text-sm text-text-muted">{siteSettings.openingHours}</p>
              </div>

              <div className="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:flex-col lg:items-end">
                <a
                  href={`https://wa.me/${siteSettings.whatsappNumber.replace(/[^0-9]/g, '')}`}
                  target="_blank"
                  rel="noreferrer"
                  className="aged-focus btn-primary inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg px-6 py-3.5 text-sm font-medium lg:w-72"
                >
                  <MessageCircle className="h-4 w-4" aria-hidden="true" />
                  WhatsApp AGED
                </a>
                <a
                  href={`tel:${siteSettings.supportPhone.replace(/\s+/g, '')}`}
                  className="aged-focus btn-secondary inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg px-6 py-3.5 text-sm font-medium tabular-nums lg:w-72"
                >
                  <Phone className="h-4 w-4" aria-hidden="true" />
                  {siteSettings.supportPhone}
                </a>
              </div>
            </div>
          </MaskedSectionReveal>
        </div>
      </section>

      <BookingModal tutor={bookingTutor} onClose={() => setBookingTutor(null)} />
    </div>
  );
};

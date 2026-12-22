import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { AnimatePresence, motion } from 'framer-motion';
import {
  ArrowRight,
  Check,
  GraduationCap,
  ShieldCheck,
  Users,
  Wallet,
  Calendar,
  BookOpen,
} from 'lucide-react';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import {
  MaskedSectionReveal,
  MaskedTextReveal,
  MOTION_DURATION,
  MOTION_EASE,
} from '@/components/MotionPrimitives';

type SelectableRole = 'parent' | 'repetiteur';

interface RoleConfig {
  id: SelectableRole;
  eyebrow: string;
  title: string;
  subtitle: string;
  ctaLabel: string;
  demoLabel: string;
  loginLabel: string;
  loginPath: string;
  sectionTitle: string;
  accentTopClass: string;
  eyebrowClass: string;
  checkClass: string;
  primaryBtnClass: string;
  benefits: string[];
  steps: { number: string; icon: React.ComponentType<{ className?: string }>; title: string; desc: string }[];
}

const focusRing =
  'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy/40 focus-visible:ring-offset-2';

const ROLE_CONFIGS: Record<SelectableRole, RoleConfig> = {
  parent: {
    id: 'parent',
    eyebrow: 'Parents & Élèves',
    title: 'Espace Familles',
    subtitle:
      'Créez votre compte famille pour réserver un répétiteur vérifié près de chez vous à Abidjan et suivre la progression scolaire de vos enfants.',
    ctaLabel: 'Créer mon compte Famille',
    demoLabel: 'Tester l’espace Famille (démo)',
    loginLabel: 'Connexion Espace Famille',
    loginPath: '/connexion',
    sectionTitle: 'Comment démarrer pour votre enfant',
    accentTopClass: 'bg-navy',
    eyebrowClass: 'text-navy-soft',
    checkClass: 'text-navy',
    primaryBtnClass: 'bg-navy hover:bg-navy-deep text-white',
    benefits: [
      'Répétiteurs vérifiés (CNI, CV & diplômes contrôlés)',
      'Suivi des séances et évaluations sur 4 critères',
      'Paiement sécurisé centralisé (Wave, Orange, MTN)',
      'Remplacement gratuit sous 48h en cas de besoin',
    ],
    steps: [
      {
        number: '01',
        icon: BookOpen,
        title: 'Décrivez votre besoin',
        desc: 'Choisissez la matière, le niveau (CP1 à Terminale) et votre commune.',
      },
      {
        number: '02',
        icon: Calendar,
        title: 'Planifiez les cours',
        desc: 'Sélectionnez le répétiteur certifié et les créneaux qui vous arrangent.',
      },
      {
        number: '03',
        icon: ShieldCheck,
        title: 'Suivez les résultats',
        desc: 'Recevez les reçus officiels et suivez les progrès depuis votre tableau de bord.',
      },
    ],
  },
  repetiteur: {
    id: 'repetiteur',
    eyebrow: 'Corps Enseignant',
    title: 'Espace Répétiteurs',
    subtitle:
      'Rejoignez un réseau sérieux de répétiteurs certifiés, recevez des missions ciblées près de chez vous et percevez vos revenus ponctuellement.',
    ctaLabel: 'Devenir Répétiteur AGED',
    demoLabel: 'Tester l’espace Répétiteur (démo)',
    loginLabel: 'Connexion Espace Répétiteur',
    loginPath: '/connexion?role=repetiteur',
    sectionTitle: 'Comment intégrer le réseau AGED',
    accentTopClass: 'bg-accent',
    eyebrowClass: 'text-accent-ink',
    checkClass: 'text-accent-ink',
    primaryBtnClass: 'bg-accent hover:bg-accent-deep text-navy font-semibold',
    benefits: [
      'Missions sérieuses attribuées dans votre commune',
      'Paiements garantis et ponctuels versés par AGED',
      'Gestion simple de votre planning et disponibilités',
      'Accompagnement pédagogique et médiation dédiée',
    ],
    steps: [
      {
        number: '01',
        icon: GraduationCap,
        title: 'Déposez votre dossier',
        desc: 'Renseignez vos matières, diplômes, CNI et zones d’intervention.',
      },
      {
        number: '02',
        icon: ShieldCheck,
        title: 'Validation AGED',
        desc: 'Notre équipe pédagogique vérifie et certifie votre profil.',
      },
      {
        number: '03',
        icon: Wallet,
        title: 'Enseignez & encaissez',
        desc: 'Déclarez vos séances effectuées et recevez vos revenus via Mobile Money.',
      },
    ],
  },
};

export const RoleSelectionPage: React.FC = () => {
  const [selectedRole, setSelectedRole] = useState<SelectableRole>('parent');
  const navigate = useNavigate();
  const { loginAsDemoRole } = useAuth();
  const { showToast } = useAppData();

  const activeConfig = ROLE_CONFIGS[selectedRole];

  const handleContinue = () => {
    navigate(`/inscription?role=${selectedRole}`);
  };

  const handleDemoAccess = () => {
    const demoUser = loginAsDemoRole(selectedRole);
    showToast('Espace démo ouvert', `Connecté en tant que ${demoUser.name}.`);
    navigate(selectedRole === 'repetiteur' ? '/espace-repetiteur' : '/espace-parent');
  };

  return (
    <div className="bg-ivory py-12 text-navy sm:py-16 lg:py-20">
      <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        {/* En-tête éditorial */}
        <div className="mx-auto max-w-2xl text-center">
          <MaskedSectionReveal trigger="mount" y={8} duration={0.4}>
            <p className="eyebrow text-accent-ink">Création de compte &amp; accès personnel</p>
          </MaskedSectionReveal>
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            delay={0.06}
            className="mt-4 text-balance font-serif text-3xl font-medium leading-tight text-navy sm:text-5xl"
          >
            Choisissez votre espace AGED
          </MaskedTextReveal>
          <MaskedSectionReveal trigger="mount" delay={0.18} y={10}>
            <p className="mt-4 text-base leading-relaxed text-ink-soft">
              Sélectionnez le profil qui correspond à votre démarche pour créer votre compte ou
              découvrir l’interface en mode démonstration.
            </p>
          </MaskedSectionReveal>
        </div>

        {/* Cartes de sélection de profil */}
        <div className="mt-12 grid gap-6 md:grid-cols-2" role="group" aria-label="Choix du profil AGED">
          {(['parent', 'repetiteur'] as const).map((roleKey, idx) => {
            const cfg = ROLE_CONFIGS[roleKey];
            const isSelected = selectedRole === roleKey;
            const Icon = roleKey === 'parent' ? Users : GraduationCap;

            return (
              <motion.button
                key={roleKey}
                type="button"
                onClick={() => setSelectedRole(roleKey)}
                aria-pressed={isSelected}
                initial={{ opacity: 0, y: 12 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{
                  duration: MOTION_DURATION.secondary,
                  delay: 0.16 + idx * 0.08,
                  ease: MOTION_EASE.reveal,
                }}
                className={`group relative flex min-w-0 flex-col overflow-hidden rounded-xl border bg-white p-7 text-left transition duration-200 ease-premium sm:p-8 ${focusRing} ${
                  isSelected
                    ? 'border-navy shadow-card'
                    : 'border-line hover:border-line-strong'
                }`}
              >
                {/* Filet supérieur discret qui suit la sélection */}
                {isSelected && (
                  <motion.span
                    layoutId="aged-role-top-accent"
                    transition={{ duration: 0.28, ease: MOTION_EASE.ui }}
                    className={`pointer-events-none absolute inset-x-0 top-0 h-1 ${cfg.accentTopClass}`}
                    aria-hidden="true"
                  />
                )}

                <div className="flex w-full items-center justify-between gap-4">
                  <span className={`eyebrow ${cfg.eyebrowClass}`}>{cfg.eyebrow}</span>
                  <Icon
                    className={`h-5 w-5 transition-colors duration-200 ${
                      isSelected ? cfg.eyebrowClass : 'text-ink-faint'
                    }`}
                    aria-hidden="true"
                  />
                </div>

                <MaskedTextReveal
                  as="h2"
                  trigger="mount"
                  delay={0.22 + idx * 0.08}
                  duration={0.68}
                  className="mt-4 font-serif text-2xl font-medium text-navy sm:text-3xl"
                >
                  {cfg.title}
                </MaskedTextReveal>
                <p className="mt-2.5 text-sm leading-relaxed text-ink-soft">{cfg.subtitle}</p>

                <ul className="mt-6 space-y-2.5 border-t border-line pt-5 text-sm text-ink-soft">
                  {cfg.benefits.map((benefit) => (
                    <li key={benefit} className="flex items-start gap-2.5">
                      <Check
                        className={`mt-0.5 h-4 w-4 shrink-0 ${cfg.checkClass}`}
                        strokeWidth={2}
                        aria-hidden="true"
                      />
                      <span>{benefit}</span>
                    </li>
                  ))}
                </ul>

                <div className="mt-7 flex items-center justify-between border-t border-line pt-4">
                  <span
                    className={`text-xs font-semibold uppercase tracking-wider ${
                      isSelected ? 'text-navy' : 'text-ink-faint'
                    }`}
                  >
                    {isSelected ? 'Profil sélectionné' : 'Sélectionner cet espace'}
                  </span>
                  <span
                    className={`h-2.5 w-2.5 rounded-full border transition-colors duration-200 ${
                      isSelected
                        ? 'border-navy bg-navy'
                        : 'border-line-strong bg-transparent group-hover:border-navy/50'
                    }`}
                    aria-hidden="true"
                  />
                </div>
              </motion.button>
            );
          })}
        </div>

        {/* Panneau détaillé du parcours & actions */}
        <div className="mt-8 rounded-xl border border-line bg-white p-6 sm:p-8 lg:p-10">
          <AnimatePresence mode="wait">
            <motion.div
              key={selectedRole}
              initial={{ opacity: 0, y: 8 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0, y: -6 }}
              transition={{ duration: 0.24, ease: MOTION_EASE.ui }}
            >
              <div className="flex flex-col justify-between gap-2 border-b border-line pb-6 sm:flex-row sm:items-end">
                <div>
                  <p className={`eyebrow ${activeConfig.eyebrowClass}`}>
                    Parcours {activeConfig.title}
                  </p>
                  <h3 className="mt-2 font-serif text-2xl font-medium text-navy">
                    {activeConfig.sectionTitle}
                  </h3>
                </div>
                <p className="text-xs font-medium text-ink-faint">
                  Inscription rapide · Moins de 3 minutes
                </p>
              </div>

              <div className="mt-7 grid gap-8 md:grid-cols-3 md:gap-0 md:divide-x md:divide-line">
                {activeConfig.steps.map((step) => {
                  const StepIcon = step.icon;
                  return (
                    <div key={step.number} className="md:px-6 md:first:pl-0 md:last:pr-0">
                      <div className="flex items-center gap-2.5">
                        <span className="font-serif text-sm text-accent-ink tabular-nums">
                          {step.number}
                        </span>
                        <StepIcon className="h-4 w-4 text-navy-soft" aria-hidden="true" />
                      </div>
                      <p className="mt-3 text-sm font-semibold text-navy">{step.title}</p>
                      <p className="mt-1.5 text-sm leading-relaxed text-ink-soft">{step.desc}</p>
                    </div>
                  );
                })}
              </div>

              <div className="mt-8 flex flex-col items-stretch gap-4 border-t border-line pt-7 lg:flex-row lg:items-center lg:justify-between">
                <div className="flex flex-col gap-3 sm:flex-row">
                  <button
                    type="button"
                    onClick={handleContinue}
                    className={`inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg px-6 py-3.5 text-sm font-medium transition duration-150 active:scale-98 ${activeConfig.primaryBtnClass} ${focusRing}`}
                  >
                    <span>{activeConfig.ctaLabel}</span>
                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                  </button>

                  <button
                    type="button"
                    onClick={handleDemoAccess}
                    className={`inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-line bg-white px-5 py-3.5 text-sm font-medium text-navy transition duration-150 hover:border-navy/40 hover:bg-ivory active:scale-98 ${focusRing}`}
                  >
                    {activeConfig.demoLabel}
                  </button>
                </div>

                <div className="flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs text-ink-faint lg:justify-end">
                  <span>Déjà un compte ?</span>
                  <Link
                    to={activeConfig.loginPath}
                    className={`font-medium text-navy underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-navy ${focusRing}`}
                  >
                    {activeConfig.loginLabel}
                  </Link>
                </div>
              </div>
            </motion.div>
          </AnimatePresence>
        </div>

        {/* Lien discret retour découverte */}
        <p className="mt-6 text-center text-xs text-ink-faint">
          Vous souhaitez d’abord explorer les programmes et nos répétiteurs ?{' '}
          <Link
            to="/accueil"
            className={`font-medium text-navy underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-navy ${focusRing}`}
          >
            Revenir à la page d’accueil
          </Link>
        </p>
      </div>
    </div>
  );
};

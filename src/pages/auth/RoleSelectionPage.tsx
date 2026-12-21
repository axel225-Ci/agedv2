import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { AnimatePresence, motion } from 'framer-motion';
import {
  ArrowRight,
  CheckCircle2,
  GraduationCap,
  ShieldCheck,
  Sparkles,
  Users,
  Wallet,
  Calendar,
  BookOpen,
} from 'lucide-react';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import { FloatingAmbientOrbs } from '@/components/MotionPrimitives';

type SelectableRole = 'parent' | 'repetiteur';

interface RoleConfig {
  id: SelectableRole;
  badge: string;
  title: string;
  subtitle: string;
  ctaLabel: string;
  demoLabel: string;
  accentBg: string;
  accentText: string;
  accentBorder: string;
  iconBg: string;
  buttonClass: string;
  benefits: string[];
  steps: { icon: React.ComponentType<{ className?: string }>; title: string; desc: string }[];
}

const ROLE_CONFIGS: Record<SelectableRole, RoleConfig> = {
  parent: {
    id: 'parent',
    badge: 'Familles & Élèves',
    title: 'Je suis Parent',
    subtitle:
      'Trouvez un répétiteur vérifié près de chez vous à Abidjan et suivez la progression scolaire de vos enfants en toute sérénité.',
    ctaLabel: 'Créer mon compte Parent',
    demoLabel: 'Tester l’espace Parent (démo)',
    accentBg: 'bg-[#EEF4FF]',
    accentText: 'text-[#0052CC]',
    accentBorder: 'border-[#0052CC]',
    iconBg: 'bg-[#0052CC] text-white',
    buttonClass: 'bg-[#0052CC] hover:bg-[#0042A6] text-white',
    benefits: [
      'Répétiteurs vérifiés (CNI, CV & diplômes contrôlés)',
      'Suivi des séances et évaluations sur 4 critères',
      'Paiement sécurisé centralisé (Wave, Orange, MTN)',
      'Remplacement gratuit sous 48h en cas de besoin',
    ],
    steps: [
      {
        icon: BookOpen,
        title: '1. Décrivez votre besoin',
        desc: 'Choisissez la matière, le niveau (CP1 à Terminale) et votre commune.',
      },
      {
        icon: Calendar,
        title: '2. Planifiez les cours',
        desc: 'Sélectionnez le répétiteur certifié et les créneaux qui vous arrangent.',
      },
      {
        icon: ShieldCheck,
        title: '3. Suivez les résultats',
        desc: 'Recevez les reçus officiels et suivez les progrès depuis votre tableau de bord.',
      },
    ],
  },
  repetiteur: {
    id: 'repetiteur',
    badge: 'Corps Enseignant',
    title: 'Je suis Enseignant',
    subtitle:
      'Rejoignez un réseau sérieux de répétiteurs certifiés, recevez des missions ciblées près de chez vous et soyez payé ponctuellement.',
    ctaLabel: 'Devenir Enseignant AGED',
    demoLabel: 'Tester l’espace Enseignant (démo)',
    accentBg: 'bg-[#FFF7ED]',
    accentText: 'text-[#C2410C]',
    accentBorder: 'border-[#FF9800]',
    iconBg: 'bg-[#FF9800] text-white',
    buttonClass: 'bg-[#FF9800] hover:bg-[#F57C00] text-white',
    benefits: [
      'Missions sérieuses attribuées dans votre commune',
      'Paiements garantis et ponctuels versés par AGED',
      'Gestion simple de votre planning et disponibilités',
      'Accompagnement pédagogique et médiation dédiée',
    ],
    steps: [
      {
        icon: GraduationCap,
        title: '1. Déposez votre dossier',
        desc: 'Renseignez vos matières, diplômes, CNI et zones d’intervention.',
      },
      {
        icon: ShieldCheck,
        title: '2. Validation AGED',
        desc: 'Notre équipe pédagogique vérifie et certifie votre profil.',
      },
      {
        icon: Wallet,
        title: '3. Enseignez & encaissez',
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
    <div className="relative min-h-[calc(100vh-4rem)] overflow-hidden bg-gradient-to-b from-[#EEF4FF]/70 via-[#F8FAFC] to-white py-10 sm:py-16">
      <FloatingAmbientOrbs />

      <div className="relative z-10 mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        {/* Intro Header */}
        <motion.div
          initial={{ opacity: 0, y: 18 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.5, ease: [0.22, 1, 0.36, 1] }}
          className="mx-auto max-w-2xl text-center"
        >
          <span className="inline-flex items-center gap-2 rounded-full border border-[#0052CC]/15 bg-white px-4 py-1.5 text-xs font-semibold text-[#0052CC] shadow-xs">
            <Sparkles className="h-3.5 w-3.5 text-[#FF9800]" aria-hidden="true" />
            Première étape · Bienvenue sur AGED
          </span>

          <h1 className="mt-5 text-balance font-['Poppins'] text-3xl font-extrabold tracking-tight text-[#0F2A5F] sm:text-4xl lg:text-5xl">
            Choisissez votre profil AGED
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
            Sélectionnez votre espace pour accéder à une inscription adaptée et découvrir vos
            outils dédiés.
          </p>
        </motion.div>

        {/* Interactive Role Cards */}
        <div className="mt-10 grid gap-6 md:grid-cols-2">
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
                initial={{ opacity: 0, y: 24 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{
                  duration: 0.5,
                  delay: 0.1 + idx * 0.1,
                  ease: [0.22, 1, 0.36, 1],
                }}
                whileHover={{ y: -6 }}
                whileTap={{ scale: 0.99 }}
                className={`group relative flex min-w-0 flex-col rounded-3xl border bg-white p-6 text-left shadow-xs transition-shadow duration-200 sm:p-7 ${
                  isSelected
                    ? 'shadow-[0_18px_40px_rgba(15,42,95,0.12)] border-transparent'
                    : 'border-slate-200 hover:shadow-[0_12px_28px_rgba(15,42,95,0.08)]'
                }`}
              >
                {isSelected && (
                  <motion.span
                    layoutId="selected-role-ring"
                    transition={{ type: 'spring', stiffness: 380, damping: 30 }}
                    className={`pointer-events-none absolute inset-0 rounded-3xl border-2 ${cfg.accentBorder}`}
                    aria-hidden="true"
                  />
                )}

                <div className="relative flex w-full items-start justify-between gap-4">
                  <motion.div
                    animate={
                      isSelected
                        ? { scale: 1.06, rotate: roleKey === 'parent' ? -3 : 3 }
                        : { scale: 1, rotate: 0 }
                    }
                    transition={{ type: 'spring', stiffness: 320, damping: 20 }}
                    className={`flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl shadow-sm ${cfg.iconBg}`}
                  >
                    <Icon className="h-7 w-7" aria-hidden="true" />
                  </motion.div>

                  <span
                    className={`inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold ${cfg.accentBg} ${cfg.accentText}`}
                  >
                    {isSelected && (
                      <span className="h-1.5 w-1.5 rounded-full bg-current animate-pulse" />
                    )}
                    {cfg.badge}
                  </span>
                </div>

                <h2 className="relative mt-5 font-['Poppins'] text-xl font-extrabold text-[#0F2A5F] sm:text-2xl">
                  {cfg.title}
                </h2>
                <p className="relative mt-2 text-sm leading-relaxed text-slate-600">
                  {cfg.subtitle}
                </p>

                <ul className="relative mt-5 space-y-2.5 border-t border-slate-100 pt-5 text-xs font-medium text-slate-700 sm:text-sm">
                  {cfg.benefits.map((benefit) => (
                    <li key={benefit} className="flex items-start gap-2.5">
                      <CheckCircle2
                        className={`mt-0.5 h-4 w-4 shrink-0 ${
                          roleKey === 'parent' ? 'text-[#0052CC]' : 'text-[#FF9800]'
                        }`}
                        aria-hidden="true"
                      />
                      <span>{benefit}</span>
                    </li>
                  ))}
                </ul>

                <div className="relative mt-6 flex items-center justify-between pt-2">
                  <span
                    className={`text-xs font-bold uppercase tracking-wider ${
                      isSelected ? cfg.accentText : 'text-slate-400'
                    }`}
                  >
                    {isSelected ? 'Profil sélectionné' : 'Cliquer pour choisir'}
                  </span>
                  <span
                    className={`inline-flex h-8 w-8 items-center justify-center rounded-full transition-transform duration-200 group-hover:translate-x-1 ${
                      isSelected ? cfg.iconBg : 'bg-slate-100 text-slate-500'
                    }`}
                  >
                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                  </span>
                </div>
              </motion.button>
            );
          })}
        </div>

        {/* Animated Detail & CTA Panel */}
        <div className="mt-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
          <AnimatePresence mode="wait">
            <motion.div
              key={selectedRole}
              initial={{ opacity: 0, y: 12 }}
              animate={{ opacity: 1, y: 0 }}
              exit={{ opacity: 0, y: -12 }}
              transition={{ duration: 0.25, ease: [0.22, 1, 0.36, 1] }}
            >
              <div className="flex flex-col justify-between gap-2 border-b border-slate-100 pb-5 sm:flex-row sm:items-center">
                <div>
                  <p className={`text-xs font-bold uppercase tracking-wider ${activeConfig.accentText}`}>
                    Votre parcours {selectedRole === 'parent' ? 'Parent' : 'Enseignant'}
                  </p>
                  <h3 className="mt-1 font-['Poppins'] text-lg font-bold text-[#0F2A5F] sm:text-xl">
                    {selectedRole === 'parent'
                      ? 'Comment démarrer pour votre enfant'
                      : 'Comment intégrer le réseau AGED'}
                  </h3>
                </div>
                <span className="text-xs font-medium text-slate-500">
                  Inscription rapide · Moins de 3 minutes
                </span>
              </div>

              <div className="mt-5 grid gap-4 md:grid-cols-3">
                {activeConfig.steps.map((step) => {
                  const StepIcon = step.icon;
                  return (
                    <div
                      key={step.title}
                      className="rounded-2xl border border-slate-100 bg-[#F8FAFC] p-4"
                    >
                      <div
                        className={`inline-flex h-9 w-9 items-center justify-center rounded-xl ${activeConfig.accentBg} ${activeConfig.accentText}`}
                      >
                        <StepIcon className="h-4 w-4" aria-hidden="true" />
                      </div>
                      <p className="mt-3 text-sm font-bold text-[#0F2A5F]">{step.title}</p>
                      <p className="mt-1 text-xs leading-relaxed text-slate-600">{step.desc}</p>
                    </div>
                  );
                })}
              </div>

              <div className="mt-6 flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div className="flex flex-col gap-3 sm:flex-row">
                  <motion.button
                    type="button"
                    whileHover={{ scale: 1.02 }}
                    whileTap={{ scale: 0.98 }}
                    onClick={handleContinue}
                    className={`inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3.5 text-sm font-semibold shadow-sm transition-colors ${activeConfig.buttonClass}`}
                  >
                    <span>{activeConfig.ctaLabel}</span>
                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                  </motion.button>

                  <motion.button
                    type="button"
                    whileHover={{ scale: 1.02 }}
                    whileTap={{ scale: 0.98 }}
                    onClick={handleDemoAccess}
                    className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3.5 text-sm font-semibold text-[#0F2A5F] transition-colors hover:bg-slate-50"
                  >
                    {activeConfig.demoLabel}
                  </motion.button>
                </div>

                <p className="text-center text-xs text-slate-500 sm:text-right">
                  Vous avez déjà un compte ?{' '}
                  <Link
                    to="/connexion"
                    className="font-semibold text-[#0052CC] hover:underline"
                  >
                    Se connecter
                  </Link>
                </p>
              </div>
            </motion.div>
          </AnimatePresence>
        </div>
      </div>
    </div>
  );
};

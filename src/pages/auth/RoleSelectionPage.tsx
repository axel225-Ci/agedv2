import React, { useEffect, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { motion, useReducedMotion } from 'framer-motion';
import { ArrowRight, GraduationCap, Users, type LucideIcon } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import {
  MaskedTextReveal,
  MOTION_DURATION,
  MOTION_EASE,
  MOTION_STAGGER,
} from '@/components/MotionPrimitives';

type SelectableRole = 'parent' | 'repetiteur';

interface SpaceOption {
  id: SelectableRole;
  title: string;
  subtitle: string;
  to: string;
  icon: LucideIcon;
  ariaLabel: string;
}

const SPACE_OPTIONS: readonly SpaceOption[] = [
  {
    id: 'parent',
    title: 'Je suis Parent',
    subtitle: 'Créer mon espace famille',
    to: '/inscription?role=parent',
    icon: Users,
    ariaLabel: 'Je suis Parent — Continuer vers l’inscription famille',
  },
  {
    id: 'repetiteur',
    title: 'Je suis Répétiteur',
    subtitle: 'Rejoindre le réseau enseignant',
    to: '/inscription?role=repetiteur',
    icon: GraduationCap,
    ariaLabel: 'Je suis Répétiteur — Continuer vers la candidature répétiteur',
  },
];

const PANEL_REVEAL_DURATION = 1.45;
const PANEL_BASE_DELAY = 0.58;
const PANEL_STAGGER = 0.16;
const EXIT_TRANSITION_MS = 280;

export const RoleSelectionPage: React.FC = () => {
  const navigate = useNavigate();
  const prefersReduced = useReducedMotion();
  const { loginAsDemoRole } = useAuth();
  const { showToast } = useAppData();

  const [selectedRole, setSelectedRole] = useState<SelectableRole | null>(null);
  const [hoveredRole, setHoveredRole] = useState<SelectableRole | null>(null);
  const navTimeoutRef = useRef<number | null>(null);

  useEffect(() => {
    return () => {
      if (navTimeoutRef.current !== null) {
        window.clearTimeout(navTimeoutRef.current);
      }
    };
  }, []);

  const handleSelect = (option: SpaceOption) => {
    if (selectedRole) return;
    if (prefersReduced) {
      navigate(option.to);
      return;
    }
    setSelectedRole(option.id);
    navTimeoutRef.current = window.setTimeout(() => {
      navigate(option.to);
    }, EXIT_TRANSITION_MS);
  };

  const handleDemoAccess = (role: SelectableRole) => {
    const demoUser = loginAsDemoRole(role);
    showToast('Espace démo ouvert', `Connecté en tant que ${demoUser.name}.`);
    navigate(role === 'repetiteur' ? '/espace-repetiteur' : '/espace-parent');
  };

  const isExiting = selectedRole !== null;

  return (
    <motion.section
      aria-labelledby="commencer-title"
      animate={
        isExiting && !prefersReduced
          ? { opacity: 0, y: -8 }
          : { opacity: 1, y: 0 }
      }
      transition={{ duration: 0.28, ease: MOTION_EASE.ui }}
      className="relative isolate flex min-h-[calc(100vh-4.5rem)] w-full max-w-full flex-col justify-center overflow-x-clip bg-canvas px-4 py-12 text-text-primary sm:px-6 sm:py-16 lg:px-10 lg:py-20"
    >
      {/* Arrière-plan discret : formes géométriques fines & lumières bleutées diffuses */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 -z-10 overflow-hidden"
      >
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  x: [0, 18, -12, 0],
                  y: [0, -14, 10, 0],
                }
          }
          transition={{ duration: 26, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute -left-24 top-10 h-80 w-80 rounded-full bg-brand-soft/65 blur-3xl sm:h-[26rem] sm:w-[26rem]"
        />
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  x: [0, -16, 12, 0],
                  y: [0, 14, -10, 0],
                }
          }
          transition={{ duration: 30, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-surface-muted/90 blur-2xl sm:h-[28rem] sm:w-[28rem]"
        />
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  rotate: [0, 5, -4, 0],
                  y: [0, -10, 8, 0],
                }
          }
          transition={{ duration: 24, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute right-[8%] top-[14%] hidden h-56 w-56 rounded-full border border-border/70 lg:block"
        />
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  rotate: [0, -4, 5, 0],
                  x: [0, 10, -8, 0],
                }
          }
          transition={{ duration: 22, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute bottom-[12%] left-[7%] hidden h-40 w-40 rounded-3xl border border-brand-border/50 bg-surface-muted/35 lg:block"
        />
      </div>

      <div className="mx-auto flex w-full max-w-4xl flex-col items-center">
        {/* 1. Logo AGED — Masked Reveal 1 200 ms */}
        <div className="overflow-hidden py-1">
          <motion.div
            initial={prefersReduced ? false : { y: '110%', opacity: 0.01 }}
            animate={{ y: '0%', opacity: 1 }}
            transition={{
              duration: MOTION_DURATION.section,
              delay: 0.05,
              ease: MOTION_EASE.reveal,
            }}
          >
            <BrandLogo compact />
          </motion.div>
        </div>

        {/* 2. Titre principal ligne par ligne (1 400 ms) + 3. Question */}
        <div className="mt-8 w-full text-center sm:mt-10">
          <MaskedTextReveal
            as="h1"
            id="commencer-title"
            trigger="mount"
            delay={0.18}
            duration={MOTION_DURATION.heading}
            lineStagger={MOTION_STAGGER.lines}
            lines={['Commençons', 'ensemble.']}
            className="text-balance font-serif text-4xl font-medium tracking-tight text-text-primary sm:text-5xl lg:text-[3.5rem] lg:leading-[1.1]"
          />

          <MaskedTextReveal
            as="p"
            trigger="mount"
            delay={0.44}
            duration={MOTION_DURATION.section}
            className="mt-4 text-base font-medium text-text-secondary sm:mt-5 sm:text-lg"
          >
            Quel espace souhaitez-vous rejoindre ?
          </MaskedTextReveal>
        </div>

        {/* 4. Deux grands panneaux interactifs (clip-path 1 450 ms, stagger 160 ms) */}
        <div
          className="mt-10 grid w-full grid-cols-1 gap-5 sm:mt-12 md:grid-cols-2 md:gap-7 lg:gap-8"
          role="group"
          aria-label="Choix de votre espace AGED"
        >
          {SPACE_OPTIONS.map((option, index) => {
            const Icon = option.icon;
            const panelDelay = PANEL_BASE_DELAY + index * PANEL_STAGGER;
            const isHovered = hoveredRole === option.id;
            const isSelected = selectedRole === option.id;
            const isOtherSelected = selectedRole !== null && !isSelected;

            return (
              <motion.div
                key={option.id}
                initial={
                  prefersReduced
                    ? false
                    : { clipPath: 'inset(0% 100% 0% 0%)' }
                }
                animate={
                  prefersReduced
                    ? undefined
                    : {
                        clipPath: 'inset(0% 0% 0% 0%)',
                        transitionEnd: { clipPath: 'none' },
                      }
                }
                transition={{
                  duration: PANEL_REVEAL_DURATION,
                  delay: panelDelay,
                  ease: MOTION_EASE.reveal,
                }}
                className="flex min-w-0"
              >
                <motion.button
                  type="button"
                  onClick={() => handleSelect(option)}
                  onMouseEnter={() => setHoveredRole(option.id)}
                  onMouseLeave={() => setHoveredRole(null)}
                  onFocus={() => setHoveredRole(option.id)}
                  onBlur={() => setHoveredRole(null)}
                  aria-label={option.ariaLabel}
                  animate={
                    prefersReduced
                      ? undefined
                      : isSelected
                        ? { scale: 1.01, y: -2, opacity: 1 }
                        : isOtherSelected
                          ? { scale: 0.98, opacity: 0.35 }
                          : { scale: 1, y: 0, opacity: 1 }
                  }
                  transition={{ duration: 0.28, ease: MOTION_EASE.ui }}
                  className={`aged-focus group relative flex min-h-[240px] w-full min-w-0 cursor-pointer flex-col justify-between overflow-hidden rounded-2xl border bg-surface p-8 text-left transition-[transform,box-shadow,border-color] duration-300 ease-premium hover:-translate-y-1 hover:shadow-float motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:min-h-[290px] sm:p-10 lg:min-h-[330px] lg:p-12 ${
                    isSelected
                      ? 'border-brand shadow-float'
                      : 'border-border shadow-card hover:border-brand'
                  }`}
                >
                  {/* Bordure supérieure bleue progressive au survol / focus */}
                  <motion.span
                    aria-hidden="true"
                    initial={false}
                    animate={{
                      scaleX: isHovered || isSelected ? 1 : 0,
                      opacity: isHovered || isSelected ? 1 : 0,
                    }}
                    transition={{ duration: 0.32, ease: MOTION_EASE.reveal }}
                    className="pointer-events-none absolute inset-x-0 top-0 h-[3px] origin-left bg-brand"
                  />

                  {/* Reflet lumineux bleu très subtil au survol */}
                  <span
                    aria-hidden="true"
                    className="pointer-events-none absolute -right-12 -top-12 h-48 w-48 rounded-full bg-brand-soft/80 opacity-0 blur-2xl transition-opacity duration-300 ease-premium group-hover:opacity-100 group-focus-visible:opacity-100"
                  />

                  {/* 5. Icône animée subtilement */}
                  <div className="relative flex items-start justify-between">
                    <motion.div
                      initial={
                        prefersReduced
                          ? false
                          : { opacity: 0, scale: 0.88, y: 10 }
                      }
                      animate={{ opacity: 1, scale: 1, y: 0 }}
                      transition={{
                        duration: MOTION_DURATION.secondary,
                        delay: panelDelay + 0.34,
                        ease: MOTION_EASE.reveal,
                      }}
                    >
                      <motion.div
                        animate={
                          prefersReduced
                            ? undefined
                            : {
                                scale: isHovered || isSelected ? 1.06 : 1,
                                y: isHovered || isSelected ? -2 : 0,
                              }
                        }
                        transition={{ duration: 0.3, ease: MOTION_EASE.ui }}
                        className={`flex h-14 w-14 items-center justify-center rounded-xl border transition-colors duration-300 ease-premium sm:h-16 sm:w-16 ${
                          isHovered || isSelected
                            ? 'border-brand-border bg-brand-soft text-brand'
                            : 'border-border bg-surface-muted text-brand'
                        }`}
                      >
                        <Icon
                          className="h-7 w-7 sm:h-8 sm:w-8"
                          strokeWidth={1.65}
                          aria-hidden="true"
                        />
                      </motion.div>
                    </motion.div>
                  </div>

                  {/* Intitulé + phrase très courte + flèche */}
                  <div className="relative mt-10 flex items-end justify-between gap-4 sm:mt-12">
                    <div className="min-w-0">
                      <span className="mask-line">
                        <motion.span
                          initial={prefersReduced ? false : { y: '108%' }}
                          animate={{ y: '0%' }}
                          transition={{
                            duration: MOTION_DURATION.section,
                            delay: panelDelay + 0.22,
                            ease: MOTION_EASE.reveal,
                          }}
                          className="block font-serif text-3xl font-medium tracking-tight text-text-primary transition-colors duration-300 group-hover:text-brand sm:text-4xl"
                        >
                          {option.title}
                        </motion.span>
                      </span>

                      <motion.p
                        initial={prefersReduced ? false : { opacity: 0, y: 8 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{
                          duration: MOTION_DURATION.secondary,
                          delay: panelDelay + 0.4,
                          ease: MOTION_EASE.reveal,
                        }}
                        className="mt-2.5 text-sm text-text-secondary sm:text-base"
                      >
                        {option.subtitle}
                      </motion.p>
                    </div>

                    <motion.span
                      aria-hidden="true"
                      animate={
                        prefersReduced
                          ? undefined
                          : { x: isHovered || isSelected ? 5 : 0 }
                      }
                      transition={{ duration: 0.28, ease: MOTION_EASE.ui }}
                      className={`flex h-11 w-11 shrink-0 items-center justify-center rounded-full border transition-colors duration-300 ease-premium ${
                        isHovered || isSelected
                          ? 'border-brand bg-brand text-white'
                          : 'border-border bg-canvas text-brand'
                      }`}
                    >
                      <ArrowRight className="h-5 w-5" strokeWidth={1.85} />
                    </motion.span>
                  </div>
                </motion.button>
              </motion.div>
            );
          })}
        </div>

        {/* 6. Accès discret à la connexion (et accès démo discret) */}
        <motion.div
          initial={prefersReduced ? false : { opacity: 0, y: 10 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{
            duration: MOTION_DURATION.section,
            delay: 1.12,
            ease: MOTION_EASE.reveal,
          }}
          className="mt-10 flex flex-col items-center gap-3 text-center sm:mt-12"
        >
          <p className="text-sm text-text-secondary">
            Déjà un compte ?{' '}
            <Link
              to="/connexion"
              className="aged-focus font-medium text-interactive underline decoration-brand-border underline-offset-4 transition-colors hover:text-interactive-hover hover:decoration-interactive"
            >
              Se connecter
            </Link>
          </p>

          <p className="text-xs text-text-muted">
            Découvrir en démo :{' '}
            <button
              type="button"
              onClick={() => handleDemoAccess('parent')}
              className="aged-focus cursor-pointer font-medium text-text-secondary underline decoration-border underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive"
            >
              Parent
            </button>
            <span className="mx-2" aria-hidden="true">·</span>
            <button
              type="button"
              onClick={() => handleDemoAccess('repetiteur')}
              className="aged-focus cursor-pointer font-medium text-text-secondary underline decoration-border underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive"
            >
              Répétiteur
            </button>
          </p>
        </motion.div>
      </div>
    </motion.section>
  );
};

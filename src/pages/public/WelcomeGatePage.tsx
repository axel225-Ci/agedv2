import React, { useEffect, useRef, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { motion, useReducedMotion } from 'framer-motion';
import { ArrowRight, GraduationCap, Users, type LucideIcon } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import {
  MOTION_DURATION,
  MOTION_EASE,
  MOTION_STAGGER,
  MaskedTextReveal,
} from '@/components/MotionPrimitives';

interface RoleChoice {
  id: 'parent' | 'enseignant';
  title: string;
  subtitle: string;
  to: string;
  icon: LucideIcon;
  ariaLabel: string;
}

const ROLE_CHOICES: readonly RoleChoice[] = [
  {
    id: 'parent',
    title: 'Parent',
    subtitle: 'Trouver un répétiteur certifié',
    to: '/accueil',
    icon: Users,
    ariaLabel: 'Je suis Parent — Accéder au site AGED',
  },
  {
    id: 'enseignant',
    title: 'Enseignant',
    subtitle: 'Accéder à votre espace dédié',
    to: '/connexion?role=repetiteur',
    icon: GraduationCap,
    ariaLabel: 'Je suis Enseignant — Accéder à la connexion enseignant',
  },
];

const PANEL_REVEAL_DURATION = 1.35;
const PANEL_BASE_DELAY = 0.56;
const EXIT_TRANSITION_MS = 280;

export const WelcomeGatePage: React.FC = () => {
  const navigate = useNavigate();
  const prefersReduced = useReducedMotion();
  const [selectedId, setSelectedId] = useState<RoleChoice['id'] | null>(null);
  const [hoveredId, setHoveredId] = useState<RoleChoice['id'] | null>(null);
  const navTimeoutRef = useRef<number | null>(null);

  useEffect(() => {
    return () => {
      if (navTimeoutRef.current !== null) {
        window.clearTimeout(navTimeoutRef.current);
      }
    };
  }, []);

  const handleSelect = (choice: RoleChoice) => {
    if (selectedId) return;
    if (prefersReduced) {
      navigate(choice.to);
      return;
    }
    setSelectedId(choice.id);
    navTimeoutRef.current = window.setTimeout(() => {
      navigate(choice.to);
    }, EXIT_TRANSITION_MS);
  };

  const isExiting = selectedId !== null;

  return (
    <motion.div
      animate={
        isExiting && !prefersReduced
          ? { opacity: 0, y: -8 }
          : { opacity: 1, y: 0 }
      }
      transition={{ duration: 0.28, ease: MOTION_EASE.ui }}
      className="relative isolate flex min-h-screen w-full max-w-full flex-col justify-between overflow-x-clip bg-canvas px-4 py-8 text-text-primary sm:px-6 sm:py-10 lg:px-10 lg:py-12"
    >
      {/* Formes géométriques abstraites en arrière-plan (mouvement très lent et discret) */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 -z-10 overflow-hidden"
      >
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  x: [0, 18, -10, 0],
                  y: [0, -14, 12, 0],
                  rotate: [0, 6, -4, 0],
                }
          }
          transition={{ duration: 24, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute -left-28 -top-24 h-80 w-80 rounded-full border border-border/70 bg-surface-muted/55 sm:h-[26rem] sm:w-[26rem]"
        />
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  x: [0, -20, 12, 0],
                  y: [0, 16, -12, 0],
                  rotate: [0, -5, 4, 0],
                }
          }
          transition={{ duration: 28, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute -bottom-32 -right-24 h-96 w-96 rounded-full border border-brand-border/50 bg-brand-soft/45 sm:h-[30rem] sm:w-[30rem]"
        />
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  y: [0, -12, 10, 0],
                  x: [0, 10, -8, 0],
                }
          }
          transition={{ duration: 22, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute right-[12%] top-[18%] hidden h-44 w-44 rounded-3xl border border-border/60 bg-surface-muted/40 lg:block"
        />
      </div>

      {/* 1. Logo AGED — Masked Reveal 1 200 ms */}
      <header className="mx-auto flex w-full max-w-4xl justify-center">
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
      </header>

      {/* 2–5. Composition centrale : Titre, « Vous êtes… » et deux grands panneaux */}
      <main className="mx-auto my-auto flex w-full max-w-4xl flex-col items-center py-10 sm:py-12">
        <div className="w-full text-center">
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            delay={0.18}
            duration={MOTION_DURATION.heading}
            className="text-balance font-serif text-4xl font-medium tracking-tight text-text-primary sm:text-5xl lg:text-[3.5rem] lg:leading-[1.12]"
          >
            Bienvenue sur AGED
          </MaskedTextReveal>

          <MaskedTextReveal
            as="p"
            trigger="mount"
            delay={0.42}
            duration={MOTION_DURATION.section}
            className="mt-4 text-base font-medium tracking-wide text-text-secondary sm:mt-5 sm:text-lg"
          >
            Vous êtes…
          </MaskedTextReveal>
        </div>

        {/* Deux grands panneaux interactifs dominants */}
        <div className="mt-10 grid w-full grid-cols-1 gap-5 sm:mt-12 md:grid-cols-2 md:gap-7 lg:gap-8">
          {ROLE_CHOICES.map((choice, index) => {
            const Icon = choice.icon;
            const panelDelay = PANEL_BASE_DELAY + index * MOTION_STAGGER.lines;
            const isHovered = hoveredId === choice.id;
            const isSelected = selectedId === choice.id;
            const isOtherSelected = selectedId !== null && !isSelected;

            return (
              <motion.div
                key={choice.id}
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
                  onClick={() => handleSelect(choice)}
                  onMouseEnter={() => setHoveredId(choice.id)}
                  onMouseLeave={() => setHoveredId(null)}
                  onFocus={() => setHoveredId(choice.id)}
                  onBlur={() => setHoveredId(null)}
                  aria-label={choice.ariaLabel}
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
                  className={`aged-focus group relative flex min-h-[240px] w-full min-w-0 cursor-pointer flex-col justify-between overflow-hidden rounded-2xl border bg-surface p-8 text-left transition-[transform,box-shadow,border-color,background-color] duration-300 ease-premium hover:-translate-y-1 hover:shadow-float motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:min-h-[300px] sm:p-10 lg:min-h-[340px] lg:p-12 ${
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

                  {/* Voile discret de fond au survol */}
                  <span
                    aria-hidden="true"
                    className="pointer-events-none absolute inset-0 -z-10 bg-surface-muted/45 opacity-0 transition-opacity duration-300 ease-premium group-hover:opacity-100 group-focus-visible:opacity-100"
                  />

                  {/* En-tête du panneau : Icône animée */}
                  <div className="flex items-start justify-between">
                    <motion.div
                      initial={
                        prefersReduced
                          ? false
                          : { opacity: 0, scale: 0.88, y: 10 }
                      }
                      animate={{ opacity: 1, scale: 1, y: 0 }}
                      transition={{
                        duration: MOTION_DURATION.secondary,
                        delay: panelDelay + 0.32,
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

                  {/* Contenu central : Intitulé + phrase très courte + flèche */}
                  <div className="mt-10 flex items-end justify-between gap-4 sm:mt-12">
                    <div className="min-w-0">
                      <span className="mask-line">
                        <motion.span
                          initial={prefersReduced ? false : { y: '108%' }}
                          animate={{ y: '0%' }}
                          transition={{
                            duration: MOTION_DURATION.section,
                            delay: panelDelay + 0.2,
                            ease: MOTION_EASE.reveal,
                          }}
                          className="block font-serif text-3xl font-medium tracking-tight text-text-primary transition-colors duration-300 group-hover:text-brand sm:text-4xl"
                        >
                          {choice.title}
                        </motion.span>
                      </span>

                      <motion.p
                        initial={
                          prefersReduced ? false : { opacity: 0, y: 8 }
                        }
                        animate={{ opacity: 1, y: 0 }}
                        transition={{
                          duration: MOTION_DURATION.secondary,
                          delay: panelDelay + 0.38,
                          ease: MOTION_EASE.reveal,
                        }}
                        className="mt-2.5 text-sm text-text-secondary sm:text-base"
                      >
                        {choice.subtitle}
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
      </main>

      {/* 6. Phrase finale discrète — Apparition finale en Masked Reveal */}
      <footer className="mx-auto flex w-full max-w-4xl justify-center pt-4">
        <MaskedTextReveal
          as="p"
          trigger="mount"
          delay={1.08}
          duration={MOTION_DURATION.section}
          className="text-center text-xs font-medium tracking-wide text-text-muted sm:text-sm"
        >
          Une plateforme. Deux espaces.
        </MaskedTextReveal>
      </footer>
    </motion.div>
  );
};

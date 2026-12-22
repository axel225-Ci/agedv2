import React, { useEffect, useRef, useState } from 'react';
import { motion, useInView, useReducedMotion, type Variants } from 'framer-motion';

/**
 * AGED Masked Reveal System — Configuration centralisée
 * Aucune dépendance supplémentaire : repose sur framer-motion + CSS natif.
 */
export const MOTION_EASE = {
  /** Révélation éditoriale lente et soyeuse, zéro rebond : cubic-bezier(0.16, 1, 0.3, 1). */
  reveal: [0.16, 1, 0.3, 1] as [number, number, number, number],
  /** Micro-transitions d'interface et changements de page. */
  ui: [0.16, 1, 0.3, 1] as [number, number, number, number],
} as const;

export const MOTION_DURATION = {
  /** Titres H1 / H2 : 1 400 ms. */
  heading: 1.4,
  /** Photographies & visuels clés : 1 800 ms. */
  media: 1.8,
  /** Révélation des sections : 1 200 ms. */
  section: 1.2,
  /** Éléments secondaires : 900 ms. */
  secondary: 0.9,
  /** Interactions et transitions entre pages (200–250 ms). */
  interaction: 0.22,
} as const;

export const MOTION_STAGGER = {
  /** Décalage séquentiel entre lignes de titre : 150 ms. */
  lines: 0.15,
  /** Décalage entre éléments d'une même section (100–130 ms). */
  cards: 0.12,
} as const;

/** Déclenchement unique au défilement : fiable même sur petits écrans ou scroll rapide. */
export const MOTION_VIEWPORT = {
  once: true,
  amount: 'some' as const,
};

/** Alias rétrocompatible de la courbe UI. */
export const SMOOTH_EASE: [number, number, number, number] = MOTION_EASE.ui;

type RevealTrigger = 'mount' | 'inView';
type TextTag = 'h1' | 'h2' | 'h3' | 'p' | 'div';

interface MaskedTextRevealProps {
  as?: TextTag;
  /** Lignes éditoriales explicites (révélation séquentielle ligne par ligne, jamais par lettre). */
  lines?: readonly string[];
  /** Contenu libre (masque vertical unique sans découpage artificiel). */
  children?: React.ReactNode;
  trigger?: RevealTrigger;
  delay?: number;
  duration?: number;
  lineStagger?: number;
  id?: string;
  className?: string;
}

/**
 * Masked Reveal typographique (bas → haut) pour titres H1/H2.
 * Préserve la sémantique HTML, la sélection continue du texte et l'affichage immédiat
 * lorsque `prefers-reduced-motion` est activé.
 */
export const MaskedTextReveal: React.FC<MaskedTextRevealProps> = ({
  as: Tag = 'h2',
  lines,
  children,
  trigger = 'inView',
  delay = 0,
  duration = MOTION_DURATION.heading,
  lineStagger = MOTION_STAGGER.lines,
  id,
  className = '',
}) => {
  const prefersReduced = useReducedMotion();

  if (prefersReduced) {
    return (
      <Tag id={id} className={className}>
        {lines ? lines.join(' ') : children}
      </Tag>
    );
  }

  const motionProps = (lineDelay: number) =>
    trigger === 'mount'
      ? {
          initial: { y: '108%' },
          animate: { y: '0%' },
          transition: { duration, delay: lineDelay, ease: MOTION_EASE.reveal },
        }
      : {
          initial: { y: '108%' },
          whileInView: { y: '0%' },
          viewport: MOTION_VIEWPORT,
          transition: { duration, delay: lineDelay, ease: MOTION_EASE.reveal },
        };

  if (lines && lines.length > 0) {
    return (
      <Tag id={id} className={className}>
        {lines.map((line, idx) => (
          <span key={idx} className="mask-line">
            <motion.span className="block" {...motionProps(delay + idx * lineStagger)}>
              {line}
              {idx < lines.length - 1 ? ' ' : ''}
            </motion.span>
          </span>
        ))}
      </Tag>
    );
  }

  return (
    <Tag id={id} className={className}>
      <span className="mask-line">
        <motion.span className="block" {...motionProps(delay)}>
          {children}
        </motion.span>
      </span>
    </Tag>
  );
};

interface MaskedImageRevealProps {
  children: React.ReactNode;
  trigger?: RevealTrigger;
  delay?: number;
  duration?: number;
  /** Léger scale 1.04 → 1 simultané au dévoilement. */
  scale?: boolean;
  className?: string;
}

/**
 * Masked Reveal visuel (gauche → droite par clip-path + scale 1.04 → 1).
 * Libère la couche clip-path en fin de transition pour ménager le GPU sur mobile.
 */
export const MaskedImageReveal: React.FC<MaskedImageRevealProps> = ({
  children,
  trigger = 'inView',
  delay = 0,
  duration = MOTION_DURATION.media,
  scale = true,
  className = '',
}) => {
  const prefersReduced = useReducedMotion();

  if (prefersReduced) {
    return <div className={className}>{children}</div>;
  }

  const clipTarget = {
    clipPath: 'inset(0% 0% 0% 0%)',
    transitionEnd: { clipPath: 'none' },
  };

  const clipProps =
    trigger === 'mount'
      ? {
          initial: { clipPath: 'inset(0% 100% 0% 0%)' },
          animate: clipTarget,
        }
      : {
          initial: { clipPath: 'inset(0% 100% 0% 0%)' },
          whileInView: clipTarget,
          viewport: MOTION_VIEWPORT,
        };

  const scaleProps =
    trigger === 'mount'
      ? {
          initial: { scale: 1.04 },
          animate: { scale: 1 },
        }
      : {
          initial: { scale: 1.04 },
          whileInView: { scale: 1 },
          viewport: MOTION_VIEWPORT,
        };

  return (
    <motion.div
      {...clipProps}
      transition={{ duration, delay, ease: MOTION_EASE.reveal }}
      className={className}
    >
      {scale ? (
        <motion.div
          {...scaleProps}
          transition={{ duration, delay, ease: MOTION_EASE.reveal }}
          className="h-full w-full"
        >
          {children}
        </motion.div>
      ) : (
        children
      )}
    </motion.div>
  );
};

interface MaskedSectionRevealProps {
  children: React.ReactNode;
  trigger?: RevealTrigger;
  delay?: number;
  duration?: number;
  y?: number;
  className?: string;
}

/** Révélation progressive d'un bloc ou d'un élément secondaire (transform + opacity uniquement). */
export const MaskedSectionReveal: React.FC<MaskedSectionRevealProps> = ({
  children,
  trigger = 'inView',
  delay = 0,
  duration = MOTION_DURATION.section,
  y = 14,
  className = '',
}) => {
  const prefersReduced = useReducedMotion();

  if (prefersReduced) {
    return <div className={className}>{children}</div>;
  }

  const props =
    trigger === 'mount'
      ? {
          initial: { opacity: 0, y },
          animate: { opacity: 1, y: 0 },
        }
      : {
          initial: { opacity: 0, y },
          whileInView: { opacity: 1, y: 0 },
          viewport: MOTION_VIEWPORT,
        };

  return (
    <motion.div
      {...props}
      transition={{ duration, delay, ease: MOTION_EASE.reveal }}
      className={className}
    >
      {children}
    </motion.div>
  );
};

interface FadeInViewProps {
  children: React.ReactNode;
  delay?: number;
  duration?: number;
  y?: number;
  className?: string;
}

/** Alias conservé pour compatibilité ; utilise les tokens centralisés Masked Reveal. */
export const FadeInView: React.FC<FadeInViewProps> = ({
  children,
  delay = 0,
  duration = MOTION_DURATION.secondary,
  y = 12,
  className = '',
}) => (
  <MaskedSectionReveal delay={delay} duration={duration} y={y} className={className}>
    {children}
  </MaskedSectionReveal>
);

const staggerContainerVariants: Variants = {
  hidden: {},
  visible: {
    transition: {
      staggerChildren: MOTION_STAGGER.cards,
    },
  },
};

const staggerItemVariants: Variants = {
  hidden: { opacity: 0, y: 12 },
  visible: {
    opacity: 1,
    y: 0,
    transition: { duration: MOTION_DURATION.secondary, ease: MOTION_EASE.reveal },
  },
};

interface StaggerContainerProps {
  children: React.ReactNode;
  className?: string;
}

export const StaggerContainer: React.FC<StaggerContainerProps> = ({
  children,
  className = '',
}) => {
  const prefersReduced = useReducedMotion();
  if (prefersReduced) {
    return <div className={className}>{children}</div>;
  }
  return (
    <motion.div
      variants={staggerContainerVariants}
      initial="hidden"
      whileInView="visible"
      viewport={MOTION_VIEWPORT}
      className={className}
    >
      {children}
    </motion.div>
  );
};

interface StaggerItemProps {
  children: React.ReactNode;
  className?: string;
}

export const StaggerItem: React.FC<StaggerItemProps> = ({
  children,
  className = '',
}) => {
  const prefersReduced = useReducedMotion();
  if (prefersReduced) {
    return <div className={className}>{children}</div>;
  }
  return (
    <motion.div variants={staggerItemVariants} className={className}>
      {children}
    </motion.div>
  );
};

interface AnimatedCounterProps {
  target: number;
  prefix?: string;
  suffix?: string;
  decimals?: number;
  durationMs?: number;
  className?: string;
}

/** Compteur animé une seule fois à l'apparition ; valeur finale immédiate si reduced-motion. */
export const AnimatedCounter: React.FC<AnimatedCounterProps> = ({
  target,
  prefix = '',
  suffix = '',
  decimals = 0,
  durationMs = 1500,
  className = '',
}) => {
  const ref = useRef<HTMLSpanElement | null>(null);
  const inView = useInView(ref, { once: true, amount: 0.4 });
  const prefersReduced = useReducedMotion();
  const [value, setValue] = useState(0);

  useEffect(() => {
    if (prefersReduced) {
      setValue(target);
      return;
    }
    if (!inView) return;

    let rafId = 0;
    const startTime = performance.now();

    const tick = (now: number) => {
      const elapsed = now - startTime;
      const progress = Math.min(elapsed / durationMs, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      setValue(target * eased);
      if (progress < 1) {
        rafId = requestAnimationFrame(tick);
      } else {
        setValue(target);
      }
    };

    rafId = requestAnimationFrame(tick);
    return () => cancelAnimationFrame(rafId);
  }, [inView, prefersReduced, target, durationMs]);

  const displayed = prefersReduced ? target : inView ? value : 0;
  const formatted = new Intl.NumberFormat('fr-FR', {
    minimumFractionDigits: decimals,
    maximumFractionDigits: decimals,
  }).format(displayed);

  return (
    <span ref={ref} className={className}>
      {prefix}
      {formatted}
      {suffix}
    </span>
  );
};

interface PageTransitionProps {
  children: React.ReactNode;
  className?: string;
}

/** Transition de page courte (200 ms) : zéro délai artificiel. */
export const PageTransition: React.FC<PageTransitionProps> = ({
  children,
  className = '',
}) => {
  const prefersReduced = useReducedMotion();
  if (prefersReduced) {
    return <div className={className}>{children}</div>;
  }
  return (
    <motion.div
      initial={{ opacity: 0, y: 6 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ duration: MOTION_DURATION.interaction, ease: MOTION_EASE.ui }}
      className={className}
    >
      {children}
    </motion.div>
  );
};

/**
 * @deprecated Effet décoratif permanent retiré des pages publiques.
 * Conservé (rendu vide) pour compatibilité descendante.
 */
export const FloatingAmbientOrbs: React.FC<{ className?: string }> = () => null;

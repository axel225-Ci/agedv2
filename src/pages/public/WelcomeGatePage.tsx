import React from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { ArrowRight, GraduationCap, Users } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { SMOOTH_EASE } from '@/components/MotionPrimitives';

const focusRing =
  'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy/40 focus-visible:ring-offset-2';

const enter = (delay: number, y = 10) => ({
  initial: { opacity: 0, y },
  animate: { opacity: 1, y: 0 },
  transition: { duration: 0.6, delay, ease: SMOOTH_EASE },
});

export const WelcomeGatePage: React.FC = () => {
  return (
    <div className="flex min-h-screen w-full max-w-full flex-col justify-between overflow-x-clip bg-ivory px-4 py-8 text-navy sm:px-6 sm:py-12">
      {/* En-tête de marque */}
      <motion.header {...enter(0, 6)} className="mx-auto flex w-full max-w-5xl items-center justify-between">
        <Link to="/accueil" className={`rounded-md ${focusRing}`} aria-label="AGED — Accéder au site">
          <BrandLogo />
        </Link>
        <Link
          to="/connexion"
          className={`hidden rounded-lg px-3.5 py-2 text-sm font-medium text-navy transition-colors duration-200 hover:bg-ivory-deep sm:inline-flex ${focusRing}`}
        >
          Connexion directe
        </Link>
      </motion.header>

      {/* Zone centrale de sélection */}
      <main className="mx-auto my-auto flex w-full max-w-5xl flex-col items-center py-12 sm:py-16">
        <motion.div {...enter(0.06, 12)} className="max-w-2xl text-center">
          <p className="eyebrow text-accent-ink">Plateforme éducative encadrée · Côte d’Ivoire</p>
          <h1 className="mt-4 text-balance font-serif text-4xl font-medium leading-tight text-navy sm:text-5xl">
            Bienvenue sur AGED
          </h1>
          <p className="mt-4 text-base leading-relaxed text-ink-soft sm:text-lg">
            Sélectionnez votre profil pour découvrir notre accompagnement scolaire à domicile ou
            rejoindre directement votre espace personnel.
          </p>
        </motion.div>

        <div className="mt-12 grid w-full gap-6 md:grid-cols-2 lg:gap-8">
          {/* Panneau 1 : Espace Familles -> Découverte de la plateforme */}
          <motion.article
            {...enter(0.14, 12)}
            className="relative flex min-w-0 flex-col justify-between overflow-hidden rounded-xl border border-line bg-white p-7 transition duration-300 ease-premium hover:-translate-y-0.5 hover:border-line-strong hover:shadow-card motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-9"
          >
            <span aria-hidden="true" className="pointer-events-none absolute inset-x-0 top-0 h-1 bg-navy" />
            <div>
              <div className="flex items-center justify-between gap-4">
                <span className="eyebrow text-navy-soft">Parents &amp; Élèves</span>
                <Users className="h-5 w-5 text-navy-soft" strokeWidth={1.6} aria-hidden="true" />
              </div>

              <h2 className="mt-5 font-serif text-2xl font-medium text-navy sm:text-3xl">
                Espace Familles
              </h2>
              <p className="mt-3 text-sm leading-relaxed text-ink-soft sm:text-base">
                Découvrez les programmes scolaires AGED, consultez les profils de nos répétiteurs
                vérifiés à Abidjan (CV, diplômes et CNI contrôlés) et planifiez un accompagnement
                encadré.
              </p>

              <ul className="mt-6 space-y-2 border-t border-line pt-5 text-sm text-ink-soft">
                <li className="flex items-center gap-2.5">
                  <span className="h-1.5 w-1.5 shrink-0 rounded-full bg-navy" aria-hidden="true" />
                  <span>Recherche par matière, commune et niveau scolaire</span>
                </li>
                <li className="flex items-center gap-2.5">
                  <span className="h-1.5 w-1.5 shrink-0 rounded-full bg-navy" aria-hidden="true" />
                  <span>Paiements sécurisés centralisés et suivi pédagogique continu</span>
                </li>
              </ul>
            </div>

            <div className="mt-8 border-t border-line pt-6">
              <Link
                to="/accueil"
                className={`inline-flex w-full items-center justify-center gap-2 rounded-lg bg-navy px-5 py-3.5 text-sm font-medium text-white transition duration-150 hover:bg-navy-deep active:scale-98 ${focusRing}`}
              >
                Découvrir le site AGED
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
              </Link>
              <p className="mt-3.5 text-center text-xs text-ink-faint">
                Déjà parent inscrit ?{' '}
                <Link
                  to="/connexion"
                  className={`font-medium text-navy underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-navy ${focusRing}`}
                >
                  Se connecter à mon espace parent
                </Link>
              </p>
            </div>
          </motion.article>

          {/* Panneau 2 : Espace Répétiteurs -> Connexion espace personnel */}
          <motion.article
            {...enter(0.22, 12)}
            className="relative flex min-w-0 flex-col justify-between overflow-hidden rounded-xl border border-line bg-white p-7 transition duration-300 ease-premium hover:-translate-y-0.5 hover:border-line-strong hover:shadow-card motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:p-9"
          >
            <span aria-hidden="true" className="pointer-events-none absolute inset-x-0 top-0 h-1 bg-accent" />
            <div>
              <div className="flex items-center justify-between gap-4">
                <span className="eyebrow text-accent-ink">Corps Enseignant</span>
                <GraduationCap className="h-5 w-5 text-accent-ink" strokeWidth={1.6} aria-hidden="true" />
              </div>

              <h2 className="mt-5 font-serif text-2xl font-medium text-navy sm:text-3xl">
                Espace Répétiteurs
              </h2>
              <p className="mt-3 text-sm leading-relaxed text-ink-soft sm:text-base">
                Accédez directement à votre espace personnel enseignant pour suivre vos élèves,
                actualiser vos disponibilités, déclarer vos séances effectuées et consulter vos
                revenus.
              </p>

              <ul className="mt-6 space-y-2 border-t border-line pt-5 text-sm text-ink-soft">
                <li className="flex items-center gap-2.5">
                  <span className="h-1.5 w-1.5 shrink-0 rounded-full bg-accent" aria-hidden="true" />
                  <span>Gestion du planning, des élèves et des séances réalisées</span>
                </li>
                <li className="flex items-center gap-2.5">
                  <span className="h-1.5 w-1.5 shrink-0 rounded-full bg-accent" aria-hidden="true" />
                  <span>Versements ponctuels garantis par AGED via Mobile Money</span>
                </li>
              </ul>
            </div>

            <div className="mt-8 border-t border-line pt-6">
              <Link
                to="/connexion?role=repetiteur"
                className={`inline-flex w-full items-center justify-center gap-2 rounded-lg border border-navy bg-white px-5 py-3.5 text-sm font-medium text-navy transition duration-150 hover:bg-navy hover:text-white active:scale-98 ${focusRing}`}
              >
                Connexion Espace Répétiteur
                <ArrowRight className="h-4 w-4" aria-hidden="true" />
              </Link>
              <p className="mt-3.5 text-center text-xs text-ink-faint">
                Nouveau répétiteur ?{' '}
                <Link
                  to="/inscription?role=repetiteur"
                  className={`font-medium text-navy underline decoration-line-strong underline-offset-4 transition-colors hover:decoration-navy ${focusRing}`}
                >
                  Déposer une candidature
                </Link>
              </p>
            </div>
          </motion.article>
        </div>
      </main>

      {/* Pied de page discret */}
      <motion.footer
        {...enter(0.3, 0)}
        className="mx-auto flex w-full max-w-5xl flex-col items-center justify-between gap-2 border-t border-line pt-6 text-xs text-ink-faint sm:flex-row"
      >
        <p>© {new Date().getFullYear()} AGED — Excellence Académique à Domicile · Côte d’Ivoire</p>
        <p>Wave · Orange Money · MTN MoMo</p>
      </motion.footer>
    </div>
  );
};

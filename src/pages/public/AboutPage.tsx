import React from 'react';
import { Link } from 'react-router-dom';
import { ShieldCheck, ArrowRight } from 'lucide-react';
import { MaskedSectionReveal, MaskedTextReveal } from '@/components/MotionPrimitives';

const VALUES = [
  {
    title: 'Professionnalisme',
    desc: 'Processus de recrutement strict avec vérification des diplômes, CNI et entretien pédagogique.',
  },
  {
    title: 'Transparence',
    desc: 'Tarifs affichés en FCFA, paiements centralisés avec reçus officiels et suivi d’heures clair.',
  },
  {
    title: 'Ponctualité & Confiance',
    desc: 'Engagement contractuel sur les horaires et médiation active d’AGED en cas d’imprévu.',
  },
  {
    title: 'Excellence',
    desc: 'Accompagnement personnalisé centré sur la progression mesurable des notes et la réussite aux examens.',
  },
] as const;

export const AboutPage: React.FC = () => {
  return (
    <div className="bg-surface-muted py-12 sm:py-16 lg:py-20">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            className="text-balance font-serif text-3xl font-medium leading-tight text-text-primary sm:text-4xl lg:text-5xl"
          >
            Professionnaliser le soutien scolaire à domicile en Côte d’Ivoire
          </MaskedTextReveal>
          <MaskedSectionReveal trigger="mount" delay={0.18} y={10}>
            <p className="mt-5 text-base leading-relaxed text-text-secondary sm:text-lg">
              Fondée à Abidjan par des enseignants et cadres éducatifs ivoiriens, AGED (Excellence
              Académique à Domicile) est née d’un constat simple : trouver un répétiteur fiable,
              compétent et ponctuel ne devrait jamais relever du hasard ou de discussions informelles
              sur WhatsApp.
            </p>
          </MaskedSectionReveal>
        </div>

        {/* Mission & Vision — cartes harmonisées */}
        <div className="mt-12 grid gap-6 md:grid-cols-2 lg:gap-8">
          <MaskedSectionReveal trigger="mount" delay={0.22} y={12} className="flex min-w-0">
            <article className="flex w-full min-w-0 flex-col rounded-xl border border-border bg-surface p-7 shadow-card sm:p-9">
              <h2 className="font-serif text-2xl font-medium text-text-primary">Notre Mission</h2>
              <p className="mt-4 flex-1 text-sm leading-relaxed text-text-secondary sm:text-base">
                Offrir à chaque famille ivoirienne un accès transparent à des répétiteurs rigoureusement
                sélectionnés, tout en garantissant un cadre contractuel, financier et pédagogique
                irréprochable du primaire jusqu’au Baccalauréat.
              </p>
            </article>
          </MaskedSectionReveal>

          <MaskedSectionReveal trigger="mount" delay={0.32} y={12} className="flex min-w-0">
            <article className="flex w-full min-w-0 flex-col rounded-xl border border-border bg-surface p-7 shadow-card sm:p-9">
              <h2 className="font-serif text-2xl font-medium text-text-primary">Notre Vision</h2>
              <p className="mt-4 flex-1 text-sm leading-relaxed text-text-secondary sm:text-base">
                Devenir le tiers de confiance éducatif de référence en Afrique de l’Ouest, où la réussite
                scolaire des élèves s’appuie sur la valorisation des meilleurs professeurs et sur une
                plateforme digitale simple et accessible.
              </p>
            </article>
          </MaskedSectionReveal>
        </div>

        {/* Valeurs fondamentales — séparées uniquement par des traits */}
        <div className="mt-16 lg:mt-20">
          <MaskedTextReveal as="h2" className="font-serif text-2xl font-medium text-text-primary sm:text-3xl">
            Nos valeurs fondamentales
          </MaskedTextReveal>
          <div className="mt-8 grid border-t border-border sm:grid-cols-2 lg:grid-cols-4">
            {VALUES.map((val, idx) => (
              <div
                key={val.title}
                className={`border-b border-border py-7 sm:px-6 lg:border-b-0 lg:py-8 ${
                  [
                    'sm:pl-0 lg:pl-0',
                    'sm:border-l',
                    'sm:pl-0 lg:border-l lg:pl-6',
                    'sm:border-l lg:border-l',
                  ][idx] ?? ''
                }`}
              >
                <h3 className="font-serif text-lg font-medium text-text-primary">{val.title}</h3>
                <p className="mt-2.5 text-sm leading-relaxed text-text-secondary">{val.desc}</p>
              </div>
            ))}
          </div>
        </div>

        <MaskedSectionReveal className="mt-16">
          <div className="flex flex-col items-start justify-between gap-4 rounded-xl border border-brand-border bg-brand-soft p-7 sm:flex-row sm:items-center sm:p-8">
            <div className="flex items-start gap-3">
              <ShieldCheck className="mt-0.5 h-6 w-6 shrink-0 text-interactive" aria-hidden="true" />
              <div>
                <h3 className="text-base font-semibold text-text-primary">
                  Prêt à offrir un suivi structuré à votre enfant ?
                </h3>
                <p className="mt-1 text-sm text-text-secondary">
                  Parcourez nos répétiteurs certifiés ou contactez notre direction pédagogique.
                </p>
              </div>
            </div>
            <Link
              to="/choisir-profil"
              className="aged-focus btn-primary inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-5 py-3 text-sm font-medium"
            >
              Contacter notre équipe
              <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </Link>
          </div>
        </MaskedSectionReveal>
      </div>
    </div>
  );
};

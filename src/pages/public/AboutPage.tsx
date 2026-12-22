import React from 'react';
import { Link } from 'react-router-dom';
import { ShieldCheck, Award, Users, Compass, ArrowRight } from 'lucide-react';
import { EQUIPE_AGED } from '@/constants';
import { MaskedTextReveal } from '@/components/MotionPrimitives';

export const AboutPage: React.FC = () => {
  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <p className="text-xs font-semibold text-interactive">À propos d’AGED</p>
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            className="mt-2 text-balance font-['Poppins'] text-3xl font-extrabold text-text-primary sm:text-4xl"
          >
            Professionnaliser le soutien scolaire à domicile en Côte d’Ivoire
          </MaskedTextReveal>
          <p className="mt-4 text-base leading-relaxed text-text-secondary">
            Fondée à Abidjan par des enseignants et cadres éducatifs ivoiriens, AGED (Excellence
            Académique à Domicile) est née d’un constat simple : trouver un répétiteur fiable,
            compétent et ponctuel ne devrait jamais relever du hasard ou de discussions informelles
            sur WhatsApp.
          </p>
        </div>

        {/* Mission & Vision */}
        <div className="mt-12 grid gap-6 md:grid-cols-2">
          <div className="rounded-2xl border border-border bg-white p-7">
            <div className="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-soft text-interactive">
              <Compass className="h-5 w-5" />
            </div>
            <h2 className="mt-4 font-['Poppins'] text-xl font-bold text-text-primary">Notre Mission</h2>
            <p className="mt-3 text-sm leading-relaxed text-text-secondary">
              Offrir à chaque famille ivoirienne un accès transparent à des répétiteurs rigoureusement
              sélectionnés, tout en garantissant un cadre contractuel, financier et pédagogique
              irréprochable du primaire jusqu’au Baccalauréat.
            </p>
          </div>

          <div className="rounded-2xl border border-border bg-white p-7">
            <div className="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-soft text-interactive">
              <Award className="h-5 w-5" />
            </div>
            <h2 className="mt-4 font-['Poppins'] text-xl font-bold text-text-primary">Notre Vision</h2>
            <p className="mt-3 text-sm leading-relaxed text-text-secondary">
              Devenir le tiers de confiance éducatif de référence en Afrique de l’Ouest, où la réussite
              scolaire des élèves s’appuie sur la valorisation des meilleurs professeurs et sur une
              plateforme digitale simple et accessible.
            </p>
          </div>
        </div>

        {/* Values */}
        <div className="mt-14">
          <MaskedTextReveal as="h2" className="font-['Poppins'] text-2xl font-bold text-text-primary">
            Nos valeurs fondamentales
          </MaskedTextReveal>
          <div className="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            {[
              { title: 'Professionnalisme', desc: 'Processus de recrutement strict avec vérification des diplômes, CNI et entretien pédagogique.' },
              { title: 'Transparence', desc: 'Tarifs affichés en FCFA, paiements centralisés avec reçus officiels et suivi d’heures clair.' },
              { title: 'Ponctualité & Confiance', desc: 'Engagement contractuel sur les horaires et médiation active d’AGED en cas d’imprévu.' },
              { title: 'Excellence', desc: 'Accompagnement personnalisé centré sur la progression mesurable des notes et la réussite aux examens.' },
            ].map((val) => (
              <div key={val.title} className="rounded-2xl border border-border bg-white p-5">
                <h3 className="text-base font-bold text-text-primary">{val.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-text-secondary">{val.desc}</p>
              </div>
            ))}
          </div>
        </div>

        {/* Team */}
        <div className="mt-14">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
              <p className="text-xs font-semibold text-interactive">Gouvernance & Pédagogie</p>
              <MaskedTextReveal as="h2" className="mt-1 font-['Poppins'] text-2xl font-bold text-text-primary">
            L’équipe dirigeante AGED
          </MaskedTextReveal>
            </div>
            <span className="inline-flex items-center gap-1.5 text-xs text-text-muted">
              <Users className="h-4 w-4 text-interactive" />
              Siège social : Cocody Deux-Plateaux, Abidjan
            </span>
          </div>

          <div className="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {EQUIPE_AGED.map((member) => (
              <div key={member.name} className="rounded-2xl border border-border bg-white p-6">
                <div className="flex h-14 w-14 items-center justify-center rounded-xl bg-interactive font-['Poppins'] text-lg font-bold text-white">
                  {member.initials}
                </div>
                <h3 className="mt-4 text-base font-bold text-text-primary">{member.name}</h3>
                <p className="mt-0.5 text-xs font-semibold text-interactive">{member.role}</p>
                <p className="mt-3 text-sm leading-relaxed text-text-secondary">{member.bio}</p>
              </div>
            ))}
          </div>
        </div>

        <div className="mt-14 flex flex-col items-start justify-between gap-4 rounded-2xl border border-brand-border bg-brand-soft p-7 sm:flex-row sm:items-center">
          <div className="flex items-start gap-3">
            <ShieldCheck className="mt-0.5 h-6 w-6 text-interactive shrink-0" />
            <div>
              <h3 className="text-base font-bold text-text-primary">Prêt à offrir un suivi structuré à votre enfant ?</h3>
              <p className="mt-1 text-sm text-text-secondary">
                Parcourez nos répétiteurs certifiés ou contactez notre direction pédagogique.
              </p>
            </div>
          </div>
          <Link
            to="/repetiteurs"
            className="inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-3 text-sm font-semibold text-white hover:bg-interactive-hover whitespace-nowrap"
          >
            Trouver un répétiteur
            <ArrowRight className="h-4 w-4" />
          </Link>
        </div>
      </div>
    </div>
  );
};

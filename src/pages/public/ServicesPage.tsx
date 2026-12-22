import React from 'react';
import { Link } from 'react-router-dom';
import { Check, ArrowRight, BookOpen, ShieldCheck } from 'lucide-react';
import { SERVICES_AGED } from '@/constants';
import { MaskedTextReveal } from '@/components/MotionPrimitives';

export const ServicesPage: React.FC = () => {
  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <p className="text-xs font-semibold text-interactive">Nos services pédagogiques</p>
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            className="mt-2 text-balance font-['Poppins'] text-3xl font-extrabold text-text-primary sm:text-4xl"
          >
            Un accompagnement sur-mesure du CP1 jusqu’aux examens nationaux
          </MaskedTextReveal>
          <p className="mt-4 text-base leading-relaxed text-text-secondary">
            Toutes nos formules respectent le programme officiel du Ministère de l’Éducation Nationale
            de Côte d’Ivoire et bénéficient de la garantie qualité AGED.
          </p>
        </div>

        <div className="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {SERVICES_AGED.map((service) => (
            <article
              key={service.id}
              className="flex flex-col justify-between rounded-2xl border border-border bg-white p-6 transition-all hover:border-interactive/35 hover:shadow-md"
            >
              <div>
                <div className="flex items-center justify-between text-xs text-text-muted">
                  <span className="font-semibold text-interactive">{service.level}</span>
                  <span className="font-medium text-text-secondary tabular-nums">{service.rate}</span>
                </div>
                <h2 className="mt-3 font-['Poppins'] text-lg font-bold text-text-primary">
                  {service.title}
                </h2>
                <p className="mt-2 text-sm leading-relaxed text-text-secondary">{service.summary}</p>

                <ul className="mt-5 space-y-2.5 border-t border-border pt-4 text-sm text-text-secondary">
                  {service.points.map((pt) => (
                    <li key={pt} className="flex items-start gap-2">
                      <Check className="mt-0.5 h-4 w-4 text-success shrink-0" aria-hidden="true" />
                      <span>{pt}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="mt-6 pt-2">
                <Link
                  to="/repetiteurs"
                  className="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-border bg-surface-muted px-4 py-2.5 text-sm font-semibold text-text-primary hover:border-interactive hover:bg-interactive hover:text-white transition-colors"
                >
                  <BookOpen className="h-4 w-4" aria-hidden="true" />
                  Trouver un répétiteur pour ce programme
                </Link>
              </div>
            </article>
          ))}
        </div>

        <div className="mt-12 rounded-2xl border border-border bg-white p-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
          <div className="flex items-start gap-3">
            <ShieldCheck className="mt-0.5 h-6 w-6 text-brand shrink-0" />
            <div>
              <h3 className="text-base font-bold text-text-primary">
                Besoin d’un programme multi-matières ou d’un stage intensif de vacances ?
              </h3>
              <p className="mt-1 text-sm text-text-secondary">
                Consultez nos forfaits transparents en FCFA ou demandez un planning personnalisé.
              </p>
            </div>
          </div>
          <Link
            to="/tarifs"
            className="inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-3 text-sm font-semibold text-white hover:bg-interactive-hover whitespace-nowrap"
          >
            Consulter les tarifs
            <ArrowRight className="h-4 w-4" />
          </Link>
        </div>
      </div>
    </div>
  );
};

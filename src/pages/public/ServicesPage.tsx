import React from 'react';
import { Link } from 'react-router-dom';
import { Check, ArrowRight, BookOpen, ShieldCheck } from 'lucide-react';
import { SERVICES_AGED } from '@/constants';
import {
  MaskedSectionReveal,
  MaskedTextReveal,
  StaggerContainer,
  StaggerItem,
} from '@/components/MotionPrimitives';

export const ServicesPage: React.FC = () => {
  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            lines={['Un accompagnement sur-mesure', 'du CP1 jusqu’aux examens nationaux']}
            className="text-balance font-serif text-3xl font-medium leading-tight text-text-primary sm:text-4xl lg:text-5xl"
          />
          <MaskedSectionReveal trigger="mount" delay={0.22} y={10}>
            <p className="mt-4 text-base leading-relaxed text-text-secondary">
              Toutes nos formules respectent le programme officiel du Ministère de l’Éducation Nationale
              de Côte d’Ivoire et bénéficient de la garantie qualité AGED.
            </p>
          </MaskedSectionReveal>
        </div>

        <StaggerContainer className="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {SERVICES_AGED.map((service) => (
            <StaggerItem key={service.id} className="flex min-w-0">
              <article className="flex w-full min-w-0 flex-col justify-between rounded-2xl border border-border bg-surface p-6 transition-all duration-300 ease-premium hover:-translate-y-0.5 hover:border-interactive/35 hover:shadow-card motion-reduce:transition-none motion-reduce:hover:translate-y-0">
                <div>
                  <div className="flex items-center text-xs text-text-muted">
                    <span className="font-semibold text-interactive">{service.level}</span>
                  </div>
                  <MaskedTextReveal
                    as="h2"
                    className="mt-3 font-serif text-xl font-medium text-text-primary"
                  >
                    {service.title}
                  </MaskedTextReveal>
                  <p className="mt-2 text-sm leading-relaxed text-text-secondary">{service.summary}</p>

                  <ul className="mt-5 space-y-2.5 border-t border-border pt-4 text-sm text-text-secondary">
                    {service.points.map((pt) => (
                      <li key={pt} className="flex items-start gap-2">
                        <Check className="mt-0.5 h-4 w-4 shrink-0 text-success" aria-hidden="true" />
                        <span>{pt}</span>
                      </li>
                    ))}
                  </ul>
                </div>

                <div className="mt-6 pt-2">
                  <Link
                    to="/contact"
                    className="aged-focus inline-flex w-full items-center justify-center gap-2 rounded-xl border border-border bg-surface-muted px-4 py-2.5 text-sm font-semibold text-text-primary transition-colors hover:border-interactive hover:bg-interactive hover:text-white"
                  >
                    <BookOpen className="h-4 w-4" aria-hidden="true" />
                    Demander un accompagnement
                  </Link>
                </div>
              </article>
            </StaggerItem>
          ))}
        </StaggerContainer>

        <MaskedSectionReveal delay={0.12} y={14} className="mt-12">
          <div className="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-surface p-7 sm:flex-row sm:items-center">
            <div className="flex items-start gap-3">
              <ShieldCheck className="mt-0.5 h-6 w-6 shrink-0 text-brand" aria-hidden="true" />
              <div>
                <h3 className="text-base font-semibold text-text-primary">
                  Besoin d’un programme multi-matières ou d’un stage intensif de vacances ?
                </h3>
                <p className="mt-1 text-sm text-text-secondary">
                  Consultez nos forfaits transparents en FCFA ou demandez un planning personnalisé.
                </p>
              </div>
            </div>
            <Link
              to="/choisir-profil"
              className="aged-focus btn-primary inline-flex items-center gap-2 whitespace-nowrap rounded-xl px-5 py-3 text-sm font-semibold"
            >
              Nous contacter
              <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </Link>
          </div>
        </MaskedSectionReveal>
      </div>
    </div>
  );
};

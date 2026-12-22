import React, { useState } from 'react';
import { Link } from 'react-router-dom';
import { Check, Lock, ShieldCheck, ArrowRight, Calculator } from 'lucide-react';
import { MOYENS_PAIEMENT, TARIFS_FORFAITS, formatFCFA } from '@/constants';
import { MaskedTextReveal } from '@/components/MotionPrimitives';

export const PricingPage: React.FC = () => {
  const [simCycle, setSimCycle] = useState<'primaire' | 'college' | 'lycee'>('college');
  const [simHoursPerWeek, setSimHoursPerWeek] = useState<number>(6);
  const [simWeeks, setSimWeeks] = useState<number>(4);

  const hourlyByCycle = simCycle === 'primaire' ? 3500 : simCycle === 'college' ? 4500 : 5000;
  const totalHours = simHoursPerWeek * simWeeks;
  const estimatedCost = hourlyByCycle * totalHours;

  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-3xl">
          <p className="text-xs font-semibold text-interactive">Tarifs transparents en FCFA</p>
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            className="mt-2 text-balance font-['Poppins'] text-3xl font-extrabold text-text-primary sm:text-4xl"
          >
            Des forfaits clairs, sans frais cachés ni paiement informel
          </MaskedTextReveal>
          <p className="mt-4 text-base leading-relaxed text-text-secondary">
            Tous les règlements sont centralisés auprès d’AGED via Wave, Orange Money ou MTN MoMo.
            Vous recevez automatiquement une facture officielle et un reçu téléchargeable.
          </p>
        </div>

        {/* 3 Plan Cards */}
        <div className="mt-10 grid gap-6 lg:grid-cols-3">
          {TARIFS_FORFAITS.map((plan) => (
            <div
              key={plan.id}
              className={`flex flex-col justify-between rounded-2xl border p-7 ${
                plan.highlighted
                  ? 'border-interactive bg-white shadow-card'
                  : 'border-border bg-white'
              }`}
            >
              <div>
                <div className="flex items-center justify-between">
                  <h2 className="font-['Poppins'] text-xl font-bold text-text-primary">{plan.name}</h2>
                  {plan.highlighted && (
                    <span className="rounded-md bg-brand-soft px-2.5 py-1 text-xs font-semibold text-interactive">
                      Le plus choisi
                    </span>
                  )}
                </div>
                <p className="mt-1.5 text-sm text-text-secondary">{plan.audience}</p>

                <div className="mt-6 border-y border-border py-5">
                  <p className="font-['Poppins'] text-2xl font-extrabold text-text-primary tabular-nums">
                    {plan.priceRange}
                  </p>
                  <p className="text-xs font-medium text-text-muted">
                    {plan.unit} · {plan.billingNote}
                  </p>
                </div>

                <ul className="mt-6 space-y-3 text-sm text-text-secondary">
                  {plan.features.map((feat) => (
                    <li key={feat} className="flex items-start gap-2.5">
                      <Check className="mt-0.5 h-4 w-4 text-success shrink-0" aria-hidden="true" />
                      <span>{feat}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <Link
                to="/repetiteurs"
                className={`mt-8 inline-flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold transition-colors ${
                  plan.highlighted
                    ? 'bg-interactive text-white hover:bg-interactive-hover'
                    : 'border border-border-strong bg-white text-text-primary hover:bg-surface-muted'
                }`}
              >
                Choisir un répétiteur
                <ArrowRight className="h-4 w-4" />
              </Link>
            </div>
          ))}
        </div>

        {/* Interactive Budget Estimator */}
        <div className="mt-12 rounded-2xl border border-border bg-white p-7">
          <div className="flex items-center gap-2.5">
            <Calculator className="h-5 w-5 text-interactive" />
            <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
              Simulateur de budget scolaire (FCFA)
            </h2>
          </div>

          <div className="mt-6 grid gap-6 lg:grid-cols-12">
            <div className="grid gap-5 sm:grid-cols-3 lg:col-span-8">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Cycle de l’élève</label>
                <select
                  value={simCycle}
                  onChange={(e) => setSimCycle(e.target.value as 'primaire' | 'college' | 'lycee')}
                  className="mt-2 w-full rounded-xl border border-border-strong bg-white px-3 py-2.5 text-sm"
                >
                  <option value="primaire">Primaire (3 500 FCFA/h)</option>
                  <option value="college">Collège (4 500 FCFA/h)</option>
                  <option value="lycee">Lycée / BAC (5 000 FCFA/h)</option>
                </select>
              </div>

              <div>
                <label className="block text-xs font-semibold text-text-secondary">
                  Volume hebdomadaire : <strong className="tabular-nums">{simHoursPerWeek}h / sem.</strong>
                </label>
                <input
                  type="range"
                  min={2}
                  max={12}
                  step={2}
                  value={simHoursPerWeek}
                  onChange={(e) => setSimHoursPerWeek(Number(e.target.value))}
                  className="mt-3 w-full accent-interactive"
                />
                <div className="flex justify-between text-[11px] text-text-muted tabular-nums">
                  <span>2h</span>
                  <span>6h</span>
                  <span>12h</span>
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-text-secondary">Durée du suivi</label>
                <select
                  value={simWeeks}
                  onChange={(e) => setSimWeeks(Number(e.target.value))}
                  className="mt-2 w-full rounded-xl border border-border-strong bg-white px-3 py-2.5 text-sm"
                >
                  <option value={1}>1 semaine (découverte)</option>
                  <option value={4}>1 mois (4 semaines)</option>
                  <option value={12}>1 trimestre (12 semaines)</option>
                </select>
              </div>
            </div>

            <div className="flex flex-col justify-between rounded-xl border border-border bg-surface-muted p-5 text-text-primary lg:col-span-4">
              <div>
                <p className="text-xs font-medium text-text-secondary">
                  Estimation pour {totalHours} heures encadrées
                </p>
                <p className="mt-1 font-serif text-3xl font-medium text-text-primary tabular-nums">
                  {formatFCFA(estimatedCost)}
                </p>
                <p className="mt-1 text-xs text-text-muted">
                  Possibilité de paiement en 2 tranches avec accord AGED.
                </p>
              </div>
              <Link
                to="/repetiteurs"
                className="aged-focus btn-primary mt-4 inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-xs font-semibold"
              >
                Réserver avec ce budget
                <ArrowRight className="h-3.5 w-3.5" />
              </Link>
            </div>
          </div>
        </div>

        {/* Centralized Payment Explanation */}
        <div className="mt-12 rounded-2xl border border-border bg-white p-7">
          <div className="flex items-start gap-3">
            <Lock className="mt-1 h-5 w-5 text-success shrink-0" />
            <div>
              <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                Paiement 100 % centralisé auprès d’AGED
              </h2>
              <p className="mt-1 text-sm text-text-secondary">
                Conformément à la charte AGED, aucun règlement ne doit être remis directement en
                espèces au répétiteur. Vous réglez uniquement via nos canaux mobiles officiels :
              </p>
            </div>
          </div>

          <div className="mt-6 grid gap-4 md:grid-cols-3">
            {MOYENS_PAIEMENT.map((pm) => (
              <div
                key={pm.id}
                className="rounded-xl border border-border p-4"
                style={{ backgroundColor: pm.bgSoft }}
              >
                <p className="text-sm font-bold text-text-primary">{pm.label}</p>
                <p className="mt-1 text-xs leading-relaxed text-text-secondary">{pm.instructions}</p>
              </div>
            ))}
          </div>

          <p className="mt-5 flex items-center gap-2 text-xs text-text-muted">
            <ShieldCheck className="h-4 w-4 text-interactive shrink-0" />
            Chaque transaction génère un reçu horodaté et une facture PDF dans votre Espace Parent.
          </p>
        </div>
      </div>
    </div>
  );
};

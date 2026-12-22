import React, { useState } from 'react';
import { Phone, Mail, MapPin, MessageCircle, Send, CheckCircle2, Clock } from 'lucide-react';
import { useAppData } from '@/context/AppDataContext';
import {
  MaskedImageReveal,
  MaskedSectionReveal,
  MaskedTextReveal,
} from '@/components/MotionPrimitives';

export const ContactPage: React.FC = () => {
  const { siteSettings, showToast } = useAppData();
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [subject, setSubject] = useState('Demande de renseignements pour un élève');
  const [message, setMessage] = useState('');
  const [submitted, setSubmitted] = useState(false);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!name.trim() || !email.trim() || !message.trim()) return;
    setSubmitted(true);
    showToast(
      'Message envoyé à AGED',
      'Un conseiller pédagogique vous répondra dans les plus brefs délais.'
    );
  };

  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="max-w-2xl">
          <MaskedTextReveal
            as="h1"
            trigger="mount"
            lines={['Échangez directement avec', 'l’équipe AGED à Abidjan']}
            className="text-balance font-serif text-3xl font-medium leading-tight text-text-primary sm:text-4xl lg:text-5xl"
          />
          <MaskedSectionReveal trigger="mount" delay={0.22} y={10}>
            <p className="mt-3 text-sm leading-relaxed text-text-secondary sm:text-base">
              Une question sur nos forfaits, le choix d’un répétiteur ou le suivi de votre enfant ?
              Nous sommes joignables par téléphone, WhatsApp ou formulaire.
            </p>
          </MaskedSectionReveal>
        </div>

        <div className="mt-10 grid gap-8 lg:grid-cols-12">
          {/* Contact Form */}
          <MaskedSectionReveal
            trigger="mount"
            delay={0.24}
            y={14}
            className="rounded-2xl border border-border bg-surface p-7 lg:col-span-7"
          >
            {submitted ? (
              <div className="py-10 text-center">
                <div className="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-success-soft text-success">
                  <CheckCircle2 className="h-7 w-7" aria-hidden="true" />
                </div>
                <h2 className="mt-4 font-serif text-2xl font-medium text-text-primary">
                  Merci {name}, votre message a bien été reçu !
                </h2>
                <p className="mx-auto mt-2 max-w-md text-sm text-text-secondary">
                  La cellule d’accompagnement AGED vous recontactera sous 2 heures ouvrées au{' '}
                  <strong>{phone || email}</strong>.
                </p>
                <button
                  type="button"
                  onClick={() => {
                    setSubmitted(false);
                    setName('');
                    setEmail('');
                    setPhone('');
                    setMessage('');
                  }}
                  className="aged-focus mt-6 rounded-xl border border-border px-5 py-2.5 text-sm font-semibold text-text-primary hover:bg-surface-muted"
                >
                  Envoyer un autre message
                </button>
              </div>
            ) : (
              <form onSubmit={handleSubmit} className="space-y-4">
                <MaskedTextReveal
                  as="h2"
                  trigger="mount"
                  delay={0.3}
                  className="font-serif text-xl font-medium text-text-primary"
                >
                  Envoyer un message à AGED
                </MaskedTextReveal>
                <div className="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Nom complet *</label>
                    <input
                      type="text"
                      required
                      value={name}
                      onChange={(e) => setName(e.target.value)}
                      placeholder="Ex: Mme Aminata Ouattara"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Téléphone (CI)</label>
                    <input
                      type="tel"
                      value={phone}
                      onChange={(e) => setPhone(e.target.value)}
                      placeholder="+225 07 XX XX XX XX"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Email *</label>
                    <input
                      type="email"
                      required
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      placeholder="votre@email.ci"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Objet</label>
                    <select
                      value={subject}
                      onChange={(e) => setSubject(e.target.value)}
                      className="mt-1.5 w-full rounded-xl border border-border-strong bg-surface px-3.5 py-2.5 text-sm"
                    >
                      <option>Demande de renseignements pour un élève</option>
                      <option>Devenir répétiteur certifié AGED</option>
                      <option>Question sur un paiement (Wave / Orange / MTN)</option>
                      <option>Partenariat établissement scolaire</option>
                    </select>
                  </div>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Votre message *</label>
                  <textarea
                    required
                    rows={5}
                    value={message}
                    onChange={(e) => setMessage(e.target.value)}
                    placeholder="Indiquez la classe de votre enfant, la commune d’Abidjan et les matières souhaitées..."
                    className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                  />
                </div>

                <button
                  type="submit"
                  className="aged-focus btn-primary inline-flex items-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold"
                >
                  <Send className="h-4 w-4" aria-hidden="true" />
                  Envoyer le message
                </button>
              </form>
            )}
          </MaskedSectionReveal>

          {/* Direct Channels + Abidjan Map */}
          <div className="space-y-6 lg:col-span-5">
            <MaskedSectionReveal
              trigger="mount"
              delay={0.34}
              y={14}
              className="space-y-4 rounded-2xl border border-border bg-surface p-6"
            >
              <MaskedTextReveal
                as="h2"
                trigger="mount"
                delay={0.4}
                className="font-serif text-xl font-medium text-text-primary"
              >
                Coordonnées directes
              </MaskedTextReveal>

              <a
                href={`https://wa.me/${siteSettings.whatsappNumber.replace(/[^0-9]/g, '')}`}
                target="_blank"
                rel="noreferrer"
                className="flex items-center justify-between rounded-xl bg-success px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-success/90"
              >
                <span className="inline-flex items-center gap-2.5">
                  <MessageCircle className="h-5 w-5" aria-hidden="true" />
                  Discuter sur WhatsApp AGED
                </span>
                <span className="text-xs tabular-nums">{siteSettings.whatsappNumber}</span>
              </a>

              <div className="space-y-3 pt-2 text-sm text-text-secondary">
                <p className="flex items-center gap-3">
                  <Phone className="h-4 w-4 shrink-0 text-interactive" aria-hidden="true" />
                  <span className="tabular-nums">{siteSettings.supportPhone}</span>
                </p>
                <p className="flex items-center gap-3">
                  <Mail className="h-4 w-4 shrink-0 text-interactive" aria-hidden="true" />
                  <span>{siteSettings.supportEmail}</span>
                </p>
                <p className="flex items-start gap-3">
                  <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-interactive" aria-hidden="true" />
                  <span>Boulevard Latrille, Cocody Deux-Plateaux Vallon, Abidjan, Côte d’Ivoire</span>
                </p>
                <p className="flex items-center gap-3">
                  <Clock className="h-4 w-4 shrink-0 text-interactive" aria-hidden="true" />
                  <span>{siteSettings.openingHours}</span>
                </p>
              </div>
            </MaskedSectionReveal>

            <MaskedImageReveal
              trigger="inView"
              delay={0.14}
              scale={false}
              className="overflow-hidden rounded-2xl border border-border bg-surface"
            >
              <div className="border-b border-border px-5 py-3">
                <p className="text-xs font-semibold text-text-primary">
                  Localisation — Siège AGED Abidjan (Cocody Deux-Plateaux)
                </p>
              </div>
              <iframe
                title="Localisation AGED Cocody Abidjan"
                src="https://maps.google.com/maps?q=Cocody%20Deux%20Plateaux%20Abidjan&t=&z=13&ie=UTF8&iwloc=&output=embed"
                className="h-60 w-full border-0"
                loading="lazy"
                referrerPolicy="no-referrer-when-downgrade"
              />
            </MaskedImageReveal>
          </div>
        </div>
      </div>
    </div>
  );
};

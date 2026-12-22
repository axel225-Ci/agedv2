import React from 'react';
import { Link } from 'react-router-dom';
import { BrandLogo } from '@/components/BrandLogo';
import { useAppData } from '@/context/AppDataContext';

const linkClass =
  'aged-focus rounded-sm text-interactive-hover transition-colors duration-150 hover:text-interactive hover:underline underline-offset-4';

export const Footer: React.FC = () => {
  const { siteSettings } = useAppData();

  return (
    <footer className="no-print border-t border-border bg-surface-muted text-text-primary">
      <div className="mx-auto max-w-7xl px-4 pb-10 pt-16 sm:px-6 lg:px-8">
        <div className="grid gap-12 lg:grid-cols-12">
          <div className="lg:col-span-4">
            <BrandLogo />
            <p className="mt-6 max-w-sm text-sm leading-relaxed text-text-secondary">
              Plateforme ivoirienne de mise en relation entre familles et répétiteurs certifiés.
              Suivi pédagogique rigoureux et paiements centralisés 100 % sécurisés auprès d’AGED.
            </p>
            <p className="mt-6 text-xs font-semibold uppercase tracking-widest text-interactive-hover">
              Wave · Orange Money · MTN MoMo
            </p>
          </div>

          <div className="grid gap-10 sm:grid-cols-3 lg:col-span-8">
            <div>
              <h3 className="text-sm font-semibold text-text-primary">Plateforme</h3>
              <ul className="mt-5 space-y-3 text-sm">
                <li><Link to="/repetiteurs" className={linkClass}>Trouver un répétiteur</Link></li>
                <li><Link to="/services" className={linkClass}>Nos services scolaires</Link></li>
                <li><Link to="/tarifs" className={linkClass}>Tarifs en FCFA</Link></li>
                <li><Link to="/inscription?role=repetiteur" className={linkClass}>Devenir répétiteur certifié</Link></li>
                <li><Link to="/faq" className={linkClass}>Foire aux questions (FAQ)</Link></li>
              </ul>
            </div>

            <div>
              <h3 className="text-sm font-semibold text-text-primary">Découvrir AGED</h3>
              <ul className="mt-5 space-y-3 text-sm">
                <li><Link to="/a-propos" className={linkClass}>À propos &amp; Équipe</Link></li>
                <li><Link to="/blog" className={linkClass}>Blog &amp; Conseils examens</Link></li>
                <li><Link to="/contact" className={linkClass}>Contact &amp; Médiation</Link></li>
                <li><Link to="/connexion" className={linkClass}>Espace Parent / Répétiteur</Link></li>
              </ul>
            </div>

            <div>
              <h3 className="text-sm font-semibold text-text-primary">Coordonnées Abidjan</h3>
              <address className="mt-5 space-y-3 text-sm not-italic text-text-secondary">
                <p>Boulevard Latrille, Cocody Deux-Plateaux Vallon, Abidjan, Côte d’Ivoire</p>
                <p>
                  <a href={`tel:${siteSettings.supportPhone.replace(/\s+/g, '')}`} className={`${linkClass} tabular-nums`}>
                    {siteSettings.supportPhone}
                  </a>
                </p>
                <p>
                  <a
                    href={`https://wa.me/${siteSettings.whatsappNumber.replace(/[^0-9]/g, '')}`}
                    target="_blank"
                    rel="noreferrer"
                    className={`${linkClass} tabular-nums`}
                  >
                    WhatsApp : {siteSettings.whatsappNumber}
                  </a>
                </p>
                <p>
                  <a href={`mailto:${siteSettings.supportEmail}`} className={linkClass}>
                    {siteSettings.supportEmail}
                  </a>
                </p>
              </address>
            </div>
          </div>
        </div>

        <div className="mt-14 flex flex-col gap-3 border-t border-border pt-6 text-xs text-text-muted sm:flex-row sm:items-center sm:justify-between">
          <p>© {new Date().getFullYear()} AGED — Excellence Académique à Domicile. Tous droits réservés.</p>
          <p>{siteSettings.openingHours} · Abidjan, Côte d’Ivoire</p>
        </div>
      </div>
    </footer>
  );
};

import React from 'react';
import { Link } from 'react-router-dom';
import { BrandLogo } from '@/components/BrandLogo';
import { useAppData } from '@/context/AppDataContext';

const linkClass =
  'rounded-sm text-white/70 transition-colors duration-200 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent/60';

export const Footer: React.FC = () => {
  const { siteSettings } = useAppData();

  return (
    <footer className="no-print bg-navy-deep text-white">
      <div className="mx-auto max-w-7xl px-4 pb-10 pt-16 sm:px-6 lg:px-8">
        <div className="grid gap-12 lg:grid-cols-12">
          <div className="lg:col-span-4">
            <BrandLogo inverted />
            <p className="mt-6 max-w-sm text-sm leading-relaxed text-white/70">
              Plateforme ivoirienne de mise en relation entre familles et répétiteurs certifiés.
              Suivi pédagogique rigoureux et paiements centralisés 100 % sécurisés auprès d’AGED.
            </p>
            <p className="mt-6 text-xs font-medium uppercase tracking-widest text-accent">
              Wave · Orange Money · MTN MoMo
            </p>
          </div>

          <div className="grid gap-10 sm:grid-cols-3 lg:col-span-8">
            <div>
              <h3 className="text-sm font-semibold text-white">Plateforme</h3>
              <ul className="mt-5 space-y-3 text-sm">
                <li><Link to="/repetiteurs" className={linkClass}>Trouver un répétiteur</Link></li>
                <li><Link to="/services" className={linkClass}>Nos services scolaires</Link></li>
                <li><Link to="/tarifs" className={linkClass}>Tarifs en FCFA</Link></li>
                <li><Link to="/inscription?role=repetiteur" className={linkClass}>Devenir répétiteur certifié</Link></li>
                <li><Link to="/faq" className={linkClass}>Foire aux questions (FAQ)</Link></li>
              </ul>
            </div>

            <div>
              <h3 className="text-sm font-semibold text-white">Découvrir AGED</h3>
              <ul className="mt-5 space-y-3 text-sm">
                <li><Link to="/a-propos" className={linkClass}>À propos &amp; Équipe</Link></li>
                <li><Link to="/blog" className={linkClass}>Blog &amp; Conseils examens</Link></li>
                <li><Link to="/contact" className={linkClass}>Contact &amp; Médiation</Link></li>
                <li><Link to="/connexion" className={linkClass}>Espace Parent / Répétiteur</Link></li>
              </ul>
            </div>

            <div>
              <h3 className="text-sm font-semibold text-white">Coordonnées Abidjan</h3>
              <address className="mt-5 space-y-3 text-sm not-italic text-white/70">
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

        <div className="mt-14 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-white/60 sm:flex-row sm:items-center sm:justify-between">
          <p>© {new Date().getFullYear()} AGED — Excellence Académique à Domicile. Tous droits réservés.</p>
          <p>{siteSettings.openingHours} · Abidjan, Côte d’Ivoire</p>
        </div>
      </div>
    </footer>
  );
};

import React from 'react';
import { Link } from 'react-router-dom';
import { Phone, Mail, MapPin, MessageCircle, ShieldCheck } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { useAppData } from '@/context/AppDataContext';

export const Footer: React.FC = () => {
  const { siteSettings } = useAppData();

  return (
    <footer className="border-t border-slate-200 bg-[#0F2A5F] text-slate-200 no-print">
      <div className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div className="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
          <div className="space-y-4">
            <BrandLogo inverted />
            <p className="text-sm leading-relaxed text-blue-100/80">
              Plateforme ivoirienne de mise en relation entre familles et répétiteurs certifiés.
              Suivi pédagogique rigoureux et paiements centralisés 100 % sécurisés auprès d’AGED.
            </p>
            <div className="flex items-center gap-2 text-xs text-blue-200">
              <ShieldCheck className="h-4 w-4 text-[#FF9800] shrink-0" aria-hidden="true" />
              <span>Wave · Orange Money · MTN MoMo</span>
            </div>
          </div>

          <div>
            <h3 className="text-sm font-semibold text-white">Plateforme</h3>
            <ul className="mt-4 space-y-2.5 text-sm text-blue-100/80">
              <li><Link to="/repetiteurs" className="hover:text-white transition-colors">Trouver un répétiteur</Link></li>
              <li><Link to="/services" className="hover:text-white transition-colors">Nos services scolaires</Link></li>
              <li><Link to="/tarifs" className="hover:text-white transition-colors">Tarifs en FCFA</Link></li>
              <li><Link to="/inscription?role=repetiteur" className="hover:text-white transition-colors">Devenir répétiteur certifié</Link></li>
              <li><Link to="/faq" className="hover:text-white transition-colors">Foire aux questions (FAQ)</Link></li>
            </ul>
          </div>

          <div>
            <h3 className="text-sm font-semibold text-white">Découvrir AGED</h3>
            <ul className="mt-4 space-y-2.5 text-sm text-blue-100/80">
              <li><Link to="/a-propos" className="hover:text-white transition-colors">À propos & Équipe</Link></li>
              <li><Link to="/blog" className="hover:text-white transition-colors">Blog & Conseils examens</Link></li>
              <li><Link to="/contact" className="hover:text-white transition-colors">Contact & Médiation</Link></li>
              <li><Link to="/connexion" className="hover:text-white transition-colors">Espace Parent / Répétiteur</Link></li>
            </ul>
          </div>

          <div>
            <h3 className="text-sm font-semibold text-white">Coordonnées Abidjan</h3>
            <ul className="mt-4 space-y-3 text-sm text-blue-100/80">
              <li className="flex items-start gap-2.5">
                <MapPin className="mt-0.5 h-4 w-4 text-[#FF9800] shrink-0" aria-hidden="true" />
                <span>Boulevard Latrille, Cocody Deux-Plateaux Vallon, Abidjan, Côte d’Ivoire</span>
              </li>
              <li className="flex items-center gap-2.5">
                <Phone className="h-4 w-4 text-[#FF9800] shrink-0" aria-hidden="true" />
                <a href={`tel:${siteSettings.supportPhone.replace(/\s+/g, '')}`} className="hover:text-white tabular-nums">
                  {siteSettings.supportPhone}
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <MessageCircle className="h-4 w-4 text-[#FF9800] shrink-0" aria-hidden="true" />
                <a
                  href={`https://wa.me/${siteSettings.whatsappNumber.replace(/[^0-9]/g, '')}`}
                  target="_blank"
                  rel="noreferrer"
                  className="hover:text-white tabular-nums"
                >
                  WhatsApp : {siteSettings.whatsappNumber}
                </a>
              </li>
              <li className="flex items-center gap-2.5">
                <Mail className="h-4 w-4 text-[#FF9800] shrink-0" aria-hidden="true" />
                <a href={`mailto:${siteSettings.supportEmail}`} className="hover:text-white">
                  {siteSettings.supportEmail}
                </a>
              </li>
            </ul>
          </div>
        </div>

        <div className="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-6 text-xs text-blue-200/75 sm:flex-row">
          <p>© {new Date().getFullYear()} AGED — Excellence Académique à Domicile. Tous droits réservés.</p>
          <p>{siteSettings.openingHours} · Abidjan, Côte d’Ivoire</p>
        </div>
      </div>
    </footer>
  );
};

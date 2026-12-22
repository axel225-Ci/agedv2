import React from 'react';
import agedLogo from '@/assets/images/aged-logo.svg';

interface BrandLogoProps {
  inverted?: boolean;
  compact?: boolean;
}

/** Logo officiel AGED (fichier SVG inchangé) + mot-symbole sobre. */
export const BrandLogo: React.FC<BrandLogoProps> = ({ inverted = false, compact = false }) => {
  return (
    <span className="inline-flex shrink-0 select-none items-center gap-2.5 whitespace-nowrap">
      {inverted ? (
        <span className="inline-flex shrink-0 items-center justify-center rounded-md bg-surface px-1.5 py-1">
          <img src={agedLogo} alt="" aria-hidden="true" className="h-8 w-auto object-contain" />
        </span>
      ) : (
        <img
          src={agedLogo}
          alt=""
          aria-hidden="true"
          className={compact ? 'h-9 w-auto shrink-0 object-contain' : 'h-11 w-auto shrink-0 object-contain'}
        />
      )}
      <span className="flex flex-col leading-none">
        <span
          className={`text-lg font-semibold tracking-wide ${inverted ? 'text-white' : 'text-text-primary'}`}
        >
          AGED
        </span>
        {!compact && (
          <span
            className={`mt-1 text-xs font-medium tracking-wide ${
              inverted ? 'text-white/75' : 'text-text-secondary'
            }`}
          >
            Excellence académique à domicile
          </span>
        )}
        <span className="sr-only">Logo AGED</span>
      </span>
    </span>
  );
};

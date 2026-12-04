import React from 'react';
import agedLogo from '@/assets/images/aged-logo.svg';

interface BrandLogoProps {
  inverted?: boolean;
  compact?: boolean;
}

export const BrandLogo: React.FC<BrandLogoProps> = ({ inverted = false, compact = false }) => {
  return (
    <span className="inline-flex items-center gap-2.5 whitespace-nowrap shrink-0 select-none">
      {inverted ? (
        <span className="inline-flex items-center justify-center rounded-xl bg-white px-2 py-1 shadow-sm shrink-0">
          <img src={agedLogo} alt="Logo AGED" className="h-9 w-auto object-contain" />
        </span>
      ) : (
        <img
          src={agedLogo}
          alt="Logo AGED"
          className={compact ? 'h-9 w-auto object-contain shrink-0' : 'h-11 w-auto object-contain shrink-0'}
        />
      )}
      <span className="flex flex-col leading-none">
        <span
          className={`font-['Poppins'] text-lg font-extrabold tracking-tight ${
            inverted ? 'text-white' : 'text-[#0F2A5F]'
          }`}
        >
          AGED
        </span>
        {!compact && (
          <span
            className={`text-[10px] font-medium tracking-wide ${
              inverted ? 'text-blue-200' : 'text-slate-500'
            }`}
          >
            Excellence à Domicile
          </span>
        )}
      </span>
    </span>
  );
};

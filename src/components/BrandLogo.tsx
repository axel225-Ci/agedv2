import React from 'react';

interface BrandLogoProps {
  inverted?: boolean;
  compact?: boolean;
}

export const BrandLogo: React.FC<BrandLogoProps> = ({ inverted = false, compact = false }) => {
  return (
    <span className="inline-flex items-center gap-2.5 whitespace-nowrap shrink-0 select-none">
      <svg
        width="34"
        height="34"
        viewBox="0 0 36 36"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
        className="shrink-0"
      >
        <rect
          width="36"
          height="36"
          rx="9"
          fill={inverted ? '#FFFFFF' : '#0052CC'}
        />
        <path
          d="M18 8L7 13.5L18 19L29 13.5L18 8Z"
          fill={inverted ? '#0052CC' : '#FFFFFF'}
        />
        <path
          d="M11 16.8V22.8C11 24.7 14.1 26.5 18 26.5C21.9 26.5 25 24.7 25 22.8V16.8L18 20.3L11 16.8Z"
          fill={inverted ? '#0F2A5F' : '#DBEAFE'}
        />
        <circle cx="27.5" cy="21.5" r="2.5" fill="#FF9800" />
      </svg>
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

import React from 'react';
import { CheckCircle2, Clock, AlertTriangle, XCircle, ShieldCheck } from 'lucide-react';

export type BadgeVariant = 'success' | 'warning' | 'danger' | 'info' | 'neutral';

interface StatusBadgeProps {
  label: string;
  variant?: BadgeVariant;
  showIcon?: boolean;
}

const VARIANT_MAP: Record<BadgeVariant, string> = {
  success: 'bg-success-soft text-green-800 border-green-200',
  warning: 'bg-amber-50 text-amber-800 border-amber-200',
  danger: 'bg-danger-soft text-red-800 border-red-200',
  info: 'bg-brand-soft text-brand border-brand-border',
  neutral: 'bg-surface-muted text-text-secondary border-border',
};

export const StatusBadge: React.FC<StatusBadgeProps> = ({
  label,
  variant = 'neutral',
  showIcon = true,
}) => {
  const Icon =
    variant === 'success'
      ? CheckCircle2
      : variant === 'warning'
      ? Clock
      : variant === 'danger'
      ? XCircle
      : variant === 'info'
      ? ShieldCheck
      : AlertTriangle;

  return (
    <span
      className={`inline-flex items-center gap-1.5 rounded-md border px-2.5 py-0.5 text-xs font-medium whitespace-nowrap ${VARIANT_MAP[variant]}`}
    >
      {showIcon && <Icon className="h-3.5 w-3.5 shrink-0" aria-hidden="true" />}
      <span>{label}</span>
    </span>
  );
};

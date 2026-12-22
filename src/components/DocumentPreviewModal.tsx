import React from 'react';
import { X, Printer, Download, ShieldCheck } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { formatFCFA } from '@/constants';

export interface PreviewDocumentData {
  type: 'Reçu de paiement' | 'Facture officielle' | 'Contrat d’accompagnement' | 'Attestation de suivi' | 'Fiche de paie répétiteur';
  reference: string;
  date: string;
  recipientName: string;
  recipientMeta: string;
  subjectLine: string;
  rows: { label: string; value: string }[];
  totalLabel: string;
  totalAmount?: number;
  footerNote: string;
}

interface DocumentPreviewModalProps {
  doc: PreviewDocumentData | null;
  onClose: () => void;
}

export const DocumentPreviewModal: React.FC<DocumentPreviewModalProps> = ({ doc, onClose }) => {
  if (!doc) return null;

  const handleDownloadTxt = () => {
    const lines = [
      'AGED — EXCELLENCE ACADÉMIQUE À DOMICILE (CÔTE D’IVOIRE)',
      '======================================================',
      `Document : ${doc.type}`,
      `Référence : ${doc.reference}`,
      `Date d’émission : ${doc.date}`,
      `Destinataire : ${doc.recipientName} (${doc.recipientMeta})`,
      `Objet : ${doc.subjectLine}`,
      '',
      ...doc.rows.map((r) => `- ${r.label} : ${r.value}`),
      '',
      doc.totalAmount !== undefined
        ? `${doc.totalLabel} : ${formatFCFA(doc.totalAmount)}`
        : doc.totalLabel,
      '',
      doc.footerNote,
      'Boulevard Latrille, Cocody Deux-Plateaux Vallon, Abidjan — contact@aged-ci.org',
    ];
    const blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${doc.reference}.txt`;
    a.click();
    URL.revokeObjectURL(url);
  };

  return (
    <div
      className="aged-overlay-in fixed inset-0 z-50 flex items-center justify-center bg-text-primary/45 p-4 backdrop-blur-xs"
      role="dialog"
      aria-modal="true"
    >
      <div className="aged-dialog-in max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-xl border border-border bg-surface shadow-float">
        <div className="flex items-center justify-between border-b border-border px-6 py-4 no-print">
          <h3 className="text-base font-semibold text-text-primary">{doc.type}</h3>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={handleDownloadTxt}
              className="aged-focus btn-secondary inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold"
            >
              <Download className="h-3.5 w-3.5" />
              Télécharger
            </button>
            <button
              type="button"
              onClick={() => window.print()}
              className="aged-focus btn-primary inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold"
            >
              <Printer className="h-3.5 w-3.5" />
              Imprimer / PDF
            </button>
            <button
              type="button"
              onClick={onClose}
              aria-label="Fermer l’aperçu du document"
              className="aged-focus rounded-lg p-1.5 text-text-muted hover:bg-surface-muted hover:text-interactive"
            >
              <X className="h-5 w-5" />
            </button>
          </div>
        </div>

        <div className="space-y-6 p-8">
          <div className="flex flex-col justify-between gap-4 border-b border-border pb-6 sm:flex-row sm:items-start">
            <div>
              <BrandLogo />
              <p className="mt-2 text-xs text-text-muted">
                Boulevard Latrille, Cocody Deux-Plateaux Vallon, Abidjan
                <br />
                Tél : +225 27 22 44 80 10 · contact@aged-ci.org
              </p>
            </div>
            <div className="text-left sm:text-right">
              <p className="text-xs font-semibold uppercase tracking-wider text-brand">
                {doc.type}
              </p>
              <p className="mt-1 font-mono text-sm font-bold text-text-primary">{doc.reference}</p>
              <p className="text-xs text-text-muted tabular-nums">Émis le {doc.date}</p>
            </div>
          </div>

          <div className="grid gap-4 rounded-xl bg-surface-muted p-4 text-sm sm:grid-cols-2">
            <div>
              <p className="text-xs text-text-muted">Destinataire</p>
              <p className="font-semibold text-text-primary">{doc.recipientName}</p>
              <p className="text-xs text-text-secondary">{doc.recipientMeta}</p>
            </div>
            <div>
              <p className="text-xs text-text-muted">Objet</p>
              <p className="font-semibold text-text-primary">{doc.subjectLine}</p>
            </div>
          </div>

          <div className="divide-y divide-border rounded-xl border border-border">
            {doc.rows.map((row) => (
              <div key={row.label} className="flex items-center justify-between gap-4 px-4 py-3 text-sm">
                <span className="text-text-secondary">{row.label}</span>
                <span className="text-right font-semibold text-text-primary tabular-nums">{row.value}</span>
              </div>
            ))}
          </div>

          {doc.totalAmount !== undefined && (
            <div className="flex items-center justify-between rounded-xl border border-brand-border bg-brand-soft px-5 py-4 text-text-primary">
              <span className="text-sm font-medium">{doc.totalLabel}</span>
              <span className="text-xl font-semibold text-brand tabular-nums">
                {formatFCFA(doc.totalAmount)}
              </span>
            </div>
          )}

          <div className="flex items-start gap-2.5 border-t border-border pt-4 text-xs text-text-muted">
            <ShieldCheck className="mt-0.5 h-4 w-4 shrink-0 text-success" />
            <p>{doc.footerNote}</p>
          </div>
        </div>
      </div>
    </div>
  );
};

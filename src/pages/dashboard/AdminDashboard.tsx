import React, { useMemo, useState } from 'react';
import {
  BarChart3,
  GraduationCap,
  Users,
  CalendarCheck,
  CreditCard,
  AlertTriangle,
  BookMarked,
  Settings,
  CheckCircle2,
  XCircle,
  FileText,
  Send,
  DatabaseBackup,
  Shield,
  Search,
  Plus,
} from 'lucide-react';
import { DashboardLayout, SidebarNavItem } from '@/components/DashboardLayout';
import { StatusBadge } from '@/components/StatusBadge';
import { Avatar } from '@/components/Avatar';
import { DocumentPreviewModal, PreviewDocumentData } from '@/components/DocumentPreviewModal';
import { useAppData } from '@/context/AppDataContext';
import { COMMUNE_STATS, MONTHLY_STATS } from '@/data/mockData';
import { COMMUNES_ABIDJAN, formatFCFA } from '@/constants';
import { BookingStatus, ClaimStatus, TeacherProfile } from '@/types';

export const AdminDashboard: React.FC = () => {
  const {
    parents,
    tutors,
    students,
    subjects,
    bookings,
    payments,
    claims,
    articles,
    faqs,
    testimonials,
    activityLogs,
    siteSettings,
    setTutorValidation,
    updateBookingStatus,
    assignBookingTutor,
    sendPaymentReminder,
    updateClaimStatus,
    addSubject,
    toggleSubjectActive,
    addArticle,
    addFaqItem,
    addTestimonial,
    updateSiteSettings,
    triggerManualBackup,
  } = useAppData();

  const [activeTab, setActiveTab] = useState('overview');
  const [inspectTutor, setInspectTutor] = useState<TeacherProfile | null>(null);
  const [previewDoc, setPreviewDoc] = useState<PreviewDocumentData | null>(null);

  // User tables search & sub-tab
  const [userSubTab, setUserSubTab] = useState<'parents' | 'students' | 'admins'>('parents');
  const [userSearch, setUserSearch] = useState('');

  // Claim response draft
  const [claimResponses, setClaimResponses] = useState<Record<number, string>>({});

  // Content management forms
  const [contentSubTab, setContentSubTab] = useState<'subjects' | 'communes' | 'blog' | 'faq' | 'testimonials'>('subjects');
  const [newSubName, setNewSubName] = useState('');
  const [newSubCycle, setNewSubCycle] = useState('Collège, Lycée');
  const [newSubDesc, setNewSubDesc] = useState('');
  const [newArtTitle, setNewArtTitle] = useState('');
  const [newArtCat, setNewArtCat] = useState<'Actualités' | 'Conseils' | 'Réussite scolaire' | 'Orientation'>('Conseils');
  const [newArtBody, setNewArtBody] = useState('');
  const [newFaqQ, setNewFaqQ] = useState('');
  const [newFaqA, setNewFaqA] = useState('');
  const [newFaqCat, setNewFaqCat] = useState<'Parents' | 'Répétiteurs' | 'Paiements & Règles AGED'>('Parents');
  const [newTestParent, setNewTestParent] = useState('');
  const [newTestCommune, setNewTestCommune] = useState('Cocody');
  const [newTestOutcome, setNewTestOutcome] = useState('');
  const [newTestQuote, setNewTestQuote] = useState('');

  // Settings form state
  const [settingsDraft, setSettingsDraft] = useState(siteSettings);

  const pendingTutorsCount = tutors.filter((t) => t.validationStatus === 'pending').length;
  const openClaimsCount = claims.filter((c) => c.status !== 'resolved').length;
  const overduePaymentsCount = payments.filter((p) => p.status === 'overdue' || p.status === 'partial').length;
  const validatedTutors = useMemo(
    () => tutors.filter((t) => t.validationStatus === 'validated'),
    [tutors]
  );

  const totalRevenueFCFA = payments.reduce((sum, p) => sum + p.amount, 0) + 5450000;
  const maxMonthlyRevenue = Math.max(...MONTHLY_STATS.map((m) => m.revenue));

  const navItems: SidebarNavItem[] = [
    { id: 'overview', label: 'Dashboard & Stats', icon: BarChart3 },
    { id: 'repetiteurs', label: 'Répétiteurs & Validation', icon: GraduationCap, badge: pendingTutorsCount },
    { id: 'utilisateurs', label: 'Parents, Élèves & Admins', icon: Users },
    { id: 'reservations', label: 'Réservations', icon: CalendarCheck, badge: bookings.filter((b) => b.status === 'pending').length },
    { id: 'paiements', label: 'Paiements & Relances', icon: CreditCard, badge: overduePaymentsCount },
    { id: 'reclamations', label: 'Réclamations', icon: AlertTriangle, badge: openClaimsCount },
    { id: 'contenu', label: 'Contenu & Référentiels', icon: BookMarked },
    { id: 'parametres', label: 'Paramètres & Logs', icon: Settings },
  ];

  return (
    <DashboardLayout
      roleLabel="Administration AGED"
      items={navItems}
      activeTab={activeTab}
      onSelectTab={setActiveTab}
    >
      {/* OVERVIEW & ANALYTICS */}
      {activeTab === 'overview' && (
        <div className="space-y-6">
          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            {[
              { label: 'Élèves suivis', value: String(students.length + 1476), sub: '+18 ce mois-ci' },
              { label: 'Réservations', value: String(bookings.length + 316), sub: '79 actives en décembre' },
              { label: 'Revenus encaissés', value: formatFCFA(totalRevenueFCFA), sub: 'Wave · Orange · MTN' },
              { label: 'Satisfaction', value: '96,4 %', sub: 'Note moyenne 4,88 / 5' },
              { label: 'Répétiteurs actifs', value: String(validatedTutors.length), sub: `${pendingTutorsCount} dossier(s) à valider` },
            ].map((kpi) => (
              <div key={kpi.label} className="rounded-2xl border border-border bg-white p-4">
                <p className="text-xs font-medium text-text-muted">{kpi.label}</p>
                <p className="mt-1.5 font-['Poppins'] text-xl font-extrabold text-text-primary tabular-nums">
                  {kpi.value}
                </p>
                <p className="mt-1 text-[11px] text-text-muted">{kpi.sub}</p>
              </div>
            ))}
          </div>

          <div className="grid gap-6 lg:grid-cols-12">
            {/* Monthly Revenue & Bookings Chart */}
            <div className="rounded-2xl border border-border bg-white p-6 lg:col-span-8">
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <h2 className="font-['Poppins'] text-base font-bold text-text-primary">
                    Évolution des revenus (FCFA) & réservations par mois
                  </h2>
                  <p className="text-xs text-text-muted">Semestre Juillet – Décembre 2026</p>
                </div>
                <span className="text-xs font-semibold text-success tabular-nums">
                  +218 % sur le semestre
                </span>
              </div>

              <div className="mt-6 grid grid-cols-6 items-end gap-3 h-52 pt-4">
                {MONTHLY_STATS.map((item) => {
                  const pct = Math.round((item.revenue / maxMonthlyRevenue) * 100);
                  return (
                    <div key={item.month} className="flex h-full flex-col items-center justify-end gap-2">
                      <span className="text-[10px] font-semibold text-text-muted tabular-nums">
                        {(item.revenue / 1000000).toFixed(1)}M
                      </span>
                      <div className="relative flex w-full max-w-[44px] flex-1 items-end rounded-lg bg-surface-muted p-1">
                        <div
                          className="w-full rounded-md bg-interactive transition-all"
                          style={{ height: `${pct}%` }}
                          title={`${item.month} : ${formatFCFA(item.revenue)} (${item.bookings} réservations)`}
                        />
                      </div>
                      <div className="text-center leading-tight">
                        <p className="text-xs font-semibold text-text-primary">{item.month}</p>
                        <p className="text-[10px] text-text-muted tabular-nums">{item.bookings} rés.</p>
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>

            {/* Commune Breakdown */}
            <div className="rounded-2xl border border-border bg-white p-6 lg:col-span-4">
              <h2 className="font-['Poppins'] text-base font-bold text-text-primary">
                Répartition par commune
              </h2>
              <p className="text-xs text-text-muted">District Autonome d’Abidjan</p>
              <div className="mt-5 space-y-4">
                {COMMUNE_STATS.map((c) => (
                  <div key={c.commune}>
                    <div className="flex items-center justify-between text-xs">
                      <span className="font-semibold text-text-primary">{c.commune}</span>
                      <span className="text-text-secondary tabular-nums">
                        {c.share} % ({c.count})
                      </span>
                    </div>
                    <div className="mt-1.5 h-2 overflow-hidden rounded-full bg-surface-muted">
                      <div
                        className="h-full rounded-full bg-interactive"
                        style={{ width: `${c.share}%` }}
                      />
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>

          {/* Recent Activity Feed */}
          <div className="rounded-2xl border border-border bg-white p-6">
            <h2 className="font-['Poppins'] text-base font-bold text-text-primary">
              Flux des dernières activités plateforme
            </h2>
            <div className="mt-4 divide-y divide-border">
              {activityLogs.slice(0, 5).map((log) => (
                <div key={log.id} className="flex flex-wrap items-center justify-between gap-2 py-3 text-xs">
                  <div>
                    <span className="font-semibold text-text-primary">{log.actor}</span>
                    <span className="mx-1.5 text-text-muted">·</span>
                    <span className="text-text-secondary">{log.action}</span>
                    <span className="mx-1.5 text-text-muted">→</span>
                    <span className="font-mono text-interactive">{log.target}</span>
                  </div>
                  <span className="text-text-muted tabular-nums">{log.createdAt}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      {/* TUTORS VALIDATION & MANAGEMENT */}
      {activeTab === 'repetiteurs' && (
        <div className="space-y-6">
          <div className="rounded-2xl border border-border bg-white p-6">
            <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
              File de validation & gestion des répétiteurs ({tutors.length})
            </h2>
            <p className="mt-1 text-xs text-text-muted">
              Consultez le CV, les diplômes et la CNI de chaque candidat avant de valider sa
              certification AGED.
            </p>

            <div className="mt-5 space-y-3">
              {tutors.map((t) => (
                <div
                  key={t.id}
                  className="flex flex-col justify-between gap-4 rounded-xl border border-border p-4 lg:flex-row lg:items-center"
                >
                  <div className="flex items-center gap-3.5">
                    <Avatar src={t.avatarUrl} name={t.name} size="md" />
                    <div>
                      <div className="flex flex-wrap items-center gap-2">
                        <p className="text-sm font-bold text-text-primary">{t.name}</p>
                        <StatusBadge
                          label={
                            t.validationStatus === 'validated'
                              ? 'Validé AGED'
                              : t.validationStatus === 'pending'
                              ? 'En attente de validation'
                              : 'Refusé'
                          }
                          variant={
                            t.validationStatus === 'validated'
                              ? 'success'
                              : t.validationStatus === 'pending'
                              ? 'warning'
                              : 'danger'
                          }
                        />
                      </div>
                      <p className="mt-0.5 text-xs text-text-secondary">
                        {t.subjects.join(', ')} · {t.commune} ({t.quartier}) · {formatFCFA(t.hourlyRate)}/h
                      </p>
                    </div>
                  </div>

                  <div className="flex flex-wrap items-center gap-2 shrink-0">
                    <button
                      type="button"
                      onClick={() => setInspectTutor(t)}
                      className="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-2 text-xs font-semibold text-text-primary hover:bg-surface-muted"
                    >
                      <FileText className="h-3.5 w-3.5" />
                      Pièces (CV/Diplômes/CNI)
                    </button>
                    {t.validationStatus !== 'validated' && (
                      <button
                        type="button"
                        onClick={() => setTutorValidation(t.id, 'validated')}
                        className="inline-flex items-center gap-1.5 rounded-lg bg-success px-3 py-2 text-xs font-semibold text-white hover:bg-success/90"
                      >
                        <CheckCircle2 className="h-3.5 w-3.5" />
                        Valider
                      </button>
                    )}
                    {t.validationStatus !== 'rejected' && (
                      <button
                        type="button"
                        onClick={() => setTutorValidation(t.id, 'rejected')}
                        className="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-danger-soft"
                      >
                        <XCircle className="h-3.5 w-3.5" />
                        Refuser
                      </button>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </div>

          {inspectTutor && (
            <div
              className="fixed inset-0 z-50 flex items-center justify-center bg-text-primary/45 p-4"
              role="dialog"
              aria-modal="true"
            >
              <div className="w-full max-w-lg rounded-2xl border border-border bg-white p-6 shadow-2xl space-y-4">
                <div className="flex items-center justify-between border-b border-border pb-3">
                  <div>
                    <h3 className="font-['Poppins'] text-base font-bold text-text-primary">
                      Dossier justificatif — {inspectTutor.name}
                    </h3>
                    <p className="text-xs text-text-muted">
                      {inspectTutor.email} · {inspectTutor.phone}
                    </p>
                  </div>
                </div>

                <div className="space-y-2.5">
                  {inspectTutor.documents.map((d) => (
                    <div
                      key={d.type}
                      className="flex items-center justify-between rounded-xl border border-border bg-surface-subtle p-3 text-xs"
                    >
                      <div>
                        <p className="font-bold text-text-primary">{d.type}</p>
                        <p className="text-text-secondary">{d.fileName}</p>
                      </div>
                      <StatusBadge
                        label={d.verified ? 'Vérifié' : 'À contrôler'}
                        variant={d.verified ? 'success' : 'warning'}
                      />
                    </div>
                  ))}
                </div>

                <div className="text-xs text-text-secondary">
                  <p className="font-semibold text-text-primary">Diplômes déclarés :</p>
                  <p className="mt-1">{inspectTutor.diplomas.join(' · ')}</p>
                </div>

                <div className="flex justify-end gap-2 border-t border-border pt-4">
                  <button
                    type="button"
                    onClick={() => setInspectTutor(null)}
                    className="rounded-lg border border-border px-4 py-2 text-xs font-semibold text-text-secondary"
                  >
                    Fermer
                  </button>
                  <button
                    type="button"
                    onClick={() => {
                      setTutorValidation(inspectTutor.id, 'rejected');
                      setInspectTutor(null);
                    }}
                    className="rounded-lg border border-red-200 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-danger-soft"
                  >
                    Refuser
                  </button>
                  <button
                    type="button"
                    onClick={() => {
                      setTutorValidation(inspectTutor.id, 'validated');
                      setInspectTutor(null);
                    }}
                    className="rounded-lg bg-success px-4 py-2 text-xs font-semibold text-white hover:bg-success/90"
                  >
                    Valider le dossier
                  </button>
                </div>
              </div>
            </div>
          )}
        </div>
      )}

      {/* USERS (PARENTS, STUDENTS, ADMINS) */}
      {activeTab === 'utilisateurs' && (
        <div className="rounded-2xl border border-border bg-white p-6 space-y-5">
          <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div className="flex items-center gap-1 rounded-xl border border-border bg-surface-subtle p-1 w-fit">
              {(
                [
                  { id: 'parents', label: `Parents (${parents.length})` },
                  { id: 'students', label: `Élèves (${students.length})` },
                  { id: 'admins', label: 'Administrateurs (3)' },
                ] as const
              ).map((tab) => (
                <button
                  key={tab.id}
                  type="button"
                  onClick={() => setUserSubTab(tab.id)}
                  className={`rounded-lg px-3 py-1.5 text-xs font-semibold ${
                    userSubTab === tab.id ? 'bg-white text-interactive shadow-xs' : 'text-text-secondary'
                  }`}
                >
                  {tab.label}
                </button>
              ))}
            </div>

            <div className="relative w-full sm:w-64">
              <Search className="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted" />
              <input
                type="search"
                value={userSearch}
                onChange={(e) => setUserSearch(e.target.value)}
                placeholder="Filtrer par nom, commune..."
                className="w-full rounded-xl border border-border py-2 pl-9 pr-3 text-xs"
              />
            </div>
          </div>

          <div className="overflow-x-auto">
            {userSubTab === 'parents' && (
              <table className="w-full text-left text-sm">
                <thead className="border-b border-border text-xs text-text-muted">
                  <tr>
                    <th className="py-2.5 pr-4">Parent</th>
                    <th className="py-2.5 pr-4">Contact</th>
                    <th className="py-2.5 pr-4">Localisation</th>
                    <th className="py-2.5 text-right">Statut</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-border">
                  {parents
                    .filter((p) =>
                      `${p.name} ${p.commune || ''} ${p.email}`
                        .toLowerCase()
                        .includes(userSearch.toLowerCase())
                    )
                    .map((p) => (
                      <tr key={p.id}>
                        <td className="py-3 pr-4 font-semibold text-text-primary">{p.name}</td>
                        <td className="py-3 pr-4 text-xs text-text-secondary">
                          {p.phone} · {p.email}
                        </td>
                        <td className="py-3 pr-4 text-xs text-text-secondary">
                          {p.commune} ({p.quartier})
                        </td>
                        <td className="py-3 text-right">
                          <StatusBadge
                            label={p.phoneVerified ? 'Vérifié' : 'En attente SMS'}
                            variant={p.phoneVerified ? 'success' : 'warning'}
                          />
                        </td>
                      </tr>
                    ))}
                </tbody>
              </table>
            )}

            {userSubTab === 'students' && (
              <table className="w-full text-left text-sm">
                <thead className="border-b border-border text-xs text-text-muted">
                  <tr>
                    <th className="py-2.5 pr-4">Élève</th>
                    <th className="py-2.5 pr-4">Classe & Âge</th>
                    <th className="py-2.5 pr-4">Établissement</th>
                    <th className="py-2.5">Matières souhaitées</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-border">
                  {students
                    .filter((s) =>
                      `${s.firstName} ${s.lastName} ${s.gradeLevel} ${s.school}`
                        .toLowerCase()
                        .includes(userSearch.toLowerCase())
                    )
                    .map((s) => (
                      <tr key={s.id}>
                        <td className="py-3 pr-4 font-semibold text-text-primary">
                          {s.firstName} {s.lastName}
                        </td>
                        <td className="py-3 pr-4 text-xs text-text-secondary tabular-nums">
                          {s.gradeLevel} · {s.age} ans
                        </td>
                        <td className="py-3 pr-4 text-xs text-text-secondary">{s.school}</td>
                        <td className="py-3 text-xs text-interactive font-medium">
                          {s.desiredSubjects.join(', ')}
                        </td>
                      </tr>
                    ))}
                </tbody>
              </table>
            )}

            {userSubTab === 'admins' && (
              <table className="w-full text-left text-sm">
                <thead className="border-b border-border text-xs text-text-muted">
                  <tr>
                    <th className="py-2.5 pr-4">Membre</th>
                    <th className="py-2.5 pr-4">Rôle</th>
                    <th className="py-2.5 pr-4">Périmètre</th>
                    <th className="py-2.5 text-right">Statut</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-border">
                  {[
                    { name: 'Dr. Serge-Alain Brou', role: 'Super Administrateur', scope: 'Accès total & finances' },
                    { name: 'Mme Nadège Kassi-Touré', role: 'Admin Pédagogique', scope: 'Validation répétiteurs & qualité' },
                    { name: 'M. Ibrahim Diomandé', role: 'Admin Médiation', scope: 'Réclamations, plannings & support' },
                  ].map((adm) => (
                    <tr key={adm.name}>
                      <td className="py-3 pr-4 font-semibold text-text-primary">{adm.name}</td>
                      <td className="py-3 pr-4 text-xs text-interactive font-semibold">{adm.role}</td>
                      <td className="py-3 pr-4 text-xs text-text-secondary">{adm.scope}</td>
                      <td className="py-3 text-right">
                        <StatusBadge label="Actif" variant="success" />
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            )}
          </div>
        </div>
      )}

      {/* BOOKINGS MANAGEMENT */}
      {activeTab === 'reservations' && (
        <div className="rounded-2xl border border-border bg-white p-6">
          <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
            Vue globale des réservations & attribution manuelle ({bookings.length})
          </h2>
          <div className="mt-4 overflow-x-auto">
            <table className="w-full text-left text-sm">
              <thead className="border-b border-border text-xs text-text-muted">
                <tr>
                  <th className="py-3 pr-4">Référence & Famille</th>
                  <th className="py-3 pr-4">Matière & Commune</th>
                  <th className="py-3 pr-4">Répétiteur attribué</th>
                  <th className="py-3 pr-4 text-right">Montant</th>
                  <th className="py-3 text-right">Statut</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-border">
                {bookings.map((b) => (
                  <tr key={b.id}>
                    <td className="py-3.5 pr-4">
                      <p className="font-mono text-xs font-semibold text-interactive">{b.reference}</p>
                      <p className="font-semibold text-text-primary">{b.parentName}</p>
                      <p className="text-xs text-text-muted">Élève : {b.studentName}</p>
                    </td>
                    <td className="py-3.5 pr-4 text-xs">
                      <p className="font-semibold text-text-primary">{b.subject}</p>
                      <p className="text-text-muted">{b.commune} · {b.frequency}</p>
                    </td>
                    <td className="py-3.5 pr-4">
                      <select
                        value={b.tutorId}
                        onChange={(e) => assignBookingTutor(b.id, Number(e.target.value))}
                        aria-label={`Attribuer répétiteur pour ${b.reference}`}
                        className="rounded-lg border border-border bg-white px-2.5 py-1.5 text-xs font-medium text-text-primary"
                      >
                        {validatedTutors.map((t) => (
                          <option key={t.id} value={t.id}>
                            {t.name}
                          </option>
                        ))}
                      </select>
                    </td>
                    <td className="py-3.5 pr-4 text-right font-semibold text-text-primary tabular-nums">
                      {formatFCFA(b.totalAmount)}
                    </td>
                    <td className="py-3.5 text-right">
                      <select
                        value={b.status}
                        onChange={(e) => updateBookingStatus(b.id, e.target.value as BookingStatus)}
                        aria-label={`Statut de ${b.reference}`}
                        className="rounded-lg border border-border bg-surface-subtle px-2.5 py-1.5 text-xs font-semibold text-text-primary"
                      >
                        <option value="pending">En attente</option>
                        <option value="accepted">Accepté</option>
                        <option value="active">Actif</option>
                        <option value="completed">Terminé</option>
                        <option value="cancelled">Annulé</option>
                      </select>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}

      {/* PAYMENTS & REMINDERS */}
      {activeTab === 'paiements' && (
        <div className="rounded-2xl border border-border bg-white p-6">
          <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
            Suivi centralisé des paiements & relances automatiques
          </h2>
          <p className="mt-1 text-xs text-text-muted">
            Contrôlez les encaissements Wave, Orange Money et MTN MoMo, relancez les échéances et
            éditez les factures officielles.
          </p>

          <div className="mt-5 overflow-x-auto">
            <table className="w-full text-left text-sm">
              <thead className="border-b border-border text-xs text-text-muted">
                <tr>
                  <th className="py-3 pr-4">Référence & Famille</th>
                  <th className="py-3 pr-4">Canal</th>
                  <th className="py-3 pr-4 text-right">Encaissé / Dû</th>
                  <th className="py-3 pr-4">Statut & Relances</th>
                  <th className="py-3 text-right">Actions</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-border tabular-nums">
                {payments.map((p) => (
                  <tr key={p.id}>
                    <td className="py-3.5 pr-4">
                      <p className="font-mono text-xs font-semibold text-interactive">{p.reference}</p>
                      <p className="font-semibold text-text-primary">{p.parentName}</p>
                      <p className="text-xs text-text-muted">{p.subject} ({p.bookingRef})</p>
                    </td>
                    <td className="py-3.5 pr-4 text-xs uppercase text-text-secondary">
                      {p.method.replace('_', ' ')}
                    </td>
                    <td className="py-3.5 pr-4 text-right">
                      <p className="font-bold text-text-primary">{formatFCFA(p.amount)}</p>
                      <p className="text-xs text-text-muted">sur {formatFCFA(p.totalDue)}</p>
                    </td>
                    <td className="py-3.5 pr-4">
                      <StatusBadge
                        label={
                          p.status === 'paid'
                            ? 'Payé'
                            : p.status === 'partial'
                            ? 'Partiel'
                            : p.status === 'overdue'
                            ? 'En retard'
                            : 'En attente'
                        }
                        variant={
                          p.status === 'paid'
                            ? 'success'
                            : p.status === 'overdue'
                            ? 'danger'
                            : 'warning'
                        }
                      />
                      {p.reminderCount > 0 && (
                        <p className="mt-1 text-[11px] text-text-muted">
                          {p.reminderCount} rappel(s) envoyé(s)
                        </p>
                      )}
                    </td>
                    <td className="py-3.5 text-right">
                      <div className="flex flex-wrap justify-end gap-1.5">
                        {p.status !== 'paid' && (
                          <>
                            <button
                              type="button"
                              onClick={() => sendPaymentReminder(p.id, 'WhatsApp')}
                              className="inline-flex items-center gap-1 rounded-lg bg-success px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-success/90"
                            >
                              <Send className="h-3 w-3" />
                              WhatsApp
                            </button>
                            <button
                              type="button"
                              onClick={() => sendPaymentReminder(p.id, 'SMS')}
                              className="rounded-lg border border-amber-300 bg-amber-50 px-2.5 py-1.5 text-[11px] font-semibold text-amber-900"
                            >
                              SMS
                            </button>
                            <button
                              type="button"
                              onClick={() => sendPaymentReminder(p.id, 'Email')}
                              className="rounded-lg border border-border px-2.5 py-1.5 text-[11px] font-semibold text-text-secondary"
                            >
                              Email
                            </button>
                          </>
                        )}
                        <button
                          type="button"
                          onClick={() =>
                            setPreviewDoc({
                              type: 'Facture officielle',
                              reference: p.reference,
                              date: p.paidAt || p.dueDate,
                              recipientName: p.parentName,
                              recipientMeta: p.phoneNumber,
                              subjectLine: `Facturation AGED — ${p.subject} (${p.bookingRef})`,
                              rows: [
                                { label: 'Répétiteur', value: p.tutorName },
                                { label: 'Canal Mobile Money', value: p.method.toUpperCase() },
                                { label: 'Total facturé', value: formatFCFA(p.totalDue) },
                                { label: 'Montant réglé', value: formatFCFA(p.amount) },
                                { label: 'Solde restant', value: formatFCFA(Math.max(0, p.totalDue - p.amount)) },
                              ],
                              totalLabel: 'Net facturé',
                              totalAmount: p.totalDue,
                              footerNote: 'Facture générée par l’administration financière AGED.',
                            })
                          }
                          className="inline-flex items-center gap-1 rounded-lg border border-border px-2.5 py-1.5 text-[11px] font-semibold text-interactive hover:bg-brand-soft"
                        >
                          <FileText className="h-3 w-3" />
                          Facture
                        </button>
                      </div>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}

      {/* CLAIMS MANAGEMENT */}
      {activeTab === 'reclamations' && (
        <div className="space-y-4">
          <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
            Traitement des réclamations familles ({claims.length})
          </h2>
          {claims.map((c) => (
            <div key={c.id} className="rounded-2xl border border-border bg-white p-6 space-y-4">
              <div className="flex flex-wrap items-start justify-between gap-3">
                <div>
                  <p className="font-mono text-xs font-bold text-interactive">
                    {c.reference} · {c.bookingRef} · Déposé le {c.createdAt}
                  </p>
                  <h3 className="mt-1 text-base font-bold text-text-primary">
                    {c.category} — Parent : {c.parentName} (Répétiteur : {c.tutorName})
                  </h3>
                </div>
                <StatusBadge
                  label={
                    c.status === 'resolved'
                      ? 'Résolu'
                      : c.status === 'in_progress'
                      ? 'En traitement'
                      : 'En attente'
                  }
                  variant={
                    c.status === 'resolved'
                      ? 'success'
                      : c.status === 'in_progress'
                      ? 'warning'
                      : 'danger'
                  }
                />
              </div>

              <p className="text-sm text-text-secondary">{c.description}</p>

              <div className="grid gap-3 border-t border-border pt-4 sm:grid-cols-12">
                <input
                  type="text"
                  value={claimResponses[c.id] ?? c.adminResponse ?? ''}
                  onChange={(e) =>
                    setClaimResponses((prev) => ({ ...prev, [c.id]: e.target.value }))
                  }
                  placeholder="Rédiger la réponse officielle AGED (rattrapage, remplacement, clôture)..."
                  className="rounded-xl border border-border-strong px-3.5 py-2 text-xs sm:col-span-7"
                />
                <div className="flex flex-wrap items-center justify-end gap-2 sm:col-span-5">
                  {(['pending', 'in_progress', 'resolved'] as ClaimStatus[]).map((st) => (
                    <button
                      key={st}
                      type="button"
                      onClick={() =>
                        updateClaimStatus(
                          c.id,
                          st,
                          claimResponses[c.id] ?? c.adminResponse ?? 'Dossier pris en charge par la cellule qualité AGED.'
                        )
                      }
                      className={`rounded-lg px-3 py-2 text-xs font-semibold transition-colors ${
                        c.status === st
                          ? 'bg-interactive text-white'
                          : 'border border-border bg-white text-text-secondary hover:bg-surface-muted'
                      }`}
                    >
                      {st === 'pending' ? 'En attente' : st === 'in_progress' ? 'En traitement' : 'Résolu'}
                    </button>
                  ))}
                </div>
              </div>
            </div>
          ))}
        </div>
      )}

      {/* CONTENT & REFERENTIALS */}
      {activeTab === 'contenu' && (
        <div className="space-y-6">
          <div className="flex flex-wrap gap-1.5 rounded-xl border border-border bg-white p-1.5 w-fit">
            {(
              [
                { id: 'subjects', label: `Matières (${subjects.length})` },
                { id: 'communes', label: `Communes (${COMMUNES_ABIDJAN.length})` },
                { id: 'blog', label: `Blog (${articles.length})` },
                { id: 'faq', label: `FAQ (${faqs.length})` },
                { id: 'testimonials', label: `Témoignages (${testimonials.length})` },
              ] as const
            ).map((t) => (
              <button
                key={t.id}
                type="button"
                onClick={() => setContentSubTab(t.id)}
                className={`rounded-lg px-3 py-1.5 text-xs font-semibold ${
                  contentSubTab === t.id ? 'bg-interactive text-white' : 'text-text-secondary hover:bg-surface-muted'
                }`}
              >
                {t.label}
              </button>
            ))}
          </div>

          {contentSubTab === 'subjects' && (
            <div className="grid gap-6 lg:grid-cols-12">
              <div className="space-y-2.5 rounded-2xl border border-border bg-white p-6 lg:col-span-7">
                {subjects.map((s) => (
                  <div key={s.id} className="flex items-center justify-between rounded-xl border border-border px-4 py-3 text-sm">
                    <div>
                      <p className="font-semibold text-text-primary">{s.name}</p>
                      <p className="text-xs text-text-muted">{s.cycle}</p>
                    </div>
                    <button
                      type="button"
                      onClick={() => toggleSubjectActive(s.id)}
                      className={`rounded-lg px-3 py-1 text-xs font-semibold ${
                        s.active ? 'bg-success-soft text-green-700' : 'bg-surface-muted text-text-muted'
                      }`}
                    >
                      {s.active ? 'Active' : 'Désactivée'}
                    </button>
                  </div>
                ))}
              </div>
              <form
                onSubmit={(e) => {
                  e.preventDefault();
                  if (!newSubName.trim()) return;
                  addSubject(newSubName.trim(), newSubCycle, newSubDesc.trim() || 'Programme officiel CI.');
                  setNewSubName('');
                  setNewSubDesc('');
                }}
                className="h-fit space-y-3 rounded-2xl border border-border bg-white p-6 lg:col-span-5"
              >
                <h3 className="font-['Poppins'] text-base font-bold text-text-primary">Ajouter une matière</h3>
                <input
                  type="text"
                  required
                  value={newSubName}
                  onChange={(e) => setNewSubName(e.target.value)}
                  placeholder="Ex: Économie & Gestion"
                  className="w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                />
                <input
                  type="text"
                  value={newSubCycle}
                  onChange={(e) => setNewSubCycle(e.target.value)}
                  className="w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                />
                <textarea
                  rows={2}
                  value={newSubDesc}
                  onChange={(e) => setNewSubDesc(e.target.value)}
                  placeholder="Description courte..."
                  className="w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                />
                <button
                  type="submit"
                  className="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-interactive px-4 py-2.5 text-sm font-semibold text-white"
                >
                  <Plus className="h-4 w-4" />
                  Ajouter au référentiel
                </button>
              </form>
            </div>
          )}

          {contentSubTab === 'communes' && (
            <div className="rounded-2xl border border-border bg-white p-6">
              <h3 className="font-['Poppins'] text-base font-bold text-text-primary">
                Zones couvertes — District d’Abidjan & périphérie
              </h3>
              <div className="mt-4 grid gap-3 sm:grid-cols-3 lg:grid-cols-4">
                {COMMUNES_ABIDJAN.map((c) => (
                  <div key={c} className="rounded-xl border border-border bg-surface-muted p-3.5 text-sm font-semibold text-text-primary">
                    {c}
                    <p className="mt-0.5 text-xs font-normal text-green-700">Couverture active</p>
                  </div>
                ))}
              </div>
            </div>
          )}

          {contentSubTab === 'blog' && (
            <form
              onSubmit={(e) => {
                e.preventDefault();
                if (!newArtTitle.trim() || !newArtBody.trim()) return;
                addArticle({
                  title: newArtTitle.trim(),
                  category: newArtCat,
                  excerpt: newArtBody.trim().slice(0, 140),
                  content: newArtBody.trim().split('\n').filter(Boolean),
                  author: 'Direction Pédagogique AGED',
                  authorRole: 'Rédaction AGED',
                  readTime: '4 min de lecture',
                });
                setNewArtTitle('');
                setNewArtBody('');
              }}
              className="max-w-2xl space-y-4 rounded-2xl border border-border bg-white p-6"
            >
              <h3 className="font-['Poppins'] text-base font-bold text-text-primary">Publier un article de blog</h3>
              <input
                type="text"
                required
                value={newArtTitle}
                onChange={(e) => setNewArtTitle(e.target.value)}
                placeholder="Titre de l’article..."
                className="w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
              <select
                value={newArtCat}
                onChange={(e) =>
                  setNewArtCat(e.target.value as 'Actualités' | 'Conseils' | 'Réussite scolaire' | 'Orientation')
                }
                className="w-full rounded-xl border border-border-strong bg-white px-3.5 py-2.5 text-sm"
              >
                <option>Actualités</option>
                <option>Conseils</option>
                <option>Réussite scolaire</option>
                <option>Orientation</option>
              </select>
              <textarea
                required
                rows={4}
                value={newArtBody}
                onChange={(e) => setNewArtBody(e.target.value)}
                placeholder="Contenu de l’article (un paragraphe par ligne)..."
                className="w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
              <button
                type="submit"
                className="rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white"
              >
                Publier sur le blog public
              </button>
            </form>
          )}

          {contentSubTab === 'faq' && (
            <form
              onSubmit={(e) => {
                e.preventDefault();
                if (!newFaqQ.trim() || !newFaqA.trim()) return;
                addFaqItem({ category: newFaqCat, question: newFaqQ.trim(), answer: newFaqA.trim() });
                setNewFaqQ('');
                setNewFaqA('');
              }}
              className="max-w-2xl space-y-4 rounded-2xl border border-border bg-white p-6"
            >
              <h3 className="font-['Poppins'] text-base font-bold text-text-primary">Ajouter une question FAQ</h3>
              <select
                value={newFaqCat}
                onChange={(e) =>
                  setNewFaqCat(e.target.value as 'Parents' | 'Répétiteurs' | 'Paiements & Règles AGED')
                }
                className="w-full rounded-xl border border-border-strong bg-white px-3.5 py-2.5 text-sm"
              >
                <option>Parents</option>
                <option>Répétiteurs</option>
                <option>Paiements & Règles AGED</option>
              </select>
              <input
                type="text"
                required
                value={newFaqQ}
                onChange={(e) => setNewFaqQ(e.target.value)}
                placeholder="Question fréquente..."
                className="w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
              <textarea
                required
                rows={3}
                value={newFaqA}
                onChange={(e) => setNewFaqA(e.target.value)}
                placeholder="Réponse officielle AGED..."
                className="w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
              <button
                type="submit"
                className="rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white"
              >
                Ajouter à la FAQ
              </button>
            </form>
          )}

          {contentSubTab === 'testimonials' && (
            <form
              onSubmit={(e) => {
                e.preventDefault();
                if (!newTestParent.trim() || !newTestQuote.trim()) return;
                addTestimonial({
                  parentName: newTestParent.trim(),
                  role: 'Parent vérifié AGED',
                  commune: newTestCommune,
                  studentOutcome: newTestOutcome.trim() || 'Progression notable',
                  quote: newTestQuote.trim(),
                  rating: 5,
                });
                setNewTestParent('');
                setNewTestOutcome('');
                setNewTestQuote('');
              }}
              className="max-w-2xl space-y-4 rounded-2xl border border-border bg-white p-6"
            >
              <h3 className="font-['Poppins'] text-base font-bold text-text-primary">Publier un témoignage vérifié</h3>
              <div className="grid gap-3 sm:grid-cols-2">
                <input
                  type="text"
                  required
                  value={newTestParent}
                  onChange={(e) => setNewTestParent(e.target.value)}
                  placeholder="Nom du parent"
                  className="rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                />
                <select
                  value={newTestCommune}
                  onChange={(e) => setNewTestCommune(e.target.value)}
                  className="rounded-xl border border-border-strong bg-white px-3.5 py-2.5 text-sm"
                >
                  {COMMUNES_ABIDJAN.map((c) => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
              <input
                type="text"
                value={newTestOutcome}
                onChange={(e) => setNewTestOutcome(e.target.value)}
                placeholder="Résultat mesuré (ex: Admis au BAC D Mention Bien)"
                className="w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
              <textarea
                required
                rows={3}
                value={newTestQuote}
                onChange={(e) => setNewTestQuote(e.target.value)}
                placeholder="Témoignage du parent..."
                className="w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
              <button
                type="submit"
                className="rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white"
              >
                Publier sur l’accueil
              </button>
            </form>
          )}
        </div>
      )}

      {/* ADVANCED SETTINGS & AUDIT LOGS (MODULE 17) */}
      {activeTab === 'parametres' && (
        <div className="space-y-6">
          <div className="grid gap-6 lg:grid-cols-12">
            <form
              onSubmit={(e) => {
                e.preventDefault();
                updateSiteSettings(settingsDraft);
              }}
              className="space-y-4 rounded-2xl border border-border bg-white p-6 lg:col-span-7"
            >
              <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                Paramètres généraux & Politique AGED
              </h2>

              <div className="grid gap-4 sm:grid-cols-2">
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Nom de la plateforme</label>
                  <input
                    type="text"
                    value={settingsDraft.siteName}
                    onChange={(e) => setSettingsDraft((s) => ({ ...s, siteName: e.target.value }))}
                    className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Horaires support</label>
                  <input
                    type="text"
                    value={settingsDraft.openingHours}
                    onChange={(e) => setSettingsDraft((s) => ({ ...s, openingHours: e.target.value }))}
                    className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                  />
                </div>
              </div>

              <div className="grid gap-4 sm:grid-cols-3">
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Commission AGED (%)</label>
                  <input
                    type="number"
                    min={5}
                    max={30}
                    value={settingsDraft.commissionRatePercent}
                    onChange={(e) =>
                      setSettingsDraft((s) => ({ ...s, commissionRatePercent: Number(e.target.value) }))
                    }
                    className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 text-sm tabular-nums"
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Couleur primaire</label>
                  <input
                    type="text"
                    value={settingsDraft.primaryColor}
                    onChange={(e) => setSettingsDraft((s) => ({ ...s, primaryColor: e.target.value }))}
                    className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 font-mono text-xs"
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Couleur secondaire</label>
                  <input
                    type="text"
                    value={settingsDraft.secondaryColor}
                    onChange={(e) => setSettingsDraft((s) => ({ ...s, secondaryColor: e.target.value }))}
                    className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 font-mono text-xs"
                  />
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-text-secondary">Bandeau promotionnel actif</label>
                <input
                  type="text"
                  value={settingsDraft.activePromotionText}
                  onChange={(e) =>
                    setSettingsDraft((s) => ({ ...s, activePromotionText: e.target.value }))
                  }
                  className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                />
              </div>

              <div className="space-y-3 rounded-xl bg-surface-muted p-4 text-xs">
                <label className="flex items-center justify-between gap-4 cursor-pointer">
                  <span>
                    <strong className="text-text-primary">Autoriser le paiement partiel (50 / 50)</strong>
                    <br />
                    <span className="text-text-muted">Active la tranche fractionnée avec rappel automatique d’échéance.</span>
                  </span>
                  <input
                    type="checkbox"
                    checked={settingsDraft.allowPartialPayments}
                    onChange={(e) =>
                      setSettingsDraft((s) => ({ ...s, allowPartialPayments: e.target.checked }))
                    }
                    className="h-4 w-4 accent-interactive"
                  />
                </label>

                <label className="flex items-center justify-between gap-4 cursor-pointer border-t border-border pt-3">
                  <span>
                    <strong className="text-text-primary">Messagerie directe Parent ↔ Répétiteur</strong>
                    <br />
                    <span className="text-text-muted">Désactivée par défaut conformément à la charte de médiation AGED.</span>
                  </span>
                  <input
                    type="checkbox"
                    checked={settingsDraft.allowDirectContact}
                    onChange={(e) =>
                      setSettingsDraft((s) => ({ ...s, allowDirectContact: e.target.checked }))
                    }
                    className="h-4 w-4 accent-interactive"
                  />
                </label>
              </div>

              <button
                type="submit"
                className="rounded-xl bg-interactive px-6 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
              >
                Enregistrer la configuration
              </button>
            </form>

            {/* Roles & Backups */}
            <div className="space-y-5 lg:col-span-5">
              <div className="rounded-2xl border border-border bg-white p-6 space-y-3">
                <h3 className="flex items-center gap-2 font-['Poppins'] text-base font-bold text-text-primary">
                  <DatabaseBackup className="h-5 w-5 text-interactive" />
                  Sauvegardes & Sécurité
                </h3>
                <p className="text-xs text-text-secondary">
                  Dernière sauvegarde chiffrée : <strong className="tabular-nums">{siteSettings.lastBackupAt}</strong>
                </p>
                <button
                  type="button"
                  onClick={triggerManualBackup}
                  className="inline-flex items-center gap-2 rounded-xl border border-border bg-surface-muted px-4 py-2.5 text-xs font-semibold text-text-primary hover:border-interactive"
                >
                  <DatabaseBackup className="h-4 w-4 text-interactive" />
                  Lancer une sauvegarde manuelle maintenant
                </button>
              </div>

              <div className="rounded-2xl border border-border bg-white p-6 space-y-3">
                <h3 className="flex items-center gap-2 font-['Poppins'] text-base font-bold text-text-primary">
                  <Shield className="h-5 w-5 text-success" />
                  Matrice des rôles
                </h3>
                <ul className="space-y-2 text-xs text-text-secondary">
                  <li><strong>Parent :</strong> Élèves, réservations, paiements AGED, avis, réclamations.</li>
                  <li><strong>Répétiteur :</strong> Planning, déclaration séances, disponibilités, paie.</li>
                  <li><strong>Administrateur :</strong> Validation CNI/diplômes, finances, médiation, logs.</li>
                </ul>
              </div>
            </div>
          </div>

          {/* Audit Logs */}
          <div className="rounded-2xl border border-border bg-white p-6">
            <h3 className="font-['Poppins'] text-base font-bold text-text-primary">
              Journal des actions & connexions ({activityLogs.length})
            </h3>
            <div className="mt-4 overflow-x-auto">
              <table className="w-full text-left text-xs">
                <thead className="border-b border-border text-text-muted">
                  <tr>
                    <th className="py-2.5 pr-4">Date & Heure</th>
                    <th className="py-2.5 pr-4">Acteur</th>
                    <th className="py-2.5 pr-4">Action</th>
                    <th className="py-2.5 pr-4">Cible</th>
                    <th className="py-2.5 text-right">IP</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-border tabular-nums">
                  {activityLogs.map((log) => (
                    <tr key={log.id}>
                      <td className="py-2.5 pr-4 text-text-muted">{log.createdAt}</td>
                      <td className="py-2.5 pr-4 font-semibold text-text-primary">{log.actor}</td>
                      <td className="py-2.5 pr-4 text-text-secondary">{log.action}</td>
                      <td className="py-2.5 pr-4 font-mono text-interactive">{log.target}</td>
                      <td className="py-2.5 text-right font-mono text-text-muted">{log.ip}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}

      <DocumentPreviewModal doc={previewDoc} onClose={() => setPreviewDoc(null)} />
    </DashboardLayout>
  );
};

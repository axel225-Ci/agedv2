import React, { useMemo, useState } from 'react';
import {
  LayoutDashboard,
  Calendar,
  BookOpen,
  Clock,
  Wallet,
  MessageSquare,
  UserCog,
  CheckCircle2,
  XCircle,
  AlertCircle,
  Plus,
  Trash2,
  Send,
  FileText,
  ShieldCheck,
} from 'lucide-react';
import { DashboardLayout, SidebarNavItem } from '@/components/DashboardLayout';
import { InteractiveCalendar } from '@/components/InteractiveCalendar';
import { StatusBadge } from '@/components/StatusBadge';
import { Avatar } from '@/components/Avatar';
import { DocumentPreviewModal, PreviewDocumentData } from '@/components/DocumentPreviewModal';
import { useAppData } from '@/context/AppDataContext';
import {
  COMMUNES_ABIDJAN,
  JOURS_SEMAINE,
  MATIERES_LISTE,
  NIVEAUX_SCOLAIRES,
  formatFCFA,
} from '@/constants';

export const TutorDashboard: React.FC = () => {
  const {
    tutors,
    bookings,
    calendarEvents,
    payouts,
    messages,
    updateBookingStatus,
    declareSessionCompleted,
    reportSessionAbsence,
    addTutorAvailability,
    removeTutorAvailability,
    updateTutorProfile,
    sendMessage,
  } = useAppData();

  const [activeTab, setActiveTab] = useState('overview');
  const [previewDoc, setPreviewDoc] = useState<PreviewDocumentData | null>(null);

  // Active tutor profile (M. Kouassi Yao Patrick — id 1)
  const tutor = tutors.find((t) => t.id === 1) || tutors[0];
  const myBookings = useMemo(() => bookings.filter((b) => b.tutorId === tutor.id), [bookings, tutor.id]);
  const pendingRequests = myBookings.filter((b) => b.status === 'pending');
  const myEvents = useMemo(
    () => calendarEvents.filter((e) => !e.tutorId || e.tutorId === tutor.id),
    [calendarEvents, tutor.id]
  );
  const myPayouts = useMemo(() => payouts.filter((p) => p.tutorId === tutor.id), [payouts, tutor.id]);
  const myMessages = useMemo(
    () => messages.filter((m) => m.threadType === 'aged_tutor' && m.participantId === tutor.userId),
    [messages, tutor.userId]
  );

  // Availability editor
  const [availDay, setAvailDay] = useState<string>('Mardi');
  const [availStart, setAvailStart] = useState('16:00');
  const [availEnd, setAvailEnd] = useState('19:00');

  // Absence modal state
  const [absenceBookingId, setAbsenceBookingId] = useState<number | null>(null);
  const [absenceDate, setAbsenceDate] = useState('2026-12-10');
  const [absenceReason, setAbsenceReason] = useState('');

  // Messaging state
  const [msgText, setMsgText] = useState('');

  // Profile editor state
  const [bio, setBio] = useState(tutor.bio);
  const [hourlyRate, setHourlyRate] = useState(tutor.hourlyRate);
  const [experienceYears, setExperienceYears] = useState(tutor.experienceYears);
  const [commune, setCommune] = useState(tutor.commune);
  const [quartier, setQuartier] = useState(tutor.quartier);
  const [selectedSubjects, setSelectedSubjects] = useState<string[]>(tutor.subjects);
  const [selectedLevels, setSelectedLevels] = useState<string[]>(tutor.gradeLevels);
  const [languagesText, setLanguagesText] = useState(tutor.languages.join(', '));
  const [diplomasText, setDiplomasText] = useState(tutor.diplomas.join('\n'));

  const navItems: SidebarNavItem[] = [
    { id: 'overview', label: 'Tableau de bord', icon: LayoutDashboard },
    { id: 'planning', label: 'Mon planning', icon: Calendar },
    { id: 'cours', label: 'Mes élèves & Cours', icon: BookOpen, badge: pendingRequests.length },
    { id: 'disponibilites', label: 'Disponibilités', icon: Clock },
    { id: 'revenus', label: 'Mes revenus AGED', icon: Wallet },
    { id: 'messagerie', label: 'Messagerie AGED', icon: MessageSquare },
    { id: 'profil', label: 'Mon profil & Pièces', icon: UserCog },
  ];

  const handleSaveProfile = (e: React.FormEvent) => {
    e.preventDefault();
    updateTutorProfile(tutor.id, {
      bio: bio.trim(),
      shortBio: bio.trim().slice(0, 130),
      hourlyRate,
      experienceYears,
      commune,
      quartier: quartier.trim(),
      subjects: selectedSubjects,
      gradeLevels: selectedLevels,
      languages: languagesText.split(',').map((s) => s.trim()).filter(Boolean),
      diplomas: diplomasText.split('\n').map((s) => s.trim()).filter(Boolean),
    });
  };

  const handleSendMessage = (e: React.FormEvent) => {
    e.preventDefault();
    if (!msgText.trim()) return;
    sendMessage({
      threadType: 'aged_tutor',
      participantId: tutor.userId,
      participantName: tutor.name,
      senderRole: 'repetiteur',
      senderName: tutor.name,
      content: msgText.trim(),
    });
    setMsgText('');
  };

  return (
    <DashboardLayout
      roleLabel="Espace Répétiteur"
      items={navItems}
      activeTab={activeTab}
      onSelectTab={setActiveTab}
    >
      {/* OVERVIEW */}
      {activeTab === 'overview' && (
        <div className="space-y-6">
          <div className="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-white p-4 sm:p-6 sm:flex-row sm:items-center">
            <div className="flex min-w-0 items-center gap-4">
              <Avatar src={tutor.avatarUrl} name={tutor.name} size="lg" />
              <div className="min-w-0 flex-1">
                <div className="flex flex-wrap items-center gap-2">
                  <h2 className="font-['Poppins'] text-xl sm:text-2xl font-bold text-text-primary break-words">
                    Bonjour M. Kouassi
                  </h2>
                  <StatusBadge
                    label={
                      tutor.validationStatus === 'validated'
                        ? 'Compte Validé AGED'
                        : 'Validation en attente'
                    }
                    variant={tutor.validationStatus === 'validated' ? 'success' : 'warning'}
                  />
                </div>
                <p className="mt-1 text-sm text-text-secondary break-words">
                  {tutor.subjects.join(' · ')} — {tutor.commune}, {tutor.quartier}
                </p>
              </div>
            </div>
            <button
              type="button"
              onClick={() => setActiveTab('cours')}
              className="w-full sm:w-auto rounded-xl bg-interactive px-4 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover whitespace-nowrap"
            >
              Déclarer une séance
            </button>
          </div>

          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {[
              { label: 'Élèves actifs', value: String(myBookings.filter((b) => b.status === 'active').length), sub: `${tutor.studentsCount} élèves suivis au total` },
              {
                label: 'Séances déclarées',
                value: String(myBookings.reduce((sum, b) => sum + b.completedSessions, 0)),
                sub: 'Heures validées ce trimestre',
              },
              {
                label: 'Revenus nets (Nov.)',
                value: formatFCFA(myPayouts[0]?.netAmount || 187000),
                sub: 'Versé par AGED via Wave',
              },
              {
                label: 'Note moyenne',
                value: `${tutor.rating.toFixed(1)} / 5`,
                sub: `Basée sur ${tutor.reviewCount} avis parents`,
              },
            ].map((kpi) => (
              <div key={kpi.label} className="rounded-2xl border border-border bg-white p-5">
                <p className="text-xs font-medium text-text-muted">{kpi.label}</p>
                <p className="mt-2 font-['Poppins'] text-2xl font-extrabold text-text-primary tabular-nums">
                  {kpi.value}
                </p>
                <p className="mt-1 text-xs text-text-muted">{kpi.sub}</p>
              </div>
            ))}
          </div>

          {/* Pending Requests */}
          <div className="rounded-2xl border border-border bg-white p-6">
            <h3 className="text-base font-bold text-text-primary">
              Demandes de cours en attente ({pendingRequests.length})
            </h3>
            {pendingRequests.length === 0 ? (
              <p className="mt-3 text-sm text-text-muted">
                Aucune nouvelle demande en attente de confirmation.
              </p>
            ) : (
              <div className="mt-4 space-y-3">
                {pendingRequests.map((req) => (
                  <div
                    key={req.id}
                    className="flex flex-col justify-between gap-4 rounded-xl border border-amber-200 bg-amber-50/50 p-4 sm:flex-row sm:items-center"
                  >
                    <div>
                      <p className="text-xs font-mono font-semibold text-interactive">{req.reference}</p>
                      <p className="text-sm font-bold text-text-primary">
                        {req.studentName} ({req.studentLevel}) — {req.subject}
                      </p>
                      <p className="text-xs text-text-secondary">
                        {req.commune} · {req.frequency} · Début le {req.startDate} à {req.timeSlot}
                      </p>
                    </div>
                    <div className="flex items-center gap-2 shrink-0">
                      <button
                        type="button"
                        onClick={() => updateBookingStatus(req.id, 'active', tutor.name)}
                        className="inline-flex items-center gap-1.5 rounded-lg bg-success px-3.5 py-2 text-xs font-semibold text-white hover:bg-success/90"
                      >
                        <CheckCircle2 className="h-3.5 w-3.5" />
                        Accepter
                      </button>
                      <button
                        type="button"
                        onClick={() => updateBookingStatus(req.id, 'cancelled', tutor.name)}
                        className="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-white px-3.5 py-2 text-xs font-semibold text-red-600 hover:bg-danger-soft"
                      >
                        <XCircle className="h-3.5 w-3.5" />
                        Refuser
                      </button>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>
        </div>
      )}

      {/* PLANNING */}
      {activeTab === 'planning' && (
        <InteractiveCalendar
          events={myEvents}
          title="Mon planning enseignant (Cours, Disponibilités, Absences & Vacances)"
        />
      )}

      {/* STUDENTS & SESSIONS */}
      {activeTab === 'cours' && (
        <div className="space-y-4">
          <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
            Mes élèves suivis & actions de séance ({myBookings.length})
          </h2>

          {myBookings.map((b) => (
            <div
              key={b.id}
              className="rounded-2xl border border-border bg-white p-5 flex flex-col justify-between gap-4 lg:flex-row lg:items-center"
            >
              <div className="space-y-1">
                <div className="flex flex-wrap items-center gap-2">
                  <span className="font-mono text-xs font-semibold text-interactive">{b.reference}</span>
                  <StatusBadge
                    label={
                      b.status === 'active'
                        ? 'En cours'
                        : b.status === 'pending'
                        ? 'À confirmer'
                        : b.status === 'completed'
                        ? 'Terminé'
                        : 'Annulé'
                    }
                    variant={
                      b.status === 'active'
                        ? 'success'
                        : b.status === 'pending'
                        ? 'warning'
                        : b.status === 'completed'
                        ? 'info'
                        : 'danger'
                    }
                  />
                </div>
                <p className="text-base font-bold text-text-primary">
                  {b.studentName} ({b.studentLevel}) — {b.subject}
                </p>
                <p className="text-xs text-text-secondary">
                  Famille : {b.parentName} · {b.commune} · {b.frequency}
                </p>
                <p className="text-xs font-semibold text-text-primary tabular-nums">
                  Avancement : {b.completedSessions} / {b.sessionsCount} séances effectuées ({b.completedSessions * b.hoursPerSession}h)
                </p>
              </div>

              <div className="flex flex-wrap items-center gap-2 shrink-0">
                {b.status === 'pending' ? (
                  <>
                    <button
                      type="button"
                      onClick={() => updateBookingStatus(b.id, 'active', tutor.name)}
                      className="inline-flex items-center gap-1.5 rounded-lg bg-success px-3.5 py-2 text-xs font-semibold text-white hover:bg-success/90"
                    >
                      <CheckCircle2 className="h-3.5 w-3.5" />
                      Accepter la demande
                    </button>
                    <button
                      type="button"
                      onClick={() => updateBookingStatus(b.id, 'cancelled', tutor.name)}
                      className="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3.5 py-2 text-xs font-semibold text-red-600 hover:bg-danger-soft"
                    >
                      <XCircle className="h-3.5 w-3.5" />
                      Refuser
                    </button>
                  </>
                ) : (
                  <>
                    <button
                      type="button"
                      disabled={b.completedSessions >= b.sessionsCount}
                      onClick={() => declareSessionCompleted(b.id, tutor.name)}
                      className="inline-flex items-center gap-1.5 rounded-lg bg-interactive px-3.5 py-2 text-xs font-semibold text-white hover:bg-interactive-hover disabled:opacity-40"
                    >
                      <CheckCircle2 className="h-3.5 w-3.5" />
                      Déclarer un cours effectué
                    </button>
                    <button
                      type="button"
                      onClick={() => setAbsenceBookingId(b.id)}
                      className="inline-flex items-center gap-1.5 rounded-lg border border-amber-300 bg-amber-50 px-3.5 py-2 text-xs font-semibold text-amber-900 hover:bg-amber-100"
                    >
                      <AlertCircle className="h-3.5 w-3.5" />
                      Signaler une absence
                    </button>
                  </>
                )}
              </div>
            </div>
          ))}

          {absenceBookingId !== null && (
            <div
              className="fixed inset-0 z-50 flex items-center justify-center bg-text-primary/45 p-4"
              role="dialog"
              aria-modal="true"
            >
              <form
                onSubmit={(e) => {
                  e.preventDefault();
                  reportSessionAbsence(
                    absenceBookingId,
                    absenceDate,
                    absenceReason || 'Absence signalée pour reprogrammation',
                    tutor.name
                  );
                  setAbsenceBookingId(null);
                  setAbsenceReason('');
                }}
                className="w-full max-w-md space-y-4 rounded-2xl border border-border bg-white p-6 shadow-xl"
              >
                <h3 className="font-['Poppins'] text-lg font-bold text-text-primary">
                  Signaler une absence à AGED
                </h3>
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Date concernée</label>
                  <input
                    type="date"
                    required
                    value={absenceDate}
                    onChange={(e) => setAbsenceDate(e.target.value)}
                    className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                  />
                </div>
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Motif & proposition de rattrapage</label>
                  <textarea
                    required
                    rows={3}
                    value={absenceReason}
                    onChange={(e) => setAbsenceReason(e.target.value)}
                    placeholder="Ex: Empêchement médical, rattrapage proposé samedi à 10h00."
                    className="mt-1 w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                  />
                </div>
                <div className="flex justify-end gap-2">
                  <button
                    type="button"
                    onClick={() => setAbsenceBookingId(null)}
                    className="rounded-lg border border-border px-4 py-2 text-xs font-semibold text-text-secondary"
                  >
                    Annuler
                  </button>
                  <button
                    type="submit"
                    className="rounded-lg bg-interactive px-4 py-2 text-xs font-semibold text-white hover:bg-interactive-hover"
                  >
                    Notifier AGED
                  </button>
                </div>
              </form>
            </div>
          )}
        </div>
      )}

      {/* AVAILABILITIES */}
      {activeTab === 'disponibilites' && (
        <div className="grid gap-6 lg:grid-cols-12">
          <div className="space-y-3 rounded-2xl border border-border bg-white p-6 lg:col-span-7">
            <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
              Mes créneaux hebdomadaires ({tutor.availabilities.length})
            </h2>
            {tutor.availabilities.map((slot) => (
              <div
                key={slot.id}
                className="flex items-center justify-between rounded-xl border border-border bg-surface-muted px-4 py-3 text-sm"
              >
                <div>
                  <p className="font-semibold text-text-primary">{slot.day}</p>
                  <p className="text-xs text-text-muted tabular-nums">
                    De {slot.startTime} à {slot.endTime}
                  </p>
                </div>
                <button
                  type="button"
                  onClick={() => removeTutorAvailability(tutor.id, slot.id)}
                  aria-label={`Supprimer ${slot.day}`}
                  className="rounded-lg border border-red-200 p-2 text-red-600 hover:bg-danger-soft"
                >
                  <Trash2 className="h-4 w-4" />
                </button>
              </div>
            ))}
          </div>

          <form
            onSubmit={(e) => {
              e.preventDefault();
              addTutorAvailability(tutor.id, {
                day: availDay,
                startTime: availStart,
                endTime: availEnd,
              });
            }}
            className="h-fit space-y-4 rounded-2xl border border-border bg-white p-6 lg:col-span-5"
          >
            <h3 className="font-['Poppins'] text-base font-bold text-text-primary">
              Ajouter un créneau
            </h3>
            <div>
              <label className="block text-xs font-semibold text-text-secondary">Jour</label>
              <select
                value={availDay}
                onChange={(e) => setAvailDay(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3 py-2.5 text-sm"
              >
                {JOURS_SEMAINE.map((j) => (
                  <option key={j} value={j}>{j}</option>
                ))}
              </select>
            </div>
            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Heure début</label>
                <input
                  type="time"
                  value={availStart}
                  onChange={(e) => setAvailStart(e.target.value)}
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3 py-2 text-sm tabular-nums"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Heure fin</label>
                <input
                  type="time"
                  value={availEnd}
                  onChange={(e) => setAvailEnd(e.target.value)}
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3 py-2 text-sm tabular-nums"
                />
              </div>
            </div>
            <button
              type="submit"
              className="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-interactive px-4 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
            >
              <Plus className="h-4 w-4" />
              Ajouter cette disponibilité
            </button>
          </form>
        </div>
      )}

      {/* PAYOUTS / REVENUES */}
      {activeTab === 'revenus' && (
        <div className="rounded-2xl border border-border bg-white p-6">
          <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
            Historique de mes revenus versés par AGED
          </h2>
          <p className="mt-1 text-xs text-text-muted">
            Rémunérations centralisées et garanties par AGED chaque fin de mois (Wave, Orange Money, MTN MoMo).
          </p>

          <div className="mt-5 overflow-x-auto">
            <table className="w-full text-left text-sm">
              <thead className="border-b border-border text-xs text-text-muted">
                <tr>
                  <th className="py-3 pr-4">Période & Référence</th>
                  <th className="py-3 pr-4 text-right">Heures</th>
                  <th className="py-3 pr-4 text-right">Brut</th>
                  <th className="py-3 pr-4 text-right">Net versé</th>
                  <th className="py-3 pr-4 text-right">Statut</th>
                  <th className="py-3 text-right">Fiche de paie</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-border tabular-nums">
                {myPayouts.map((p) => (
                  <tr key={p.id}>
                    <td className="py-3.5 pr-4">
                      <p className="font-semibold text-text-primary">{p.period}</p>
                      <p className="font-mono text-xs text-text-muted">{p.reference} · {p.paidAt}</p>
                    </td>
                    <td className="py-3.5 pr-4 text-right">
                      {p.hoursTotal}h ({p.sessionsCompleted} séances)
                    </td>
                    <td className="py-3.5 pr-4 text-right text-text-secondary">{formatFCFA(p.grossAmount)}</td>
                    <td className="py-3.5 pr-4 text-right font-bold text-success">
                      {formatFCFA(p.netAmount)}
                    </td>
                    <td className="py-3.5 pr-4 text-right">
                      <StatusBadge
                        label={p.status === 'paid' ? 'Versé' : 'Programmé'}
                        variant={p.status === 'paid' ? 'success' : 'info'}
                      />
                    </td>
                    <td className="py-3.5 text-right">
                      <button
                        type="button"
                        onClick={() =>
                          setPreviewDoc({
                            type: 'Fiche de paie répétiteur',
                            reference: p.reference,
                            date: p.paidAt,
                            recipientName: p.tutorName,
                            recipientMeta: `${tutor.commune} · ${tutor.phone}`,
                            subjectLine: `Récapitulatif d’honoraires AGED — ${p.period}`,
                            rows: [
                              { label: 'Séances validées', value: `${p.sessionsCompleted} séances` },
                              { label: 'Volume horaire total', value: `${p.hoursTotal} heures` },
                              { label: 'Montant brut des cours', value: formatFCFA(p.grossAmount) },
                              { label: 'Frais de gestion & médiation AGED (15 %)', value: `- ${formatFCFA(p.agedFee)}` },
                              { label: 'Mode de versement', value: p.method.toUpperCase() },
                            ],
                            totalLabel: 'Net à percevoir',
                            totalAmount: p.netAmount,
                            footerNote:
                              'Fiche récapitulative émise par la direction financière AGED Côte d’Ivoire.',
                          })
                        }
                        className="inline-flex items-center gap-1 rounded-lg border border-border px-3 py-1.5 text-xs font-semibold text-interactive hover:bg-brand-soft"
                      >
                        <FileText className="h-3.5 w-3.5" />
                        PDF
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      )}

      {/* MESSAGING */}
      {activeTab === 'messagerie' && (
        <div className="rounded-2xl border border-border bg-white overflow-hidden">
          <div className="border-b border-border bg-brand-soft/70 px-6 py-4">
            <p className="text-sm font-bold text-text-primary">
              Messagerie officielle : Coordination AGED ↔ Répétiteur
            </p>
            <p className="mt-1 text-xs text-text-secondary">
              Échangez avec la coordination AGED pour vos plannings, reports de séances et paiements.
            </p>
          </div>
          <div className="max-h-[420px] space-y-3 overflow-y-auto p-6 bg-surface-muted">
            {myMessages.map((m) => {
              const isMe = m.senderRole === 'repetiteur';
              return (
                <div key={m.id} className={`flex ${isMe ? 'justify-end' : 'justify-start'}`}>
                  <div
                    className={`max-w-lg rounded-2xl px-4 py-3 text-sm ${
                      isMe
                        ? 'bg-interactive text-white'
                        : 'border border-border bg-white text-text-primary'
                    }`}
                  >
                    <p className={`text-[11px] font-semibold ${isMe ? 'text-blue-200' : 'text-interactive'}`}>
                      {m.senderName} · {m.createdAt}
                    </p>
                    <p className="mt-1 leading-relaxed">{m.content}</p>
                  </div>
                </div>
              );
            })}
          </div>
          <form onSubmit={handleSendMessage} className="flex gap-2 border-t border-border bg-white p-4">
            <input
              type="text"
              value={msgText}
              onChange={(e) => setMsgText(e.target.value)}
              placeholder="Répondre à la coordination AGED..."
              className="flex-1 rounded-xl border border-border-strong px-4 py-2.5 text-sm"
            />
            <button
              type="submit"
              className="inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
            >
              <Send className="h-4 w-4" />
              Envoyer
            </button>
          </form>
        </div>
      )}

      {/* PROFILE & DOCUMENTS */}
      {activeTab === 'profil' && (
        <div className="grid gap-6 lg:grid-cols-12">
          <form
            onSubmit={handleSaveProfile}
            className="min-w-0 space-y-4 rounded-2xl border border-border bg-white p-4 sm:p-6 lg:col-span-8"
          >
            <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
              Modifier mon profil pédagogique
            </h2>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Biographie complète</label>
              <textarea
                rows={4}
                value={bio}
                onChange={(e) => setBio(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>

            <div className="grid gap-4 sm:grid-cols-3">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Tarif (FCFA / h)</label>
                <input
                  type="number"
                  step={500}
                  value={hourlyRate}
                  onChange={(e) => setHourlyRate(Number(e.target.value))}
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3 py-2 text-sm tabular-nums"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Expérience (ans)</label>
                <input
                  type="number"
                  value={experienceYears}
                  onChange={(e) => setExperienceYears(Number(e.target.value))}
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3 py-2 text-sm tabular-nums"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Langues parlées</label>
                <input
                  type="text"
                  value={languagesText}
                  onChange={(e) => setLanguagesText(e.target.value)}
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                />
              </div>
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Commune</label>
                <select
                  value={commune}
                  onChange={(e) => setCommune(e.target.value)}
                  className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3 py-2 text-sm"
                >
                  {COMMUNES_ABIDJAN.map((c) => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Quartier</label>
                <input
                  type="text"
                  value={quartier}
                  onChange={(e) => setQuartier(e.target.value)}
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3 py-2 text-sm"
                />
              </div>
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Matières enseignées</label>
              <div className="mt-1.5 flex flex-wrap gap-1.5">
                {MATIERES_LISTE.slice(0, 8).map((sub) => (
                  <button
                    key={sub}
                    type="button"
                    onClick={() =>
                      setSelectedSubjects((prev) =>
                        prev.includes(sub) ? prev.filter((x) => x !== sub) : [...prev, sub]
                      )
                    }
                    className={`rounded-md border px-2.5 py-1 text-xs font-medium ${
                      selectedSubjects.includes(sub)
                        ? 'border-interactive bg-interactive text-white'
                        : 'border-border bg-white text-text-secondary'
                    }`}
                  >
                    {sub}
                  </button>
                ))}
              </div>
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Niveaux enseignés</label>
              <div className="mt-1.5 flex flex-wrap gap-1.5">
                {NIVEAUX_SCOLAIRES.map((lvl) => (
                  <button
                    key={lvl}
                    type="button"
                    onClick={() =>
                      setSelectedLevels((prev) =>
                        prev.includes(lvl) ? prev.filter((x) => x !== lvl) : [...prev, lvl]
                      )
                    }
                    className={`rounded-md border px-2.5 py-1 text-xs font-medium ${
                      selectedLevels.includes(lvl)
                        ? 'border-interactive bg-interactive text-white'
                        : 'border-border bg-white text-text-secondary'
                    }`}
                  >
                    {lvl}
                  </button>
                ))}
              </div>
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Diplômes (un par ligne)</label>
              <textarea
                rows={2}
                value={diplomasText}
                onChange={(e) => setDiplomasText(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2 text-sm"
              />
            </div>

            <button
              type="submit"
              className="rounded-xl bg-interactive px-6 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
            >
              Enregistrer mon profil
            </button>
          </form>

          <div className="min-w-0 h-fit space-y-4 rounded-2xl border border-border bg-white p-4 sm:p-6 lg:col-span-4">
            <h3 className="flex items-center gap-2 font-['Poppins'] text-base font-bold text-text-primary">
              <ShieldCheck className="h-5 w-5 text-success" />
              Pièces justificatives (CV, Diplômes, CNI)
            </h3>
            <div className="space-y-3">
              {tutor.documents.map((doc) => (
                <div key={doc.type} className="rounded-xl border border-border bg-surface-muted p-3.5 text-xs">
                  <div className="flex items-center justify-between">
                    <span className="font-bold text-text-primary">{doc.type}</span>
                    <StatusBadge
                      label={doc.verified ? 'Vérifié' : 'En attente'}
                      variant={doc.verified ? 'success' : 'warning'}
                    />
                  </div>
                  <p className="mt-1.5 text-text-secondary truncate">{doc.fileName}</p>
                  <p className="mt-0.5 text-[11px] text-text-muted">Déposé le {doc.uploadedAt}</p>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}

      <DocumentPreviewModal doc={previewDoc} onClose={() => setPreviewDoc(null)} />
    </DashboardLayout>
  );
};

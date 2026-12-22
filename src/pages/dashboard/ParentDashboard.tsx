import React, { useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import {
  LayoutDashboard,
  Users,
  Calendar,
  CreditCard,
  Star,
  MessageSquare,
  AlertTriangle,
  Settings,
  Plus,
  Edit3,
  Trash2,
  FileText,
  Lock,
  Send,
  ShieldCheck,
  CheckCircle2,
  Search,
} from 'lucide-react';
import { DashboardLayout, SidebarNavItem } from '@/components/DashboardLayout';
import { InteractiveCalendar } from '@/components/InteractiveCalendar';
import { StatusBadge } from '@/components/StatusBadge';
import { DocumentPreviewModal, PreviewDocumentData } from '@/components/DocumentPreviewModal';
import { Avatar } from '@/components/Avatar';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import {
  CLASSES_DETAILLEES,
  COMMUNES_ABIDJAN,
  MATIERES_LISTE,
  MOTIFS_RECLAMATION,
  MOYENS_PAIEMENT,
  formatFCFA,
} from '@/constants';
import { ClaimCategory, PaymentMethod, ReviewCriteria, Student } from '@/types';

export const ParentDashboard: React.FC = () => {
  const [searchParams, setSearchParams] = useSearchParams();
  const initialTab = searchParams.get('tab') || 'overview';
  const payBookingParam = searchParams.get('payBooking');

  const { user, updateCurrentUser } = useAuth();
  const {
    students,
    bookings,
    calendarEvents,
    payments,
    reviews,
    claims,
    messages,
    siteSettings,
    addStudent,
    updateStudent,
    deleteStudent,
    submitPayment,
    addReview,
    createClaim,
    sendMessage,
    updateParentUser,
  } = useAppData();

  const [activeTab, setActiveTab] = useState<string>(initialTab);
  const [previewDoc, setPreviewDoc] = useState<PreviewDocumentData | null>(null);

  const parentId = user?.id || 101;
  const myStudents = useMemo(() => students.filter((s) => s.parentId === parentId), [students, parentId]);
  const myBookings = useMemo(() => bookings.filter((b) => b.parentId === parentId), [bookings, parentId]);
  const myPayments = useMemo(() => payments.filter((p) => p.parentId === parentId), [payments, parentId]);
  const myClaims = useMemo(() => claims.filter((c) => c.parentId === parentId), [claims, parentId]);
  const myReviews = useMemo(() => reviews.filter((r) => r.parentId === parentId), [reviews, parentId]);
  const myEvents = useMemo(
    () => calendarEvents.filter((e) => !e.parentId || e.parentId === parentId),
    [calendarEvents, parentId]
  );
  const myMessages = useMemo(
    () => messages.filter((m) => m.threadType === 'parent_aged' && m.participantId === parentId),
    [messages, parentId]
  );

  // Student form state
  const [editingStudent, setEditingStudent] = useState<Student | null>(null);
  const [stFirst, setStFirst] = useState('');
  const [stLast, setStLast] = useState('');
  const [stGender, setStGender] = useState<'M' | 'F'>('M');
  const [stAge, setStAge] = useState(13);
  const [stLevel, setStLevel] = useState<string>('3ème (BEPC)');
  const [stSchool, setStSchool] = useState('');
  const [stDiff, setStDiff] = useState('');
  const [stSubjects, setStSubjects] = useState<string[]>(['Mathématiques']);

  // Payment checkout state
  const unpaidBookings = myBookings.filter((b) => b.paidAmount < b.totalAmount);
  const [payBookingId, setPayBookingId] = useState<number>(
    Number(payBookingParam) || unpaidBookings[0]?.id || myBookings[0]?.id || 502
  );
  const [payMethod, setPayMethod] = useState<PaymentMethod>('wave');
  const [payPhone, setPayPhone] = useState(user?.phone || '+225 07 48 92 15 30');
  const [payType, setPayType] = useState<'full' | 'partial'>('full');

  // Review state
  const [revBookingId, setRevBookingId] = useState<number>(myBookings[0]?.id || 501);
  const [criteria, setCriteria] = useState<ReviewCriteria>({
    punctuality: 5,
    pedagogy: 5,
    respect: 5,
    communication: 5,
  });
  const [revComment, setRevComment] = useState('');

  // Claim state
  const [claimBookingId, setClaimBookingId] = useState<number>(myBookings[0]?.id || 502);
  const [claimCategory, setClaimCategory] = useState<ClaimCategory>('Retard');
  const [claimDesc, setClaimDesc] = useState('');

  // Messaging state
  const [msgText, setMsgText] = useState('');

  // Profile Settings state
  const [profFirst, setProfFirst] = useState(user?.firstName || 'Aminata');
  const [profLast, setProfLast] = useState(user?.lastName || 'Ouattara');
  const [profPhone, setProfPhone] = useState(user?.phone || '+225 07 48 92 15 30');
  const [profEmail, setProfEmail] = useState(user?.email || 'aminata.ouattara@aged-ci.example');
  const [profCommune, setProfCommune] = useState(user?.commune || 'Cocody');
  const [profQuartier, setProfQuartier] = useState(user?.quartier || 'Riviera 2');
  const [profAddress, setProfAddress] = useState(
    user?.address || 'Rue des Jardins, Villa 14, Cocody Riviera 2'
  );

  const switchTab = (id: string) => {
    setActiveTab(id);
    setSearchParams({ tab: id });
  };

  const navItems: SidebarNavItem[] = [
    { id: 'overview', label: 'Tableau de bord', icon: LayoutDashboard },
    { id: 'eleves', label: 'Mes élèves', icon: Users, badge: myStudents.length },
    { id: 'reservations', label: 'Réservations & Planning', icon: Calendar, badge: myBookings.length },
    {
      id: 'paiements',
      label: 'Paiements & Documents',
      icon: CreditCard,
      badge: unpaidBookings.length,
    },
    { id: 'avis', label: 'Avis répétiteurs', icon: Star },
    { id: 'messagerie', label: 'Messagerie AGED', icon: MessageSquare },
    {
      id: 'reclamations',
      label: 'Réclamations',
      icon: AlertTriangle,
      badge: myClaims.filter((c) => c.status !== 'resolved').length,
    },
    { id: 'parametres', label: 'Paramètres', icon: Settings },
  ];

  const handleSaveStudent = (e: React.FormEvent) => {
    e.preventDefault();
    if (!stFirst.trim() || !stLast.trim()) return;
    if (editingStudent) {
      updateStudent(editingStudent.id, {
        firstName: stFirst.trim(),
        lastName: stLast.trim(),
        gender: stGender,
        age: stAge,
        gradeLevel: stLevel,
        school: stSchool.trim(),
        difficulties: stDiff.trim(),
        desiredSubjects: stSubjects,
      });
      setEditingStudent(null);
    } else {
      addStudent({
        parentId,
        firstName: stFirst.trim(),
        lastName: stLast.trim(),
        gender: stGender,
        age: stAge,
        gradeLevel: stLevel,
        school: stSchool.trim() || 'Établissement à Abidjan',
        difficulties: stDiff.trim() || 'Soutien général et méthodologie.',
        desiredSubjects: stSubjects.length > 0 ? stSubjects : ['Mathématiques'],
      });
    }
    setStFirst('');
    setStLast('');
    setStSchool('');
    setStDiff('');
  };

  const startEditStudent = (st: Student) => {
    setEditingStudent(st);
    setStFirst(st.firstName);
    setStLast(st.lastName);
    setStGender(st.gender);
    setStAge(st.age);
    setStLevel(st.gradeLevel);
    setStSchool(st.school);
    setStDiff(st.difficulties);
    setStSubjects(st.desiredSubjects);
  };

  const selectedPayBooking = myBookings.find((b) => b.id === payBookingId) || unpaidBookings[0];
  const remainingDue = selectedPayBooking
    ? Math.max(0, selectedPayBooking.totalAmount - selectedPayBooking.paidAmount)
    : 0;
  const amountToCharge =
    payType === 'partial' && siteSettings.allowPartialPayments
      ? Math.round(remainingDue / 2)
      : remainingDue;

  const handlePaymentSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!selectedPayBooking || amountToCharge <= 0) return;
    submitPayment({
      bookingId: selectedPayBooking.id,
      amount: amountToCharge,
      method: payMethod,
      phoneNumber: payPhone,
      paymentType: payType,
      parentName: user?.name || 'Mme Aminata Ouattara',
    });
  };

  const handleReviewSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const b = myBookings.find((x) => x.id === revBookingId);
    if (!b || !revComment.trim()) return;
    addReview({
      bookingId: b.id,
      tutorId: b.tutorId,
      tutorName: b.tutorName,
      parentId,
      parentName: user?.name || 'Mme Aminata Ouattara',
      parentCommune: `${user?.commune || 'Cocody'} ${user?.quartier || ''}`.trim(),
      subject: b.subject,
      criteria,
      comment: revComment.trim(),
    });
    setRevComment('');
  };

  const handleClaimSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const b = myBookings.find((x) => x.id === claimBookingId);
    if (!b || !claimDesc.trim()) return;
    createClaim({
      bookingId: b.id,
      bookingRef: b.reference,
      parentId,
      parentName: user?.name || 'Mme Aminata Ouattara',
      tutorName: b.tutorName,
      category: claimCategory,
      description: claimDesc.trim(),
    });
    setClaimDesc('');
  };

  const handleSendMessage = (e: React.FormEvent) => {
    e.preventDefault();
    if (!msgText.trim()) return;
    sendMessage({
      threadType: 'parent_aged',
      participantId: parentId,
      participantName: user?.name || 'Parent AGED',
      senderRole: 'parent',
      senderName: user?.name || 'Parent AGED',
      content: msgText.trim(),
    });
    setMsgText('');
  };

  const handleSaveProfile = (e: React.FormEvent) => {
    e.preventDefault();
    const patch = {
      firstName: profFirst.trim(),
      lastName: profLast.trim(),
      name: `${profFirst.trim()} ${profLast.trim()}`,
      phone: profPhone.trim(),
      email: profEmail.trim(),
      commune: profCommune,
      quartier: profQuartier.trim(),
      address: profAddress.trim(),
    };
    updateCurrentUser(patch);
    updateParentUser(parentId, patch);
  };

  return (
    <DashboardLayout
      roleLabel="Espace Parent"
      items={navItems}
      activeTab={activeTab}
      onSelectTab={switchTab}
    >
      {/* OVERVIEW TAB */}
      {activeTab === 'overview' && (
        <div className="space-y-6">
          <div className="flex flex-col justify-between gap-4 rounded-2xl border border-border bg-white p-4 sm:p-6 sm:flex-row sm:items-center">
            <div className="min-w-0">
              <p className="text-xs font-semibold text-interactive">Bienvenue dans votre espace famille</p>
              <h2 className="mt-1 font-['Poppins'] text-xl sm:text-2xl font-bold text-text-primary break-words">
                Bonjour, {user?.name || 'Mme Aminata Ouattara'}
              </h2>
              <p className="mt-1 text-sm text-text-secondary">
                Suivez les cours de vos enfants, vos factures et vos échanges avec l’équipe AGED.
              </p>
            </div>
            <Link
              to="/accueil#tutors-title"
              className="inline-flex w-full justify-center sm:w-auto items-center gap-2 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover whitespace-nowrap shrink-0"
            >
              <Search className="h-4 w-4" />
              Réserver un répétiteur
            </Link>
          </div>

          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {[
              { label: 'Élèves inscrits', value: String(myStudents.length), sub: 'Profils pédagogiques actifs' },
              {
                label: 'Réservations actives',
                value: String(myBookings.filter((b) => b.status === 'active' || b.status === 'pending').length),
                sub: 'Cours encadrés par AGED',
              },
              {
                label: 'Prochains cours',
                value: String(myEvents.filter((e) => e.type === 'course').length),
                sub: 'Planifiés ce mois-ci',
              },
              {
                label: 'Solde restant à régler',
                value: formatFCFA(
                  myBookings.reduce((sum, b) => sum + Math.max(0, b.totalAmount - b.paidAmount), 0)
                ),
                sub: unpaidBookings.length === 0 ? 'Tous vos paiements sont à jour' : `${unpaidBookings.length} échéance(s) en attente`,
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

          <div className="grid gap-6 lg:grid-cols-12">
            <div className="rounded-2xl border border-border bg-white p-6 lg:col-span-7">
              <div className="flex items-center justify-between">
                <h3 className="text-base font-bold text-text-primary">Prochains cours planifiés</h3>
                <button
                  type="button"
                  onClick={() => switchTab('reservations')}
                  className="text-xs font-semibold text-interactive hover:underline"
                >
                  Ouvrir le calendrier
                </button>
              </div>
              <div className="mt-4 divide-y divide-border">
                {myEvents
                  .filter((e) => e.type === 'course')
                  .slice(0, 4)
                  .map((evt) => (
                    <div key={evt.id} className="flex items-center justify-between gap-4 py-3.5 text-sm">
                      <div>
                        <p className="font-semibold text-text-primary">{evt.title}</p>
                        <p className="text-xs text-text-muted">
                          {evt.tutorName} · {evt.note || 'Séance à domicile'}
                        </p>
                      </div>
                      <div className="text-right text-xs tabular-nums shrink-0">
                        <p className="font-semibold text-interactive">{evt.date}</p>
                        <p className="text-text-muted">
                          {evt.startTime} – {evt.endTime}
                        </p>
                      </div>
                    </div>
                  ))}
              </div>
            </div>

            <div className="rounded-2xl border border-border bg-white p-6 lg:col-span-5 space-y-4">
              <h3 className="text-base font-bold text-text-primary">Alertes & actions rapides</h3>
              {unpaidBookings.length > 0 && (
                <div className="rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-950">
                  <p className="font-semibold">Échéance de paiement en attente</p>
                  <p className="mt-1 text-text-secondary">
                    Réglez votre solde en sécurité par Wave, Orange Money ou MTN MoMo auprès d’AGED.
                  </p>
                  <button
                    type="button"
                    onClick={() => switchTab('paiements')}
                    className="mt-3 rounded-lg bg-interactive px-3.5 py-2 text-xs font-semibold text-white hover:bg-interactive-hover"
                  >
                    Procéder au paiement
                  </button>
                </div>
              )}

              <div className="rounded-xl border border-brand-border bg-brand-soft p-4 text-xs text-text-primary">
                <p className="font-semibold">Besoin d’ajuster un horaire ou de changer d’enseignant ?</p>
                <p className="mt-1 text-text-secondary">
                  Passez par la messagerie AGED pour garder une trace officielle de chaque échange.
                </p>
                <button
                  type="button"
                  onClick={() => switchTab('messagerie')}
                  className="mt-3 rounded-lg border border-interactive/30 bg-white px-3.5 py-2 text-xs font-semibold text-interactive hover:bg-brand-soft"
                >
                  Contacter mon conseiller AGED
                </button>
              </div>
            </div>
          </div>
        </div>
      )}

      {/* STUDENTS TAB */}
      {activeTab === 'eleves' && (
        <div className="grid gap-6 lg:grid-cols-12">
          <div className="space-y-4 lg:col-span-7">
            <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
              Profils de mes élèves ({myStudents.length})
            </h2>
            {myStudents.map((st) => (
              <div
                key={st.id}
                className="rounded-2xl border border-border bg-white p-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-start"
              >
                <div className="space-y-1.5">
                  <div className="flex flex-wrap items-center gap-2">
                    <h3 className="text-base font-bold text-text-primary">
                      {st.firstName} {st.lastName}
                    </h3>
                    <span className="text-xs font-medium text-text-muted">
                      {st.gender === 'F' ? 'Fille' : 'Garçon'} · {st.age} ans · {st.gradeLevel}
                    </span>
                  </div>
                  <p className="text-xs font-medium text-interactive">{st.school}</p>
                  <p className="text-xs text-text-secondary">
                    <strong>Difficultés / Objectifs :</strong> {st.difficulties}
                  </p>
                  <p className="text-xs text-text-secondary">
                    <strong>Matières souhaitées :</strong> {st.desiredSubjects.join(' · ')}
                  </p>
                </div>
                <div className="flex items-center gap-2 shrink-0">
                  <button
                    type="button"
                    onClick={() => startEditStudent(st)}
                    className="inline-flex items-center gap-1 rounded-lg border border-border px-3 py-1.5 text-xs font-semibold text-text-secondary hover:bg-surface-muted"
                  >
                    <Edit3 className="h-3.5 w-3.5" />
                    Modifier
                  </button>
                  <button
                    type="button"
                    onClick={() => deleteStudent(st.id)}
                    aria-label={`Supprimer ${st.firstName}`}
                    className="rounded-lg border border-red-200 p-1.5 text-red-600 hover:bg-danger-soft"
                  >
                    <Trash2 className="h-3.5 w-3.5" />
                  </button>
                </div>
              </div>
            ))}
          </div>

          <form
            onSubmit={handleSaveStudent}
            className="h-fit space-y-4 rounded-2xl border border-border bg-white p-6 lg:col-span-5"
          >
            <h3 className="font-['Poppins'] text-base font-bold text-text-primary">
              {editingStudent ? `Modifier ${editingStudent.firstName}` : 'Ajouter un élève'}
            </h3>

            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Prénom *</label>
                <input
                  type="text"
                  required
                  value={stFirst}
                  onChange={(e) => setStFirst(e.target.value)}
                  className="mt-1 w-full rounded-lg border border-border-strong px-3 py-2 text-sm"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Nom *</label>
                <input
                  type="text"
                  required
                  value={stLast}
                  onChange={(e) => setStLast(e.target.value)}
                  className="mt-1 w-full rounded-lg border border-border-strong px-3 py-2 text-sm"
                />
              </div>
            </div>

            <div className="grid grid-cols-1 gap-3 sm:grid-cols-3">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Sexe</label>
                <select
                  value={stGender}
                  onChange={(e) => setStGender(e.target.value as 'M' | 'F')}
                  className="mt-1 w-full rounded-lg border border-border-strong bg-white px-2.5 py-2 text-sm"
                >
                  <option value="M">Garçon</option>
                  <option value="F">Fille</option>
                </select>
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Âge</label>
                <input
                  type="number"
                  min={5}
                  max={22}
                  value={stAge}
                  onChange={(e) => setStAge(Number(e.target.value))}
                  className="mt-1 w-full rounded-lg border border-border-strong px-3 py-2 text-sm tabular-nums"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Classe</label>
                <select
                  value={stLevel}
                  onChange={(e) => setStLevel(e.target.value)}
                  className="mt-1 w-full rounded-lg border border-border-strong bg-white px-2 py-2 text-xs"
                >
                  {CLASSES_DETAILLEES.map((c) => (
                    <option key={c} value={c}>{c}</option>
                  ))}
                </select>
              </div>
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">École / Établissement</label>
              <input
                type="text"
                value={stSchool}
                onChange={(e) => setStSchool(e.target.value)}
                placeholder="Ex: Lycée Sainte-Marie de Cocody"
                className="mt-1 w-full rounded-lg border border-border-strong px-3 py-2 text-sm"
              />
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">
                Difficultés & objectifs pédagogiques
              </label>
              <textarea
                rows={2}
                value={stDiff}
                onChange={(e) => setStDiff(e.target.value)}
                placeholder="Ex: Préparation BEPC, géométrie, méthodologie de rédaction..."
                className="mt-1 w-full rounded-lg border border-border-strong px-3 py-2 text-sm"
              />
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Matières souhaitées</label>
              <div className="mt-1.5 flex flex-wrap gap-1.5">
                {MATIERES_LISTE.slice(0, 7).map((sub) => (
                  <button
                    key={sub}
                    type="button"
                    onClick={() =>
                      setStSubjects((prev) =>
                        prev.includes(sub) ? prev.filter((x) => x !== sub) : [...prev, sub]
                      )
                    }
                    className={`rounded-md border px-2.5 py-1 text-xs font-medium ${
                      stSubjects.includes(sub)
                        ? 'border-interactive bg-brand-soft text-interactive'
                        : 'border-border bg-white text-text-secondary'
                    }`}
                  >
                    {sub}
                  </button>
                ))}
              </div>
            </div>

            <div className="flex items-center gap-2 pt-2">
              <button
                type="submit"
                className="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-interactive px-4 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
              >
                <Plus className="h-4 w-4" />
                {editingStudent ? 'Enregistrer les modifications' : 'Ajouter l’élève'}
              </button>
              {editingStudent && (
                <button
                  type="button"
                  onClick={() => {
                    setEditingStudent(null);
                    setStFirst('');
                    setStLast('');
                  }}
                  className="rounded-xl border border-border px-3 py-2.5 text-xs font-semibold text-text-secondary"
                >
                  Annuler
                </button>
              )}
            </div>
          </form>
        </div>
      )}

      {/* BOOKINGS & CALENDAR TAB */}
      {activeTab === 'reservations' && (
        <div className="space-y-6">
          <div className="rounded-2xl border border-border bg-white p-6">
            <div className="flex flex-wrap items-center justify-between gap-3">
              <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                Mes réservations ({myBookings.length})
              </h2>
              <Link
                to="/accueil#tutors-title"
                className="inline-flex items-center gap-1.5 rounded-lg bg-interactive px-3.5 py-2 text-xs font-semibold text-white hover:bg-interactive-hover"
              >
                <Plus className="h-3.5 w-3.5" />
                Nouvelle réservation
              </Link>
            </div>

            <div className="mt-4 overflow-x-auto">
              <table className="w-full text-left text-sm">
                <thead className="border-b border-border text-xs text-text-muted">
                  <tr>
                    <th className="py-3 pr-4">Référence & Élève</th>
                    <th className="py-3 pr-4">Répétiteur & Matière</th>
                    <th className="py-3 pr-4">Progression</th>
                    <th className="py-3 pr-4 text-right">Montant</th>
                    <th className="py-3 text-right">Statut</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-border">
                  {myBookings.map((b) => (
                    <tr key={b.id} className="hover:bg-surface-muted">
                      <td className="py-3.5 pr-4">
                        <p className="font-mono text-xs font-semibold text-interactive">{b.reference}</p>
                        <p className="font-semibold text-text-primary">{b.studentName}</p>
                        <p className="text-xs text-text-muted">{b.studentLevel} · {b.frequency}</p>
                      </td>
                      <td className="py-3.5 pr-4">
                        <p className="font-medium text-text-primary">{b.tutorName}</p>
                        <p className="text-xs text-text-muted">{b.subject} · {b.commune}</p>
                      </td>
                      <td className="py-3.5 pr-4 tabular-nums">
                        <p className="text-xs font-semibold text-text-primary">
                          {b.completedSessions} / {b.sessionsCount} séances
                        </p>
                        <div className="mt-1 h-1.5 w-28 overflow-hidden rounded-full bg-border">
                          <div
                            className="h-full rounded-full bg-success"
                            style={{ width: `${(b.completedSessions / b.sessionsCount) * 100}%` }}
                          />
                        </div>
                      </td>
                      <td className="py-3.5 pr-4 text-right tabular-nums">
                        <p className="font-bold text-text-primary">{formatFCFA(b.totalAmount)}</p>
                        <p className="text-xs text-text-muted">Payé : {formatFCFA(b.paidAmount)}</p>
                      </td>
                      <td className="py-3.5 text-right">
                        <StatusBadge
                          label={
                            b.status === 'active'
                              ? 'En cours'
                              : b.status === 'pending'
                              ? 'En attente'
                              : b.status === 'completed'
                              ? 'Terminé'
                              : b.status
                          }
                          variant={
                            b.status === 'active'
                              ? 'success'
                              : b.status === 'pending'
                              ? 'warning'
                              : 'info'
                          }
                        />
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>

          <InteractiveCalendar events={myEvents} title="Mon calendrier scolaire (Cours, Absences & Vacances)" />
        </div>
      )}

      {/* PAYMENTS & DOCUMENTS TAB */}
      {activeTab === 'paiements' && (
        <div className="space-y-6">
          <div className="grid gap-6 lg:grid-cols-12">
            {/* Checkout Form */}
            <form
              onSubmit={handlePaymentSubmit}
              className="space-y-4 rounded-2xl border border-border bg-white p-6 lg:col-span-6"
            >
              <div className="flex items-start gap-2.5">
                <Lock className="mt-0.5 h-5 w-5 text-success shrink-0" />
                <div>
                  <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                    Régler une réservation auprès d’AGED
                  </h2>
                  <p className="text-xs text-text-muted">
                    Paiement centralisé sécurisé (Wave, Orange Money, MTN MoMo). Jamais de règlement
                    direct au répétiteur.
                  </p>
                </div>
              </div>

              {unpaidBookings.length === 0 ? (
                <div className="rounded-xl border border-green-200 bg-success-soft p-5 text-sm text-green-800">
                  <p className="flex items-center gap-2 font-semibold">
                    <CheckCircle2 className="h-4 w-4" />
                    Toutes vos réservations sont intégralement réglées !
                  </p>
                </div>
              ) : (
                <>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">
                      Réservation à régler
                    </label>
                    <select
                      value={selectedPayBooking?.id || ''}
                      onChange={(e) => setPayBookingId(Number(e.target.value))}
                      className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3 py-2.5 text-sm"
                    >
                      {unpaidBookings.map((b) => (
                        <option key={b.id} value={b.id}>
                          {b.reference} — {b.subject} (Reste : {formatFCFA(b.totalAmount - b.paidAmount)})
                        </option>
                      ))}
                    </select>
                  </div>

                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">
                      Modalité de règlement
                    </label>
                    <div className="mt-1.5 grid grid-cols-2 gap-2">
                      <button
                        type="button"
                        onClick={() => setPayType('full')}
                        className={`rounded-xl border p-3 text-left text-xs ${
                          payType === 'full'
                            ? 'border-interactive bg-brand-soft text-text-primary'
                            : 'border-border bg-white text-text-secondary'
                        }`}
                      >
                        <p className="font-bold">Paiement intégral</p>
                        <p className="mt-0.5 tabular-nums">{formatFCFA(remainingDue)}</p>
                      </button>

                      <button
                        type="button"
                        disabled={!siteSettings.allowPartialPayments}
                        onClick={() => setPayType('partial')}
                        className={`rounded-xl border p-3 text-left text-xs disabled:opacity-40 ${
                          payType === 'partial'
                            ? 'border-interactive bg-brand-soft text-text-primary'
                            : 'border-border bg-white text-text-secondary'
                        }`}
                      >
                        <p className="font-bold">Paiement partiel (50 %)</p>
                        <p className="mt-0.5 tabular-nums">
                          {formatFCFA(Math.round(remainingDue / 2))} + rappel auto
                        </p>
                      </button>
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">
                      Moyen de paiement Mobile Money
                    </label>
                    <div className="mt-1.5 grid grid-cols-1 gap-2 sm:grid-cols-3">
                      {MOYENS_PAIEMENT.map((m) => (
                        <button
                          key={m.id}
                          type="button"
                          onClick={() => setPayMethod(m.id)}
                          className={`rounded-xl border p-3 text-center text-xs font-bold transition-colors ${
                            payMethod === m.id
                              ? 'border-interactive bg-brand-soft text-text-primary ring-1 ring-focus-ring'
                              : 'border-border bg-white text-text-secondary hover:bg-surface-muted'
                          }`}
                        >
                          {m.shortLabel}
                        </button>
                      ))}
                    </div>
                  </div>

                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">
                      Numéro de téléphone débité
                    </label>
                    <input
                      type="tel"
                      required
                      value={payPhone}
                      onChange={(e) => setPayPhone(e.target.value)}
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm tabular-nums"
                    />
                  </div>

                  <button
                    type="submit"
                    className="w-full rounded-xl bg-interactive px-5 py-3 text-sm font-semibold text-white hover:bg-interactive-hover transition-colors"
                  >
                    Payer {formatFCFA(amountToCharge)} en sécurité via AGED
                  </button>
                </>
              )}
            </form>

            {/* Documents Center */}
            <div className="rounded-2xl border border-border bg-white p-6 lg:col-span-6 space-y-4">
              <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                Centre de documents officiels
              </h2>
              <p className="text-xs text-text-muted">
                Téléchargez ou imprimez en PDF vos reçus, factures, contrats et attestations AGED.
              </p>

              <div className="space-y-2.5">
                {myPayments.map((p) => (
                  <div
                    key={p.id}
                    className="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border p-3.5 text-xs"
                  >
                    <div className="flex items-center gap-3">
                      <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-soft text-interactive">
                        <FileText className="h-4 w-4" />
                      </div>
                      <div>
                        <p className="font-semibold text-text-primary">
                          Reçu & Facture — {p.reference}
                        </p>
                        <p className="text-text-muted tabular-nums">
                          {p.subject} · {formatFCFA(p.amount)} / {formatFCFA(p.totalDue)}
                        </p>
                      </div>
                    </div>
                    <button
                      type="button"
                      onClick={() =>
                        setPreviewDoc({
                          type: p.status === 'paid' ? 'Reçu de paiement' : 'Facture officielle',
                          reference: p.reference,
                          date: p.paidAt || p.dueDate,
                          recipientName: p.parentName,
                          recipientMeta: `${user?.commune || 'Cocody'} · ${p.phoneNumber}`,
                          subjectLine: `Cours particuliers — ${p.subject} (${p.bookingRef})`,
                          rows: [
                            { label: 'Référence réservation', value: p.bookingRef },
                            { label: 'Répétiteur certifié', value: p.tutorName },
                            { label: 'Canal de paiement', value: p.method.replace('_', ' ').toUpperCase() },
                            { label: 'Montant total du forfait', value: formatFCFA(p.totalDue) },
                            { label: 'Échéance solde', value: p.status === 'paid' ? 'Soldé' : p.dueDate },
                          ],
                          totalLabel: 'Montant encaissé par AGED',
                          totalAmount: p.amount,
                          footerNote:
                            'Document officiel AGED (Côte d’Ivoire). Tous les règlements sont centralisés auprès d’AGED et ouvrent droit à la garantie de remplacement.',
                        })
                      }
                      className="rounded-lg border border-border px-3 py-1.5 font-semibold text-interactive hover:bg-brand-soft"
                    >
                      Ouvrir / PDF
                    </button>
                  </div>
                ))}

                {myBookings.slice(0, 2).map((b) => (
                  <div
                    key={`doc-contract-${b.id}`}
                    className="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border p-3.5 text-xs"
                  >
                    <div className="flex items-center gap-3">
                      <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-surface-muted text-text-primary">
                        <ShieldCheck className="h-4 w-4" />
                      </div>
                      <div>
                        <p className="font-semibold text-text-primary">
                          Contrat d’accompagnement — {b.reference}
                        </p>
                        <p className="text-text-muted">
                          {b.studentName} · {b.tutorName}
                        </p>
                      </div>
                    </div>
                    <button
                      type="button"
                      onClick={() =>
                        setPreviewDoc({
                          type: 'Contrat d’accompagnement',
                          reference: `CTR-${b.reference}`,
                          date: b.createdAt,
                          recipientName: b.parentName,
                          recipientMeta: b.address,
                          subjectLine: `Convention pédagogique AGED — ${b.studentName} (${b.studentLevel})`,
                          rows: [
                            { label: 'Discipline encadrée', value: b.subject },
                            { label: 'Répétiteur certifié AGED', value: b.tutorName },
                            { label: 'Volume horaire', value: `${b.sessionsCount} séances × ${b.hoursPerSession}h` },
                            { label: 'Fréquence convenue', value: b.frequency },
                            { label: 'Clause de paiement', value: 'Centralisé 100 % auprès d’AGED' },
                          ],
                          totalLabel: 'Montant contractuel global',
                          totalAmount: b.totalAmount,
                          footerNote:
                            'Convention établie sous la médiation officielle d’AGED. Remplacement garanti sous 48h sur simple réclamation.',
                        })
                      }
                      className="rounded-lg border border-border px-3 py-1.5 font-semibold text-text-primary hover:bg-surface-muted"
                    >
                      Consulter
                    </button>
                  </div>
                ))}
              </div>
            </div>
          </div>

          {/* Payment History Table */}
          <div className="rounded-2xl border border-border bg-white p-6">
            <h3 className="text-base font-bold text-text-primary">Historique des paiements</h3>
            <div className="mt-4 overflow-x-auto">
              <table className="w-full text-left text-sm">
                <thead className="border-b border-border text-xs text-text-muted">
                  <tr>
                    <th className="py-2.5 pr-4">Référence</th>
                    <th className="py-2.5 pr-4">Cours</th>
                    <th className="py-2.5 pr-4">Canal</th>
                    <th className="py-2.5 pr-4 text-right">Réglé / Total</th>
                    <th className="py-2.5 text-right">Statut</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-border tabular-nums">
                  {myPayments.map((p) => (
                    <tr key={p.id}>
                      <td className="py-3 pr-4 font-mono text-xs font-semibold text-interactive">
                        {p.reference}
                      </td>
                      <td className="py-3 pr-4">
                        <p className="font-medium text-text-primary">{p.subject}</p>
                        <p className="text-xs text-text-muted">{p.tutorName}</p>
                      </td>
                      <td className="py-3 pr-4 text-xs uppercase text-text-secondary">
                        {p.method.replace('_', ' ')}
                      </td>
                      <td className="py-3 pr-4 text-right font-semibold text-text-primary">
                        {formatFCFA(p.amount)} / {formatFCFA(p.totalDue)}
                      </td>
                      <td className="py-3 text-right">
                        <StatusBadge
                          label={
                            p.status === 'paid'
                              ? 'Payé'
                              : p.status === 'partial'
                              ? `Partiel (échéance ${p.dueDate})`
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
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      )}

      {/* REVIEWS TAB */}
      {activeTab === 'avis' && (
        <div className="grid gap-6 lg:grid-cols-12">
          <form
            onSubmit={handleReviewSubmit}
            className="space-y-4 rounded-2xl border border-border bg-white p-6 lg:col-span-6"
          >
            <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
              Évaluer un répétiteur après un cours
            </h2>
            <div>
              <label className="block text-xs font-semibold text-text-secondary">Cours concerné</label>
              <select
                value={revBookingId}
                onChange={(e) => setRevBookingId(Number(e.target.value))}
                className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3 py-2.5 text-sm"
              >
                {myBookings.map((b) => (
                  <option key={b.id} value={b.id}>
                    {b.tutorName} — {b.subject} ({b.studentName})
                  </option>
                ))}
              </select>
            </div>

            <div className="space-y-3 rounded-xl bg-surface-muted p-4">
              {(
                [
                  { key: 'punctuality', label: 'Ponctualité' },
                  { key: 'pedagogy', label: 'Pédagogie & clarté' },
                  { key: 'respect', label: 'Respect & tenue professionnelle' },
                  { key: 'communication', label: 'Communication & suivi' },
                ] as const
              ).map((item) => (
                <div key={item.key} className="flex items-center justify-between gap-3">
                  <span className="text-xs font-semibold text-text-secondary">{item.label}</span>
                  <div className="flex items-center gap-1">
                    {[1, 2, 3, 4, 5].map((star) => (
                      <button
                        key={star}
                        type="button"
                        onClick={() => setCriteria((prev) => ({ ...prev, [item.key]: star }))}
                        aria-label={`${item.label} : ${star} sur 5`}
                        className="p-0.5"
                      >
                        <Star
                          className={`h-5 w-5 ${
                            star <= criteria[item.key]
                              ? 'fill-brand text-brand'
                              : 'text-text-muted'
                          }`}
                        />
                      </button>
                    ))}
                  </div>
                </div>
              ))}
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Votre commentaire *</label>
              <textarea
                required
                rows={4}
                value={revComment}
                onChange={(e) => setRevComment(e.target.value)}
                placeholder="Partagez les progrès observés chez votre enfant et la qualité des séances..."
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>

            <button
              type="submit"
              className="w-full rounded-xl bg-interactive px-5 py-3 text-sm font-semibold text-white hover:bg-interactive-hover"
            >
              Publier mon évaluation vérifiée
            </button>
          </form>

          <div className="space-y-4 lg:col-span-6">
            <h3 className="font-['Poppins'] text-base font-bold text-text-primary">
              Mes avis publiés ({myReviews.length})
            </h3>
            {myReviews.map((r) => (
              <div key={r.id} className="rounded-2xl border border-border bg-white p-5">
                <div className="flex items-center justify-between">
                  <div>
                    <p className="text-sm font-bold text-text-primary">{r.tutorName}</p>
                    <p className="text-xs text-text-muted">{r.subject} · {r.createdAt}</p>
                  </div>
                  <span className="inline-flex items-center gap-1 text-sm font-bold text-text-primary tabular-nums">
                    <Star className="h-4 w-4 fill-brand text-brand" />
                    {r.rating.toFixed(1)}/5
                  </span>
                </div>
                <p className="mt-3 text-sm text-text-secondary">{r.comment}</p>
                <p className="mt-3 text-[11px] text-text-muted tabular-nums">
                  Ponctualité {r.criteria.punctuality}/5 · Pédagogie {r.criteria.pedagogy}/5 ·
                  Respect {r.criteria.respect}/5 · Communication {r.criteria.communication}/5
                </p>
              </div>
            ))}
          </div>
        </div>
      )}

      {/* MESSAGING TAB */}
      {activeTab === 'messagerie' && (
        <div className="rounded-2xl border border-border bg-white overflow-hidden">
          <div className="border-b border-border bg-brand-soft/70 px-6 py-4">
            <p className="text-sm font-bold text-text-primary">
              Messagerie officielle : Parent ↔ Équipe AGED
            </p>
            <p className="mt-1 text-xs text-text-secondary">
              Politique d’encadrement AGED : le contact direct Parent ↔ Répétiteur est encadré.
              Toute demande de changement d’horaire, de facturation ou de remplacement transite par
              votre conseiller AGED.
            </p>
          </div>

          <div className="max-h-[420px] space-y-3 overflow-y-auto p-6 bg-surface-muted">
            {myMessages.map((m) => {
              const isMe = m.senderRole === 'parent';
              return (
                <div key={m.id} className={`flex ${isMe ? 'justify-end' : 'justify-start'}`}>
                  <div
                    className={`max-w-lg rounded-2xl px-4 py-3 text-sm ${
                      isMe
                        ? 'bg-interactive text-white'
                        : 'border border-border bg-white text-text-primary'
                    }`}
                  >
                    <p className={`text-[11px] font-semibold ${isMe ? 'text-blue-100' : 'text-interactive'}`}>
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
              placeholder="Écrire à votre conseiller pédagogique AGED..."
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

      {/* CLAIMS TAB */}
      {activeTab === 'reclamations' && (
        <div className="grid gap-6 lg:grid-cols-12">
          <form
            onSubmit={handleClaimSubmit}
            className="h-fit space-y-4 rounded-2xl border border-border bg-white p-6 lg:col-span-5"
          >
            <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
              Signaler un incident officiel
            </h2>
            <p className="text-xs text-text-muted">
              Chaque réclamation suit un traitement tracé : En attente → En traitement → Résolu.
            </p>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Réservation concernée</label>
              <select
                value={claimBookingId}
                onChange={(e) => setClaimBookingId(Number(e.target.value))}
                className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3 py-2.5 text-sm"
              >
                {myBookings.map((b) => (
                  <option key={b.id} value={b.id}>
                    {b.reference} — {b.tutorName} ({b.subject})
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Motif de l’incident</label>
              <select
                value={claimCategory}
                onChange={(e) => setClaimCategory(e.target.value as ClaimCategory)}
                className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3 py-2.5 text-sm"
              >
                {MOTIFS_RECLAMATION.map((cat) => (
                  <option key={cat} value={cat}>{cat}</option>
                ))}
              </select>
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Description détaillée *</label>
              <textarea
                required
                rows={4}
                value={claimDesc}
                onChange={(e) => setClaimDesc(e.target.value)}
                placeholder="Précisez la date de la séance et les faits constatés..."
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>

            <button
              type="submit"
              className="w-full rounded-xl bg-danger px-5 py-3 text-sm font-semibold text-white hover:bg-danger/90"
            >
              Déposer la réclamation
            </button>
          </form>

          <div className="space-y-4 lg:col-span-7">
            <h3 className="font-['Poppins'] text-base font-bold text-text-primary">
              Suivi de mes réclamations ({myClaims.length})
            </h3>
            {myClaims.map((c) => (
              <div key={c.id} className="rounded-2xl border border-border bg-white p-5 space-y-3">
                <div className="flex flex-wrap items-center justify-between gap-2">
                  <div>
                    <p className="font-mono text-xs font-bold text-interactive">
                      {c.reference} · {c.bookingRef}
                    </p>
                    <p className="text-sm font-bold text-text-primary">
                      {c.category} — {c.tutorName}
                    </p>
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
                {c.adminResponse && (
                  <div className="rounded-xl bg-brand-soft/70 p-3.5 text-xs text-text-primary">
                    <p className="font-semibold">Réponse officielle AGED ({c.updatedAt}) :</p>
                    <p className="mt-1 text-text-secondary">{c.adminResponse}</p>
                  </div>
                )}
              </div>
            ))}
          </div>
        </div>
      )}

      {/* SETTINGS TAB */}
      {activeTab === 'parametres' && (
        <form
          onSubmit={handleSaveProfile}
          className="w-full min-w-0 max-w-2xl space-y-5 rounded-2xl border border-border bg-white p-4 sm:p-7"
        >
          <div className="flex items-center gap-4 border-b border-border pb-5">
            <Avatar src={user?.avatarUrl} name={user?.name || 'Parent'} size="lg" />
            <div className="min-w-0 flex-1">
              <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                Paramètres du compte Parent
              </h2>
              <p className="text-xs text-text-muted">
                Ces informations servent à établir vos factures et coordonnées de cours à domicile.
              </p>
            </div>
          </div>

          <div className="grid gap-4 sm:grid-cols-2">
            <div>
              <label className="block text-xs font-semibold text-text-secondary">Prénom</label>
              <input
                type="text"
                value={profFirst}
                onChange={(e) => setProfFirst(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>
            <div>
              <label className="block text-xs font-semibold text-text-secondary">Nom</label>
              <input
                type="text"
                value={profLast}
                onChange={(e) => setProfLast(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>
          </div>

          <div className="grid gap-4 sm:grid-cols-2">
            <div>
              <label className="block text-xs font-semibold text-text-secondary">Téléphone (+225)</label>
              <input
                type="tel"
                value={profPhone}
                onChange={(e) => setProfPhone(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>
            <div>
              <label className="block text-xs font-semibold text-text-secondary">Email</label>
              <input
                type="email"
                value={profEmail}
                onChange={(e) => setProfEmail(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>
          </div>

          <div className="grid gap-4 sm:grid-cols-2">
            <div>
              <label className="block text-xs font-semibold text-text-secondary">Commune</label>
              <select
                value={profCommune}
                onChange={(e) => setProfCommune(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3.5 py-2.5 text-sm"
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
                value={profQuartier}
                onChange={(e) => setProfQuartier(e.target.value)}
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>
          </div>

          <div>
            <label className="block text-xs font-semibold text-text-secondary">Adresse complète</label>
            <input
              type="text"
              value={profAddress}
              onChange={(e) => setProfAddress(e.target.value)}
              className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
            />
          </div>

          <button
            type="submit"
            className="w-full sm:w-auto rounded-xl bg-interactive px-6 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
          >
            Enregistrer mes informations
          </button>
        </form>
      )}

      <DocumentPreviewModal doc={previewDoc} onClose={() => setPreviewDoc(null)} />
    </DashboardLayout>
  );
};

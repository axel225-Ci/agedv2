import React, { useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import {
  X,
  ShieldCheck,
  Calendar,
  MapPin,
  UserPlus,
  CheckCircle2,
  ArrowRight,
  ArrowLeft,
  Lock,
} from 'lucide-react';
import { TeacherProfile } from '@/types';
import {
  CLASSES_DETAILLEES,
  COMMUNES_ABIDJAN,
  FREQUENCES_COURS,
  formatFCFA,
} from '@/constants';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import { Avatar } from '@/components/Avatar';

interface BookingModalProps {
  tutor: TeacherProfile | null;
  onClose: () => void;
}

export const BookingModal: React.FC<BookingModalProps> = ({ tutor, onClose }) => {
  const { user, loginAsDemoRole } = useAuth();
  const { tutors, students, addStudent, createBooking } = useAppData();
  const navigate = useNavigate();

  const validatedTutors = useMemo(
    () => tutors.filter((t) => t.validationStatus === 'validated'),
    [tutors]
  );

  const [step, setStep] = useState<1 | 2>(1);
  const [selectedTutorId, setSelectedTutorId] = useState<number>(tutor?.id || validatedTutors[0]?.id || 1);
  const activeTutor = validatedTutors.find((t) => t.id === selectedTutorId) || tutor || validatedTutors[0];

  const parentId = user?.role === 'parent' ? user.id : 101;
  const parentStudents = useMemo(
    () => students.filter((s) => s.parentId === parentId),
    [students, parentId]
  );

  const [selectedStudentId, setSelectedStudentId] = useState<number>(parentStudents[0]?.id || 0);
  const [creatingStudent, setCreatingStudent] = useState(parentStudents.length === 0);
  const [newStudentFirst, setNewStudentFirst] = useState('');
  const [newStudentLast, setNewStudentLast] = useState('');
  const [newStudentLevel, setNewStudentLevel] = useState<string>('3ème (BEPC)');
  const [newStudentSchool, setNewStudentSchool] = useState('');

  const [subject, setSubject] = useState<string>(activeTutor?.subjects[0] || 'Mathématiques');
  const [mode, setMode] = useState<'domicile' | 'en_ligne'>('domicile');
  const [commune, setCommune] = useState<string>(user?.commune || activeTutor?.commune || 'Cocody');
  const [address, setAddress] = useState<string>(
    user?.address || 'Rue des Jardins, Villa 14, Cocody Riviera 2'
  );
  const [startDate, setStartDate] = useState<string>('2026-12-08');
  const [timeSlot, setTimeSlot] = useState<string>('16:30');
  const [hoursPerSession, setHoursPerSession] = useState<number>(2);
  const [sessionsCount, setSessionsCount] = useState<number>(8);
  const [frequency, setFrequency] = useState<string>(FREQUENCES_COURS[0]);
  const [error, setError] = useState<string>('');

  if (!tutor || !activeTutor) return null;

  const totalAmount = activeTutor.hourlyRate * hoursPerSession * sessionsCount;

  const chosenStudent = parentStudents.find((s) => s.id === selectedStudentId);

  const handleGoStep2 = (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    if (creatingStudent) {
      if (!newStudentFirst.trim() || !newStudentLast.trim()) {
        setError('Veuillez renseigner le prénom et le nom de l’élève.');
        return;
      }
    } else if (!chosenStudent) {
      setError('Veuillez sélectionner un élève ou en créer un nouveau.');
      return;
    }
    if (mode === 'domicile' && !address.trim()) {
      setError('Veuillez indiquer l’adresse complète pour les cours à domicile.');
      return;
    }
    setStep(2);
  };

  const handleConfirmBooking = () => {
    let activeUser = user;
    if (!activeUser || activeUser.role !== 'parent') {
      activeUser = loginAsDemoRole('parent');
    }

    let studentId = chosenStudent?.id || 0;
    let studentName = chosenStudent ? `${chosenStudent.firstName} ${chosenStudent.lastName}` : '';
    let studentLevel = chosenStudent?.gradeLevel || newStudentLevel;

    if (creatingStudent) {
      const created = addStudent({
        parentId: activeUser.id,
        firstName: newStudentFirst.trim(),
        lastName: newStudentLast.trim(),
        gender: 'M',
        age: 14,
        gradeLevel: newStudentLevel,
        school: newStudentSchool.trim() || 'Établissement à Abidjan',
        difficulties: 'Accompagnement personnalisé demandé lors de la réservation.',
        desiredSubjects: [subject],
      });
      studentId = created.id;
      studentName = `${created.firstName} ${created.lastName}`;
      studentLevel = created.gradeLevel;
    }

    const createdBooking = createBooking({
      parentId: activeUser.id,
      parentName: activeUser.name,
      studentId,
      studentName,
      studentLevel,
      tutorId: activeTutor.id,
      tutorName: activeTutor.name,
      subject,
      mode,
      address: mode === 'domicile' ? `${address.trim()}, ${commune}` : 'Cours en ligne (Visioconférence AGED)',
      commune,
      startDate,
      timeSlot,
      hoursPerSession,
      sessionsCount,
      frequency,
      hourlyRate: activeTutor.hourlyRate,
      totalAmount,
    });

    onClose();
    navigate(`/espace-parent?tab=paiements&payBooking=${createdBooking.id}`);
  };

  return (
    <div
      className="aged-overlay-in fixed inset-0 z-50 flex items-center justify-center bg-[#0F2A5F]/60 p-4 backdrop-blur-xs"
      role="dialog"
      aria-modal="true"
      aria-labelledby="booking-modal-title"
    >
      <div className="aged-dialog-in max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div className="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-6 py-4">
          <div>
            <p className="text-xs font-medium text-[#0052CC]">
              Étape {step} sur 2 · {step === 1 ? 'Configuration du suivi' : 'Validation & récapitulatif'}
            </p>
            <h2 id="booking-modal-title" className="text-lg font-bold text-[#0F2A5F]">
              Réserver un cours avec {activeTutor.name}
            </h2>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Fermer la fenêtre de réservation"
            className="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700"
          >
            <X className="h-5 w-5" />
          </button>
        </div>

        {step === 1 ? (
          <form onSubmit={handleGoStep2} className="space-y-5 p-6">
            {error && (
              <div className="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {error}
              </div>
            )}

            <div className="grid gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold text-slate-700">Répétiteur choisi</label>
                <select
                  value={selectedTutorId}
                  onChange={(e) => {
                    const nextId = Number(e.target.value);
                    setSelectedTutorId(nextId);
                    const nextTutor = validatedTutors.find((t) => t.id === nextId);
                    if (nextTutor?.subjects[0]) setSubject(nextTutor.subjects[0]);
                  }}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-[#111C2D]"
                >
                  {validatedTutors.map((t) => (
                    <option key={t.id} value={t.id}>
                      {t.name} — {formatFCFA(t.hourlyRate)}/h
                    </option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-700">Matière</label>
                <select
                  value={subject}
                  onChange={(e) => setSubject(e.target.value)}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-[#111C2D]"
                >
                  {activeTutor.subjects.map((sub) => (
                    <option key={sub} value={sub}>
                      {sub}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            <div className="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
              <div className="flex items-center justify-between gap-2">
                <span className="text-xs font-semibold text-[#0F2A5F]">Élève concerné</span>
                <button
                  type="button"
                  onClick={() => setCreatingStudent((prev) => !prev)}
                  className="inline-flex items-center gap-1 text-xs font-semibold text-[#0052CC] hover:underline"
                >
                  <UserPlus className="h-3.5 w-3.5" aria-hidden="true" />
                  {creatingStudent && parentStudents.length > 0
                    ? 'Choisir un élève existant'
                    : 'Créer un nouvel élève'}
                </button>
              </div>

              {!creatingStudent && parentStudents.length > 0 ? (
                <div className="mt-3 grid gap-2 sm:grid-cols-2">
                  {parentStudents.map((st) => (
                    <button
                      key={st.id}
                      type="button"
                      onClick={() => setSelectedStudentId(st.id)}
                      className={`rounded-lg border p-3 text-left transition-colors ${
                        selectedStudentId === st.id
                          ? 'border-[#0052CC] bg-white ring-1 ring-[#0052CC]'
                          : 'border-slate-200 bg-white hover:border-slate-300'
                      }`}
                    >
                      <p className="text-sm font-semibold text-[#0F2A5F]">
                        {st.firstName} {st.lastName}
                      </p>
                      <p className="text-xs text-slate-500">
                        {st.gradeLevel} · {st.age} ans
                      </p>
                    </button>
                  ))}
                </div>
              ) : (
                <div className="mt-3 grid gap-3 sm:grid-cols-2">
                  <input
                    type="text"
                    placeholder="Prénom de l’élève"
                    value={newStudentFirst}
                    onChange={(e) => setNewStudentFirst(e.target.value)}
                    className="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
                  />
                  <input
                    type="text"
                    placeholder="Nom de l’élève"
                    value={newStudentLast}
                    onChange={(e) => setNewStudentLast(e.target.value)}
                    className="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
                  />
                  <select
                    value={newStudentLevel}
                    onChange={(e) => setNewStudentLevel(e.target.value)}
                    className="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
                  >
                    {CLASSES_DETAILLEES.map((lvl) => (
                      <option key={lvl} value={lvl}>
                        {lvl}
                      </option>
                    ))}
                  </select>
                  <input
                    type="text"
                    placeholder="École / Lycée (optionnel)"
                    value={newStudentSchool}
                    onChange={(e) => setNewStudentSchool(e.target.value)}
                    className="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
                  />
                </div>
              )}
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold text-slate-700">Modalité des cours</label>
                <div className="mt-1.5 grid grid-cols-2 gap-2">
                  <button
                    type="button"
                    onClick={() => setMode('domicile')}
                    className={`rounded-lg border px-3 py-2 text-xs font-semibold transition-colors ${
                      mode === 'domicile'
                        ? 'border-[#0052CC] bg-blue-50 text-[#0052CC]'
                        : 'border-slate-200 bg-white text-slate-600'
                    }`}
                  >
                    À domicile
                  </button>
                  <button
                    type="button"
                    onClick={() => setMode('en_ligne')}
                    className={`rounded-lg border px-3 py-2 text-xs font-semibold transition-colors ${
                      mode === 'en_ligne'
                        ? 'border-[#0052CC] bg-blue-50 text-[#0052CC]'
                        : 'border-slate-200 bg-white text-slate-600'
                    }`}
                  >
                    En ligne
                  </button>
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-700">Commune</label>
                <select
                  value={commune}
                  onChange={(e) => setCommune(e.target.value)}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm"
                >
                  {COMMUNES_ABIDJAN.map((c) => (
                    <option key={c} value={c}>
                      {c}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            {mode === 'domicile' && (
              <div>
                <label className="block text-xs font-semibold text-slate-700">
                  Adresse complète (Quartier, rue, repère)
                </label>
                <input
                  type="text"
                  value={address}
                  onChange={(e) => setAddress(e.target.value)}
                  placeholder="Ex: Cocody Riviera 2, Rue des Jardins, Villa 14"
                  className="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"
                />
              </div>
            )}

            <div className="grid gap-4 sm:grid-cols-3">
              <div>
                <label className="block text-xs font-semibold text-slate-700">Date de début</label>
                <input
                  type="date"
                  value={startDate}
                  onChange={(e) => setStartDate(e.target.value)}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm tabular-nums"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-slate-700">Heure souhaitée</label>
                <input
                  type="time"
                  value={timeSlot}
                  onChange={(e) => setTimeSlot(e.target.value)}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm tabular-nums"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-slate-700">Fréquence</label>
                <select
                  value={frequency}
                  onChange={(e) => setFrequency(e.target.value)}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm"
                >
                  {FREQUENCES_COURS.map((f) => (
                    <option key={f} value={f}>
                      {f}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold text-slate-700">
                  Nombre d’heures par séance
                </label>
                <select
                  value={hoursPerSession}
                  onChange={(e) => setHoursPerSession(Number(e.target.value))}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm tabular-nums"
                >
                  {[1, 2, 3, 4].map((h) => (
                    <option key={h} value={h}>
                      {h} heure{h > 1 ? 's' : ''} / séance
                    </option>
                  ))}
                </select>
              </div>

              <div>
                <label className="block text-xs font-semibold text-slate-700">
                  Nombre total de séances
                </label>
                <select
                  value={sessionsCount}
                  onChange={(e) => setSessionsCount(Number(e.target.value))}
                  className="mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm tabular-nums"
                >
                  {[4, 6, 8, 12, 16, 20].map((s) => (
                    <option key={s} value={s}>
                      {s} séances ({s * hoursPerSession}h au total)
                    </option>
                  ))}
                </select>
              </div>
            </div>

            <div className="flex flex-col items-start justify-between gap-4 rounded-xl border border-blue-100 bg-blue-50/60 p-4 sm:flex-row sm:items-center">
              <div>
                <p className="text-xs font-medium text-slate-600">Estimation totale du forfait</p>
                <p className="font-['Poppins'] text-xl font-bold text-[#0F2A5F] tabular-nums">
                  {formatFCFA(totalAmount)}
                </p>
                <p className="text-xs text-slate-500 tabular-nums">
                  {sessionsCount} séances × {hoursPerSession}h × {formatFCFA(activeTutor.hourlyRate)}/h
                </p>
              </div>
              <button
                type="submit"
                className="inline-flex items-center gap-2 rounded-lg bg-[#0052CC] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#0042A6] transition-colors whitespace-nowrap"
              >
                Vérifier le résumé
                <ArrowRight className="h-4 w-4" />
              </button>
            </div>
          </form>
        ) : (
          <div className="space-y-5 p-6">
            <div className="flex items-center gap-4 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
              <Avatar src={activeTutor.avatarUrl} name={activeTutor.name} size="lg" />
              <div>
                <p className="text-sm font-bold text-[#0F2A5F]">{activeTutor.name}</p>
                <p className="text-xs text-slate-600">
                  {subject} · {activeTutor.commune} · {formatFCFA(activeTutor.hourlyRate)}/h
                </p>
                <p className="mt-1 inline-flex items-center gap-1 text-xs font-medium text-[#0052CC]">
                  <ShieldCheck className="h-3.5 w-3.5" />
                  Répétiteur vérifié AGED (CNI & diplômes contrôlés)
                </p>
              </div>
            </div>

            <dl className="grid gap-3 rounded-xl border border-slate-200 p-4 text-sm sm:grid-cols-2">
              <div>
                <dt className="text-xs text-slate-500">Élève</dt>
                <dd className="font-semibold text-[#111C2D]">
                  {creatingStudent
                    ? `${newStudentFirst} ${newStudentLast} (${newStudentLevel})`
                    : `${chosenStudent?.firstName} ${chosenStudent?.lastName} (${chosenStudent?.gradeLevel})`}
                </dd>
              </div>
              <div>
                <dt className="text-xs text-slate-500">Fréquence & Volume</dt>
                <dd className="font-semibold text-[#111C2D] tabular-nums">
                  {frequency} · {sessionsCount} séances ({sessionsCount * hoursPerSession}h)
                </dd>
              </div>
              <div className="flex items-start gap-2">
                <Calendar className="mt-0.5 h-4 w-4 text-slate-400 shrink-0" />
                <div>
                  <dt className="text-xs text-slate-500">Début & Horaire</dt>
                  <dd className="font-medium text-[#111C2D] tabular-nums">
                    Dès le {startDate} à {timeSlot}
                  </dd>
                </div>
              </div>
              <div className="flex items-start gap-2">
                <MapPin className="mt-0.5 h-4 w-4 text-slate-400 shrink-0" />
                <div>
                  <dt className="text-xs text-slate-500">Lieu</dt>
                  <dd className="font-medium text-[#111C2D]">
                    {mode === 'domicile' ? `${address}, ${commune}` : 'En ligne (Visioconférence)'}
                  </dd>
                </div>
              </div>
            </dl>

            <div className="rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-xs leading-relaxed text-amber-950">
              <div className="flex items-start gap-2.5">
                <Lock className="mt-0.5 h-4 w-4 text-[#F57C00] shrink-0" />
                <div>
                  <p className="font-semibold text-[#0F2A5F]">
                    Règle de sécurité AGED — Paiement centralisé obligatoire
                  </p>
                  <p className="mt-1 text-slate-700">
                    Le règlement de <strong className="tabular-nums">{formatFCFA(totalAmount)}</strong> s’effectue
                    exclusivement auprès d’AGED via <strong>Wave, Orange Money ou MTN MoMo</strong> (jamais
                    directement au répétiteur). Un reçu officiel et une garantie de remplacement sont inclus.
                  </p>
                </div>
              </div>
            </div>

            {!user && (
              <div className="rounded-lg border border-blue-100 bg-blue-50/60 px-4 py-3 text-xs text-[#0F2A5F]">
                Mode démo actif : en confirmant, vous serez automatiquement connecté au compte parent démo
                (<strong>Mme Aminata Ouattara</strong>) pour finaliser le paiement.
              </div>
            )}

            <div className="flex flex-col-reverse gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
              <button
                type="button"
                onClick={() => setStep(1)}
                className="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
              >
                <ArrowLeft className="h-4 w-4" />
                Modifier
              </button>
              <button
                type="button"
                onClick={handleConfirmBooking}
                className="inline-flex items-center justify-center gap-2 rounded-lg bg-[#FF9800] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#F57C00] transition-colors"
              >
                <CheckCircle2 className="h-4 w-4" />
                Confirmer et procéder au paiement ({formatFCFA(totalAmount)})
              </button>
            </div>
          </div>
        )}
      </div>
    </div>
  );
};

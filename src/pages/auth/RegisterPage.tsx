import React, { useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import {
  UserPlus,
  GraduationCap,
  Upload,
  CheckCircle2,
  ArrowRight,
  ArrowLeft,
  ShieldCheck,
  FileText,
  ChevronDown,
  Check,
} from 'lucide-react';
import {
  COMMUNES_ABIDJAN,
  QUARTIERS_PAR_COMMUNE,
} from '@/constants';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';

const SUBJECT_CATEGORIES = [
  'Scientifique',
  'Littéraire',
  'Général (Scientifique et Littéraire)',
] as const;

const SCHOOL_CYCLES = [
  {
    id: 'primaire',
    label: 'Primaire',
    classes: ['CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2'],
  },
  {
    id: 'college',
    label: 'Collège',
    classes: ['6ème', '5ème', '4ème', '3ème'],
  },
  {
    id: 'lycee',
    label: 'Lycée',
    classes: ['2nde', '1ère', 'Terminale'],
  },
] as const;

export const RegisterPage: React.FC = () => {
  const [searchParams] = useSearchParams();
  const initialRole = searchParams.get('role') === 'repetiteur' ? 'repetiteur' : 'parent';
  const [mode, setMode] = useState<'parent' | 'repetiteur'>(initialRole);

  const { registerParent } = useAuth();
  const { addParentUser, registerTutorCandidate, showToast } = useAppData();
  const navigate = useNavigate();

  // Parent state
  const [pFirst, setPFirst] = useState('');
  const [pLast, setPLast] = useState('');
  const [pPhone, setPPhone] = useState('');
  const [pEmail, setPEmail] = useState('');
  const [pCommune, setPCommune] = useState<string>('Cocody');
  const [pQuartier, setPQuartier] = useState<string>('Riviera 2');
  const [pPassword, setPPassword] = useState('');
  const [parentError, setParentError] = useState('');

  // Tutor multi-step state
  const [tutorStep, setTutorStep] = useState<1 | 2 | 3>(1);
  const [tutorStepError, setTutorStepError] = useState('');
  const [tFirst, setTFirst] = useState('');
  const [tLast, setTLast] = useState('');
  const [tGender, setTGender] = useState<'M' | 'F'>('M');
  const [tPhone, setTPhone] = useState('');
  const [tEmail, setTEmail] = useState('');
  const [tCommune, setTCommune] = useState<string>('Cocody');
  const [tQuartier, setTQuartier] = useState<string>('Angré 8e Tranche');
  const [tLanguages, setTLanguages] = useState<string[]>(['Français']);
  const [tSubjects, setTSubjects] = useState<string[]>(['Scientifique']);
  const [tLevels, setTLevels] = useState<string[]>([]);
  const [openCycle, setOpenCycle] = useState<string | null>(null);
  const [cvFile, setCvFile] = useState<string>('');
  const [diplomaFile, setDiplomaFile] = useState<string>('');
  const [cniFile, setCniFile] = useState<string>('');
  const [tutorSubmitted, setTutorSubmitted] = useState(false);

  const toggleItem = (list: string[], value: string, setter: (v: string[]) => void) => {
    setter(list.includes(value) ? list.filter((x) => x !== value) : [...list, value]);
  };

  const isValidEmail = (value: string) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());

  const validateTutorStep = (step: 1 | 2 | 3): string | null => {
    if (step === 1) {
      if (!tLast.trim() || !tFirst.trim()) {
        return 'Veuillez renseigner votre nom et votre prénom.';
      }
      if (!tPhone.trim()) {
        return 'Veuillez renseigner votre numéro de téléphone.';
      }
      if (!tEmail.trim() || !isValidEmail(tEmail)) {
        return 'Veuillez renseigner une adresse email valide.';
      }
      if (!tCommune.trim() || !tQuartier.trim()) {
        return 'Veuillez renseigner votre commune et votre quartier de résidence.';
      }
      if (tLanguages.length === 0) {
        return 'Veuillez sélectionner au moins une langue parlée.';
      }
      return null;
    }

    if (step === 2) {
      if (tSubjects.length === 0) {
        return 'Veuillez sélectionner au moins une catégorie de matières.';
      }
      if (tLevels.length === 0) {
        return 'Veuillez sélectionner au moins une classe dans Primaire, Collège ou Lycée.';
      }
      return null;
    }

    const missingDocs: string[] = [];
    if (!cvFile.trim()) missingDocs.push('CV');
    if (!diplomaFile.trim()) missingDocs.push('Diplômes');
    if (!cniFile.trim()) missingDocs.push('CNI');
    if (missingDocs.length > 0) {
      return `Veuillez déposer toutes les pièces obligatoires avant de soumettre (${missingDocs.join(', ')}).`;
    }
    return null;
  };

  const handleNextTutorStep = () => {
    const err = validateTutorStep(tutorStep);
    if (err) {
      setTutorStepError(err);
      return;
    }
    setTutorStepError('');
    setTutorStep((prev) => (prev === 1 ? 2 : 3));
  };

  const handleParentSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (
      !pLast.trim() ||
      !pFirst.trim() ||
      !pPhone.trim() ||
      !pEmail.trim() ||
      !pCommune.trim() ||
      !pQuartier.trim() ||
      !pPassword.trim()
    ) {
      setParentError('Veuillez remplir tous les champs obligatoires avant de continuer.');
      return;
    }
    if (!isValidEmail(pEmail)) {
      setParentError('Veuillez saisir une adresse email valide.');
      return;
    }
    if (pPassword.length < 6) {
      setParentError('Le mot de passe doit contenir au moins 6 caractères.');
      return;
    }
    setParentError('');
    const created = await registerParent({
      firstName: pFirst.trim(),
      lastName: pLast.trim(),
      email: pEmail.trim(),
      phone: pPhone.trim(),
      commune: pCommune,
      quartier: pQuartier,
      password: pPassword,
    });
    addParentUser(created);
    showToast('Compte parent créé', `Bienvenue ${created.name} sur votre espace AGED.`);
    navigate('/espace-parent');
  };

  const handleTutorSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (tutorStep !== 3) {
      handleNextTutorStep();
      return;
    }
    const err1 = validateTutorStep(1);
    if (err1) {
      setTutorStep(1);
      setTutorStepError(err1);
      return;
    }
    const err2 = validateTutorStep(2);
    if (err2) {
      setTutorStep(2);
      setTutorStepError(err2);
      return;
    }
    const err3 = validateTutorStep(3);
    if (err3) {
      setTutorStepError(err3);
      return;
    }
    setTutorStepError('');
    registerTutorCandidate({
      firstName: tFirst.trim(),
      lastName: tLast.trim(),
      name: `${tGender === 'F' ? 'Mlle' : 'M.'} ${tFirst.trim()} ${tLast.trim()}`,
      gender: tGender,
      email: tEmail.trim(),
      phone: tPhone.trim(),
      shortBio: 'Candidat répétiteur AGED.',
      bio: 'Enseignant motivé souhaitant accompagner les élèves en Côte d’Ivoire.',
      diplomas: ['Diplôme vérifié par AGED'],
      experienceYears: 1,
      hourlyRate: 4500,
      monthlyRateEstimate: 4500 * 22,
      city: 'Abidjan',
      commune: tCommune,
      quartier: tQuartier,
      languages: tLanguages.length > 0 ? tLanguages : ['Français'],
      subjects: tSubjects.length > 0 ? tSubjects : ['Scientifique'],
      gradeLevels: tLevels.length > 0 ? tLevels : ['Collège (6ème - 3ème)'],
      availabilities: [
        { id: Date.now() + 1, tutorId: 0, day: 'Mercredi', startTime: '15:00', endTime: '18:30' },
        { id: Date.now() + 2, tutorId: 0, day: 'Samedi', startTime: '09:00', endTime: '13:00' },
      ],
      documents: [
        { type: 'CV', fileName: cvFile, uploadedAt: new Date().toISOString().slice(0, 10), verified: false },
        { type: 'Diplômes', fileName: diplomaFile, uploadedAt: new Date().toISOString().slice(0, 10), verified: false },
        { type: 'CNI', fileName: cniFile, uploadedAt: new Date().toISOString().slice(0, 10), verified: false },
      ],
      teachesOnline: true,
      teachesAtHome: true,
    });
    setTutorSubmitted(true);
    showToast(
      'Candidature enregistrée',
      'Votre dossier (CV, Diplômes, CNI) est en attente de validation par AGED.',
      'info'
    );
  };

  return (
    <div className="bg-surface-muted py-12 sm:py-16">
      <div className="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div className="text-center">
          <h1 className="font-serif text-3xl font-medium text-text-primary sm:text-4xl">
            Créer votre compte
          </h1>
        </div>

        {/* Mode Switcher */}
        <div className="mt-6 grid grid-cols-2 gap-2 rounded-2xl border border-border bg-white p-1.5">
          <button
            type="button"
            onClick={() => {
              setMode('parent');
              setTutorSubmitted(false);
            }}
            className={`flex items-center justify-center gap-2 rounded-xl py-3 text-sm font-semibold transition-colors ${
              mode === 'parent'
                ? 'bg-interactive text-white'
                : 'text-text-secondary hover:bg-surface-muted hover:text-text-primary'
            }`}
          >
            <UserPlus className="h-4 w-4" />
            Je suis Parent d’élève
          </button>
          <button
            type="button"
            onClick={() => setMode('repetiteur')}
            className={`flex items-center justify-center gap-2 rounded-xl py-3 text-sm font-semibold transition-colors ${
              mode === 'repetiteur'
                ? 'bg-interactive text-white'
                : 'text-text-secondary hover:bg-surface-muted hover:text-text-primary'
            }`}
          >
            <GraduationCap className="h-4 w-4" />
            Devenir Répétiteur
          </button>
        </div>

        {/* Parent Form */}
        {mode === 'parent' ? (
          <form
            onSubmit={handleParentSubmit}
            className="mt-6 space-y-5 rounded-2xl border border-border bg-white p-7 sm:p-8"
          >
            <div>
              <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                Inscription Famille / Parent
              </h2>
              <p className="mt-1 text-xs text-text-muted">
                Créez votre espace pour enregistrer vos enfants, réserver un répétiteur certifié et
                suivre vos paiements.
              </p>
            </div>

            {parentError && (
              <div
                role="alert"
                className="rounded-xl border border-danger/30 bg-danger-soft px-4 py-3 text-sm text-danger"
              >
                {parentError}
              </div>
            )}

            <div className="grid gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Nom *</label>
                <input
                  type="text"
                  required
                  value={pLast}
                  onChange={(e) => setPLast(e.target.value)}
                  placeholder="Ex: Ouattara"
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Prénom *</label>
                <input
                  type="text"
                  required
                  value={pFirst}
                  onChange={(e) => setPFirst(e.target.value)}
                  placeholder="Ex: Aminata"
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                />
              </div>
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Téléphone (+225) *</label>
                <input
                  type="tel"
                  required
                  value={pPhone}
                  onChange={(e) => setPPhone(e.target.value)}
                  placeholder="+225 07 XX XX XX XX"
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                />
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Email *</label>
                <input
                  type="email"
                  required
                  value={pEmail}
                  onChange={(e) => setPEmail(e.target.value)}
                  placeholder="nom@exemple.ci"
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                />
              </div>
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Commune *</label>
                <select
                  value={pCommune}
                  onChange={(e) => {
                    setPCommune(e.target.value);
                    setPQuartier(QUARTIERS_PAR_COMMUNE[e.target.value]?.[0] || '');
                  }}
                  className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3.5 py-2.5 text-sm"
                >
                  {COMMUNES_ABIDJAN.map((c) => (
                    <option key={c} value={c}>
                      {c}
                    </option>
                  ))}
                </select>
              </div>
              <div>
                <label className="block text-xs font-semibold text-text-secondary">Quartier *</label>
                <input
                  type="text"
                  required
                  value={pQuartier}
                  onChange={(e) => setPQuartier(e.target.value)}
                  placeholder="Ex: Riviera 2, Zone 4C, Niangon..."
                  className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                />
              </div>
            </div>

            <div>
              <label className="block text-xs font-semibold text-text-secondary">Mot de passe *</label>
              <input
                type="password"
                required
                minLength={6}
                value={pPassword}
                onChange={(e) => setPPassword(e.target.value)}
                placeholder="Minimum 6 caractères"
                className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
              />
            </div>

            <button
              type="submit"
              className="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-interactive px-5 py-3 text-sm font-semibold text-white hover:bg-interactive-hover"
            >
              Créer mon compte parent
              <ArrowRight className="h-4 w-4" />
            </button>

            <p className="text-center text-xs text-text-muted">
              Déjà inscrit ?{' '}
              <Link to="/connexion" className="font-semibold text-interactive hover:underline">
                Connectez-vous ici
              </Link>
            </p>
          </form>
        ) : tutorSubmitted ? (
          <div className="mt-6 rounded-2xl border border-brand-border bg-white p-8 text-center">
            <div className="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-interactive">
              <ShieldCheck className="h-7 w-7" />
            </div>
            <h2 className="mt-4 font-['Poppins'] text-2xl font-bold text-text-primary">
              Validation en attente par AGED
            </h2>
            <p className="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-text-secondary">
              Merci <strong>{tFirst} {tLast}</strong>. Votre candidature ainsi que vos pièces
              justificatives (<strong>{cvFile}</strong>, <strong>{diplomaFile}</strong>,{' '}
              <strong>{cniFile}</strong>) ont été transmises à notre direction pédagogique. Vous
              apparaîtrez comme répétiteur certifié dès la validation de votre dossier.
            </p>
            <div className="mt-6 flex flex-wrap justify-center gap-3">
              <Link
                to="/connexion"
                className="rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
              >
                Tester l’Espace Admin pour valider ce dossier
              </Link>
              <Link
                to="/"
                className="rounded-xl border border-border px-5 py-2.5 text-sm font-semibold text-text-secondary hover:bg-surface-muted"
              >
                Retour à l’accueil
              </Link>
            </div>
          </div>
        ) : (
          /* Guided 3-step Tutor Registration */
          <form
            onSubmit={handleTutorSubmit}
            className="mt-6 space-y-6 rounded-2xl border border-border bg-white p-7 sm:p-8"
          >
            <div className="flex items-center justify-between border-b border-border pb-4">
              <div>
                <p className="text-xs font-semibold text-interactive">
                  Étape {tutorStep} sur 3
                </p>
                <h2 className="font-['Poppins'] text-lg font-bold text-text-primary">
                  {tutorStep === 1
                    ? 'Informations personnelles & localisation'
                    : tutorStep === 2
                    ? 'Matières & classes enseignées'
                    : 'Dépôt des pièces obligatoires (CV, Diplômes, CNI)'}
                </h2>
              </div>
              <div className="flex items-center gap-1.5">
                {[1, 2, 3].map((s) => (
                  <span
                    key={s}
                    className={`h-2 w-8 rounded-full ${
                      s <= tutorStep ? 'bg-interactive' : 'bg-border'
                    }`}
                  />
                ))}
              </div>
            </div>

            {tutorStepError && (
              <div
                role="alert"
                className="rounded-xl border border-danger/30 bg-danger-soft px-4 py-3 text-sm text-danger"
              >
                {tutorStepError}
              </div>
            )}

            {tutorStep === 1 && (
              <div className="space-y-4">
                <div className="grid gap-4 sm:grid-cols-3">
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Nom *</label>
                    <input
                      type="text"
                      required
                      value={tLast}
                      onChange={(e) => setTLast(e.target.value)}
                      placeholder="Ex: Kouakou"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Prénom *</label>
                    <input
                      type="text"
                      required
                      value={tFirst}
                      onChange={(e) => setTFirst(e.target.value)}
                      placeholder="Ex: Marc-Olivier"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Sexe</label>
                    <select
                      value={tGender}
                      onChange={(e) => setTGender(e.target.value as 'M' | 'F')}
                      className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3.5 py-2.5 text-sm"
                    >
                      <option value="M">Masculin</option>
                      <option value="F">Féminin</option>
                    </select>
                  </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Téléphone (+225) *</label>
                    <input
                      type="tel"
                      required
                      value={tPhone}
                      onChange={(e) => setTPhone(e.target.value)}
                      placeholder="+225 05 XX XX XX XX"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Email *</label>
                    <input
                      type="email"
                      required
                      value={tEmail}
                      onChange={(e) => setTEmail(e.target.value)}
                      placeholder="prof@exemple.ci"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Commune de résidence</label>
                    <select
                      value={tCommune}
                      onChange={(e) => setTCommune(e.target.value)}
                      className="mt-1.5 w-full rounded-xl border border-border-strong bg-white px-3.5 py-2.5 text-sm"
                    >
                      {COMMUNES_ABIDJAN.map((c) => (
                        <option key={c} value={c}>
                          {c}
                        </option>
                      ))}
                    </select>
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">Quartier *</label>
                    <input
                      type="text"
                      required
                      value={tQuartier}
                      onChange={(e) => setTQuartier(e.target.value)}
                      placeholder="Ex: Angré 8e Tranche"
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                    />
                  </div>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Langues parlées</label>
                  <div className="mt-2 flex flex-wrap gap-2">
                    {['Français', 'Anglais', 'Allemand', 'Espagnol'].map((lang) => (
                      <button
                        key={lang}
                        type="button"
                        onClick={() => toggleItem(tLanguages, lang, setTLanguages)}
                        className={`rounded-lg border px-3 py-1.5 text-xs font-semibold transition-colors ${
                          tLanguages.includes(lang)
                            ? 'border-interactive bg-brand-soft text-interactive'
                            : 'border-border bg-white text-text-secondary'
                        }`}
                      >
                        {lang}
                      </button>
                    ))}
                  </div>
                </div>
              </div>
            )}

            {tutorStep === 2 && (
              <div className="space-y-6">
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">
                    Catégories de matières enseignées (sélection multiple) *
                  </label>
                  <div className="mt-2.5 flex flex-wrap gap-2">
                    {SUBJECT_CATEGORIES.map((cat) => (
                      <button
                        key={cat}
                        type="button"
                        onClick={() => toggleItem(tSubjects, cat, setTSubjects)}
                        className={`rounded-lg border px-4 py-2 text-xs font-medium transition-colors ${
                          tSubjects.includes(cat)
                            ? 'border-interactive bg-interactive text-white'
                            : 'border-border bg-white text-text-secondary hover:bg-surface-muted'
                        }`}
                      >
                        {cat}
                      </button>
                    ))}
                  </div>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">
                    Niveaux et classes enseignés (sélection multiple) *
                  </label>
                  <div className="mt-2.5 grid gap-3 sm:grid-cols-3">
                    {SCHOOL_CYCLES.map((cycle) => {
                      const isOpen = openCycle === cycle.id;
                      const selectedInCycle = cycle.classes.filter((cls) => tLevels.includes(cls));

                      return (
                        <div
                          key={cycle.id}
                          className={`rounded-xl border transition-colors ${
                            isOpen || selectedInCycle.length > 0
                              ? 'border-interactive/60 bg-surface'
                              : 'border-border bg-surface'
                          }`}
                        >
                          <button
                            type="button"
                            onClick={() => setOpenCycle(isOpen ? null : cycle.id)}
                            aria-expanded={isOpen}
                            className="flex w-full items-center justify-between gap-2 px-4 py-3 text-left text-sm font-semibold text-text-primary"
                          >
                            <span className="flex items-center gap-2">
                              <span>{cycle.label}</span>
                              {selectedInCycle.length > 0 && (
                                <span className="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-interactive px-1.5 text-[11px] font-semibold text-white">
                                  {selectedInCycle.length}
                                </span>
                              )}
                            </span>
                            <ChevronDown
                              className={`h-4 w-4 shrink-0 text-interactive transition-transform duration-200 ${
                                isOpen ? 'rotate-180' : ''
                              }`}
                              aria-hidden="true"
                            />
                          </button>

                          {isOpen && (
                            <div className="border-t border-border px-3 py-2.5 space-y-1">
                              {cycle.classes.map((cls) => {
                                const checked = tLevels.includes(cls);
                                return (
                                  <button
                                    key={cls}
                                    type="button"
                                    onClick={() => toggleItem(tLevels, cls, setTLevels)}
                                    className={`flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-xs font-medium transition-colors ${
                                      checked
                                        ? 'bg-brand-soft text-interactive'
                                        : 'text-text-secondary hover:bg-surface-muted hover:text-text-primary'
                                    }`}
                                  >
                                    <span>{cls}</span>
                                    <span
                                      className={`flex h-4 w-4 items-center justify-center rounded border ${
                                        checked
                                          ? 'border-interactive bg-interactive text-white'
                                          : 'border-border-strong bg-white'
                                      }`}
                                    >
                                      {checked && <Check className="h-3 w-3" strokeWidth={2.5} />}
                                    </span>
                                  </button>
                                );
                              })}
                            </div>
                          )}
                        </div>
                      );
                    })}
                  </div>

                  {tLevels.length > 0 && (
                    <div className="mt-3 flex flex-wrap gap-1.5">
                      {tLevels.map((cls) => (
                        <span
                          key={cls}
                          className="inline-flex items-center gap-1 rounded-md bg-brand-soft px-2.5 py-1 text-xs font-medium text-interactive"
                        >
                          {cls}
                        </span>
                      ))}
                    </div>
                  )}
                </div>
              </div>
            )}

            {tutorStep === 3 && (
              <div className="space-y-4">
                <div className="rounded-xl border border-brand-border bg-brand-soft p-4 text-xs leading-relaxed text-text-primary">
                  <strong>Vérification obligatoire AGED :</strong> déposez vos pièces ci-dessous.
                  Votre profil restera en statut « Validation en attente par AGED » jusqu’au contrôle
                  par notre direction pédagogique.
                </div>

                {(
                  [
                    { label: 'Curriculum Vitae (CV — PDF/DOCX)', file: cvFile, setFile: setCvFile },
                    { label: 'Copie des Diplômes académiques (PDF/JPG)', file: diplomaFile, setFile: setDiplomaFile },
                    { label: 'Carte Nationale d’Identité (CNI / Attestation)', file: cniFile, setFile: setCniFile },
                  ] as const
                ).map((doc) => (
                  <label
                    key={doc.label}
                    className="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-dashed border-border-strong bg-surface-subtle p-4 hover:border-interactive hover:bg-brand-soft/60 transition-colors"
                  >
                    <div className="flex items-center gap-3 min-w-0">
                      <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-white border border-border text-interactive shrink-0">
                        <FileText className="h-5 w-5" />
                      </div>
                      <div className="min-w-0">
                        <p className="text-xs font-semibold text-text-primary">{doc.label} *</p>
                        {doc.file ? (
                          <p className="mt-0.5 flex items-center gap-1 truncate text-xs text-green-700">
                            <CheckCircle2 className="h-3.5 w-3.5 shrink-0" />
                            {doc.file}
                          </p>
                        ) : (
                          <p className="mt-0.5 text-xs text-text-muted">
                            Aucun fichier sélectionné (obligatoire)
                          </p>
                        )}
                      </div>
                    </div>
                    <span className="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-border bg-white px-3 py-1.5 text-xs font-semibold text-text-secondary">
                      <Upload className="h-3.5 w-3.5" />
                      {doc.file ? 'Remplacer' : 'Choisir'}
                    </span>
                    <input
                      type="file"
                      className="sr-only"
                      onChange={(e) => {
                        const f = e.target.files?.[0];
                        if (f) {
                          doc.setFile(f.name);
                          setTutorStepError('');
                        }
                      }}
                    />
                  </label>
                ))}
              </div>
            )}

            <div className="flex items-center justify-between border-t border-border pt-4">
              {tutorStep > 1 ? (
                <button
                  type="button"
                  onClick={() => {
                    setTutorStepError('');
                    setTutorStep((prev) => (prev === 3 ? 2 : 1));
                  }}
                  className="inline-flex items-center gap-2 rounded-xl border border-border px-4 py-2.5 text-sm font-semibold text-text-secondary hover:bg-surface-muted"
                >
                  <ArrowLeft className="h-4 w-4" />
                  Précédent
                </button>
              ) : (
                <Link to="/connexion" className="text-xs font-semibold text-interactive hover:underline">
                  Déjà un compte ? Connexion
                </Link>
              )}

              {tutorStep < 3 ? (
                <button
                  key="tutor-next-step"
                  type="button"
                  onClick={handleNextTutorStep}
                  className="inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
                >
                  Étape suivante
                  <ArrowRight className="h-4 w-4" />
                </button>
              ) : (
                <button
                  key="tutor-submit-step"
                  type="submit"
                  className="inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
                >
                  Soumettre mon dossier pour validation AGED
                  <CheckCircle2 className="h-4 w-4" />
                </button>
              )}
            </div>
          </form>
        )}
      </div>
    </div>
  );
};

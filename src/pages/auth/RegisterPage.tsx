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
} from 'lucide-react';
import {
  COMMUNES_ABIDJAN,
  MATIERES_LISTE,
  NIVEAUX_SCOLAIRES,
  QUARTIERS_PAR_COMMUNE,
} from '@/constants';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';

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
  const [tSubjects, setTSubjects] = useState<string[]>(['Mathématiques']);
  const [tLevels, setTLevels] = useState<string[]>(['Collège (6ème - 3ème)', 'Lycée (2nde - Terminale)']);
  const [tExperience, setTExperience] = useState<number>(3);
  const [tRate, setTRate] = useState<number>(4500);
  const [tDiplomaText, setTDiplomaText] = useState('');
  const [tBio, setTBio] = useState('');
  const [cvFile, setCvFile] = useState<string>('CV_Candidat_AGED_2026.pdf');
  const [diplomaFile, setDiplomaFile] = useState<string>('Diplome_Academique.pdf');
  const [cniFile, setCniFile] = useState<string>('CNI_Cote_Ivoire.pdf');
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
        return 'Veuillez sélectionner au moins une matière enseignée.';
      }
      if (tLevels.length === 0) {
        return 'Veuillez sélectionner au moins un niveau enseigné.';
      }
      if (!Number.isFinite(tExperience) || tExperience < 1) {
        return 'Veuillez indiquer vos années d’expérience (minimum 1 an).';
      }
      if (!Number.isFinite(tRate) || tRate < 2500) {
        return 'Veuillez indiquer un tarif horaire valide (minimum 2 500 FCFA).';
      }
      if (!tDiplomaText.trim()) {
        return 'Veuillez renseigner votre diplôme principal.';
      }
      if (!tBio.trim()) {
        return 'Veuillez rédiger une courte présentation pédagogique.';
      }
      return null;
    }

    if (!cvFile.trim() || !diplomaFile.trim() || !cniFile.trim()) {
      return 'Veuillez déposer toutes les pièces obligatoires (CV, Diplômes et CNI).';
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
      shortBio: tBio.trim().slice(0, 120) || 'Candidat répétiteur AGED.',
      bio: tBio.trim() || 'Enseignant motivé souhaitant accompagner les élèves en Côte d’Ivoire.',
      diplomas: tDiplomaText.trim() ? [tDiplomaText.trim()] : ['Licence / Master universitaire'],
      experienceYears: tExperience,
      hourlyRate: tRate,
      monthlyRateEstimate: tRate * 22,
      city: 'Abidjan',
      commune: tCommune,
      quartier: tQuartier,
      languages: tLanguages.length > 0 ? tLanguages : ['Français'],
      subjects: tSubjects.length > 0 ? tSubjects : ['Mathématiques'],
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
                    ? 'Matières, niveaux & expérience'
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
              <div className="space-y-4">
                <div>
                  <label className="block text-xs font-semibold text-text-secondary">
                    Matières enseignées (sélection multiple)
                  </label>
                  <div className="mt-2 flex flex-wrap gap-2">
                    {MATIERES_LISTE.map((sub) => (
                      <button
                        key={sub}
                        type="button"
                        onClick={() => toggleItem(tSubjects, sub, setTSubjects)}
                        className={`rounded-lg border px-3 py-1.5 text-xs font-medium transition-colors ${
                          tSubjects.includes(sub)
                            ? 'border-interactive bg-interactive text-white'
                            : 'border-border bg-white text-text-secondary hover:bg-surface-muted'
                        }`}
                      >
                        {sub}
                      </button>
                    ))}
                  </div>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Niveaux enseignés</label>
                  <div className="mt-2 flex flex-wrap gap-2">
                    {NIVEAUX_SCOLAIRES.map((lvl) => (
                      <button
                        key={lvl}
                        type="button"
                        onClick={() => toggleItem(tLevels, lvl, setTLevels)}
                        className={`rounded-lg border px-3 py-1.5 text-xs font-medium transition-colors ${
                          tLevels.includes(lvl)
                            ? 'border-interactive bg-interactive text-white'
                            : 'border-border bg-white text-text-secondary hover:bg-surface-muted'
                        }`}
                      >
                        {lvl}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">
                      Années d’expérience
                    </label>
                    <input
                      type="number"
                      min={1}
                      max={35}
                      value={tExperience}
                      onChange={(e) => setTExperience(Number(e.target.value))}
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm tabular-nums"
                    />
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-text-secondary">
                      Tarif horaire souhaité (FCFA / heure)
                    </label>
                    <input
                      type="number"
                      min={2500}
                      max={15000}
                      step={500}
                      value={tRate}
                      onChange={(e) => setTRate(Number(e.target.value))}
                      className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm tabular-nums"
                    />
                  </div>
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Diplôme principal *</label>
                  <input
                    type="text"
                    required
                    value={tDiplomaText}
                    onChange={(e) => setTDiplomaText(e.target.value)}
                    placeholder="Ex: Master Mathématiques — UFHB Cocody / CAPES ENS Abidjan"
                    className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                  />
                </div>

                <div>
                  <label className="block text-xs font-semibold text-text-secondary">Présentation pédagogique *</label>
                  <textarea
                    rows={3}
                    required
                    value={tBio}
                    onChange={(e) => setTBio(e.target.value)}
                    placeholder="Décrivez votre approche pédagogique et vos résultats avec les élèves..."
                    className="mt-1.5 w-full rounded-xl border border-border-strong px-3.5 py-2.5 text-sm"
                  />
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
                        <p className="text-xs font-semibold text-text-primary">{doc.label}</p>
                        <p className="mt-0.5 flex items-center gap-1 text-xs text-green-700 truncate">
                          <CheckCircle2 className="h-3.5 w-3.5 shrink-0" />
                          {doc.file}
                        </p>
                      </div>
                    </div>
                    <span className="inline-flex items-center gap-1.5 rounded-lg border border-border bg-white px-3 py-1.5 text-xs font-semibold text-text-secondary shrink-0">
                      <Upload className="h-3.5 w-3.5" />
                      Choisir
                    </span>
                    <input
                      type="file"
                      className="sr-only"
                      onChange={(e) => {
                        const f = e.target.files?.[0];
                        if (f) doc.setFile(f.name);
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
                  type="button"
                  onClick={handleNextTutorStep}
                  className="inline-flex items-center gap-2 rounded-xl bg-interactive px-5 py-2.5 text-sm font-semibold text-white hover:bg-interactive-hover"
                >
                  Étape suivante
                  <ArrowRight className="h-4 w-4" />
                </button>
              ) : (
                <button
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

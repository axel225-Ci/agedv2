import React, { useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import {
  Lock,
  Mail,
  ShieldCheck,
  UserCheck,
  GraduationCap,
  Settings2,
  CheckCircle2,
  ArrowRight,
  KeyRound,
} from 'lucide-react';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import { UserRole } from '@/types';

export const LoginPage: React.FC = () => {
  const { login, loginAsDemoRole } = useAuth();
  const { showToast } = useAppData();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const isTeacherMode = searchParams.get('role') === 'repetiteur';

  const [identifier, setIdentifier] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const [forgotMode, setForgotMode] = useState(false);
  const [forgotTarget, setForgotTarget] = useState('');
  const [forgotSent, setForgotSent] = useState(false);

  const [otpModalOpen, setOtpModalOpen] = useState(false);
  const [otpCode, setOtpCode] = useState('');
  const [pendingRole, setPendingRole] = useState<UserRole | null>(null);

  const redirectByRole = (role: UserRole) => {
    if (role === 'admin') navigate('/espace-admin');
    else if (role === 'repetiteur') navigate('/espace-repetiteur');
    else navigate('/espace-parent');
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    if (!identifier.trim() || !password.trim()) {
      setError('Veuillez saisir votre email ou numéro de téléphone ainsi que votre mot de passe.');
      return;
    }
    setSubmitting(true);
    try {
      const u = await login(identifier, password);
      setPendingRole(u.role);
      setOtpModalOpen(true);
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Identifiants invalides.');
    } finally {
      setSubmitting(false);
    }
  };

  const handleVerifyOtp = (e: React.FormEvent) => {
    e.preventDefault();
    setOtpModalOpen(false);
    showToast('Vérification confirmée', 'Bienvenue sur votre espace AGED.');
    redirectByRole(pendingRole || 'parent');
  };

  const handleDemoAccess = (role: UserRole) => {
    const demoUser = loginAsDemoRole(role);
    showToast('Connexion démo active', `Connecté en tant que ${demoUser.name}.`);
    redirectByRole(role);
  };

  return (
    <div className="bg-[#F8FAFC] py-12 sm:py-16">
      <div className="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div className="grid gap-8 lg:grid-cols-12">
          {/* Login Form Card */}
          <div className="rounded-2xl border border-slate-200 bg-white p-7 sm:p-8 lg:col-span-7">
            {forgotMode ? (
              <div>
                <button
                  type="button"
                  onClick={() => {
                    setForgotMode(false);
                    setForgotSent(false);
                  }}
                  className="text-xs font-semibold text-[#0052CC] hover:underline"
                >
                  ← Retour à la connexion
                </button>
                <h1 className="mt-4 font-['Poppins'] text-2xl font-bold text-[#0F2A5F]">
                  Réinitialisation du mot de passe
                </h1>
                <p className="mt-2 text-sm text-slate-600">
                  Indiquez votre adresse email ou numéro de téléphone ivoirien pour recevoir un lien
                  ou code SMS sécurisé.
                </p>

                {forgotSent ? (
                  <div className="mt-6 rounded-xl border border-green-200 bg-green-50 p-5 text-sm text-green-900">
                    <div className="flex items-start gap-2.5">
                      <CheckCircle2 className="mt-0.5 h-5 w-5 text-green-600 shrink-0" />
                      <div>
                        <p className="font-semibold">Code de réinitialisation envoyé</p>
                        <p className="mt-1 text-xs text-green-800">
                          Vérifiez votre boîte mail ou vos SMS ({forgotTarget}) pour définir un
                          nouveau mot de passe.
                        </p>
                      </div>
                    </div>
                  </div>
                ) : (
                  <form
                    onSubmit={(e) => {
                      e.preventDefault();
                      if (!forgotTarget.trim()) return;
                      setForgotSent(true);
                      showToast('Lien envoyé', `Instructions envoyées à ${forgotTarget}.`, 'info');
                    }}
                    className="mt-6 space-y-4"
                  >
                    <div>
                      <label className="block text-xs font-semibold text-slate-700">
                        Email ou téléphone (+225)
                      </label>
                      <input
                        type="text"
                        required
                        value={forgotTarget}
                        onChange={(e) => setForgotTarget(e.target.value)}
                        placeholder="ex: aminata.ouattara@aged-ci.example"
                        className="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm"
                      />
                    </div>
                    <button
                      type="submit"
                      className="w-full rounded-xl bg-[#0052CC] px-4 py-3 text-sm font-semibold text-white hover:bg-[#0042A6]"
                    >
                      Envoyer le code de réinitialisation
                    </button>
                  </form>
                )}
              </div>
            ) : (
              <div>
                <p
                  className={`text-xs font-semibold ${
                    isTeacherMode ? 'text-[#F57C00]' : 'text-[#0052CC]'
                  }`}
                >
                  {isTeacherMode ? 'Espace Enseignant / Répétiteur AGED' : 'Espace membre AGED'}
                </p>
                <h1 className="mt-1 font-['Poppins'] text-2xl font-bold text-[#0F2A5F]">
                  {isTeacherMode
                    ? 'Connexion à votre espace Enseignant'
                    : 'Connexion à votre compte'}
                </h1>
                <p className="mt-2 text-sm text-slate-600">
                  {isTeacherMode
                    ? 'Accédez à vos élèves, votre planning, vos séances déclarées et vos revenus.'
                    : 'Accédez à votre suivi pédagogique, vos plannings et vos paiements sécurisés.'}
                </p>

                {error && (
                  <div className="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {error}
                  </div>
                )}

                <form onSubmit={handleSubmit} className="mt-6 space-y-4">
                  <div>
                    <label htmlFor="login-id" className="block text-xs font-semibold text-slate-700">
                      Adresse email ou téléphone (+225)
                    </label>
                    <div className="relative mt-1.5">
                      <Mail className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                      <input
                        id="login-id"
                        type="text"
                        value={identifier}
                        onChange={(e) => setIdentifier(e.target.value)}
                        placeholder={
                          isTeacherMode
                            ? 'ex: kouassi.yao@aged-ci.example ou +225 07...'
                            : 'ex: aminata.ouattara@aged-ci.example ou +225 07...'
                        }
                        className="w-full rounded-xl border border-slate-300 py-2.5 pl-10 pr-3.5 text-sm"
                      />
                    </div>
                  </div>

                  <div>
                    <div className="flex items-center justify-between">
                      <label htmlFor="login-pw" className="block text-xs font-semibold text-slate-700">
                        Mot de passe
                      </label>
                      <button
                        type="button"
                        onClick={() => setForgotMode(true)}
                        className="text-xs font-semibold text-[#0052CC] hover:underline"
                      >
                        Mot de passe oublié ?
                      </button>
                    </div>
                    <div className="relative mt-1.5">
                      <Lock className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                      <input
                        id="login-pw"
                        type="password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        placeholder="Votre mot de passe"
                        className="w-full rounded-xl border border-slate-300 py-2.5 pl-10 pr-3.5 text-sm"
                      />
                    </div>
                  </div>

                  <button
                    type="submit"
                    disabled={submitting}
                    className="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0052CC] px-5 py-3 text-sm font-semibold text-white hover:bg-[#0042A6] disabled:opacity-60 transition-colors"
                  >
                    {submitting ? 'Connexion en cours...' : 'Se connecter'}
                    <ArrowRight className="h-4 w-4" />
                  </button>
                </form>

                <p className="mt-6 text-center text-sm text-slate-600">
                  {isTeacherMode ? (
                    <>
                      Pas encore inscrit comme répétiteur ?{' '}
                      <Link
                        to="/inscription?role=repetiteur"
                        className="font-semibold text-[#F57C00] hover:underline"
                      >
                        Déposer ma candidature enseignant
                      </Link>
                    </>
                  ) : (
                    <>
                      Nouveau sur AGED ?{' '}
                      <Link to="/inscription" className="font-semibold text-[#0052CC] hover:underline">
                        Créer un compte parent ou répétiteur
                      </Link>
                    </>
                  )}
                </p>
              </div>
            )}
          </div>

          {/* Quick Demo Switcher Panel */}
          <div className="flex flex-col justify-between rounded-2xl border border-slate-200 bg-[#0F2A5F] p-7 text-white lg:col-span-5">
            <div>
              <div className="inline-flex items-center gap-2 text-xs font-semibold text-[#FF9800]">
                <ShieldCheck className="h-4 w-4" />
                Accès Démo Rapide (3 tableaux de bord)
              </div>
              <h2 className="mt-2 font-['Poppins'] text-xl font-bold">
                Testez immédiatement chaque espace AGED
              </h2>
              <p className="mt-2 text-xs leading-relaxed text-blue-100/80">
                Cliquez sur un profil ci-dessous pour explorer toutes les fonctionnalités en mode
                démo interactif (prêt pour connexion au backend Laravel + Sanctum).
              </p>

              <div className="mt-6 space-y-3">
                <button
                  type="button"
                  onClick={() => handleDemoAccess('parent')}
                  className="flex w-full items-center justify-between rounded-xl border border-white/15 bg-white/10 p-4 text-left hover:bg-white/15 transition-colors"
                >
                  <div className="flex items-center gap-3">
                    <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-[#0052CC] text-white shrink-0">
                      <UserCheck className="h-5 w-5" />
                    </div>
                    <div>
                      <p className="text-sm font-bold">Espace Parent</p>
                      <p className="text-xs text-blue-200">Mme Aminata Ouattara · Cocody</p>
                    </div>
                  </div>
                  <ArrowRight className="h-4 w-4 text-blue-200" />
                </button>

                <button
                  type="button"
                  onClick={() => handleDemoAccess('repetiteur')}
                  className={`flex w-full items-center justify-between rounded-xl border p-4 text-left transition-colors ${
                    isTeacherMode
                      ? 'border-[#FF9800] bg-white/15 ring-2 ring-[#FF9800]/60'
                      : 'border-white/15 bg-white/10 hover:bg-white/15'
                  }`}
                >
                  <div className="flex items-center gap-3">
                    <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-[#FF9800] text-white shrink-0">
                      <GraduationCap className="h-5 w-5" />
                    </div>
                    <div>
                      <p className="text-sm font-bold">Espace Répétiteur</p>
                      <p className="text-xs text-blue-200">M. Kouassi Yao Patrick · Maths/PC</p>
                    </div>
                  </div>
                  <ArrowRight className="h-4 w-4 text-blue-200" />
                </button>

                <button
                  type="button"
                  onClick={() => handleDemoAccess('admin')}
                  className="flex w-full items-center justify-between rounded-xl border border-white/15 bg-white/10 p-4 text-left hover:bg-white/15 transition-colors"
                >
                  <div className="flex items-center gap-3">
                    <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-[#16A34A] text-white shrink-0">
                      <Settings2 className="h-5 w-5" />
                    </div>
                    <div>
                      <p className="text-sm font-bold">Espace Administrateur AGED</p>
                      <p className="text-xs text-blue-200">Validation, paiements, logs & réglages</p>
                    </div>
                  </div>
                  <ArrowRight className="h-4 w-4 text-blue-200" />
                </button>
              </div>
            </div>

            <p className="mt-6 border-t border-white/10 pt-4 text-[11px] text-blue-200/75">
              Sécurité : authentification par jeton Bearer Sanctum, vérification email/SMS et
              journalisation complète des connexions.
            </p>
          </div>
        </div>
      </div>

      {/* Simulated Email/Phone Verification Modal */}
      {otpModalOpen && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-[#0F2A5F]/60 p-4"
          role="dialog"
          aria-modal="true"
        >
          <form
            onSubmit={handleVerifyOtp}
            className="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl"
          >
            <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-[#0052CC]">
              <KeyRound className="h-5 w-5" />
            </div>
            <h2 className="mt-4 font-['Poppins'] text-lg font-bold text-[#0F2A5F]">
              Vérification sécurisée (Email / SMS)
            </h2>
            <p className="mt-1.5 text-xs leading-relaxed text-slate-600">
              Un code à 6 chiffres a été envoyé à <strong>{identifier}</strong>. En mode démo,
              saisissez n’importe quel code (ex: <strong>482910</strong>).
            </p>
            <input
              type="text"
              value={otpCode}
              onChange={(e) => setOtpCode(e.target.value)}
              placeholder="482910"
              className="mt-4 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-center font-mono text-lg tracking-widest"
            />
            <div className="mt-5 flex justify-end gap-2">
              <button
                type="button"
                onClick={() => setOtpModalOpen(false)}
                className="rounded-lg border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-600"
              >
                Annuler
              </button>
              <button
                type="submit"
                className="rounded-lg bg-[#0052CC] px-4 py-2 text-xs font-semibold text-white hover:bg-[#0042A6]"
              >
                Valider et accéder
              </button>
            </div>
          </form>
        </div>
      )}
    </div>
  );
};

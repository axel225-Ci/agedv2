import React, { useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import { AnimatePresence, motion, useReducedMotion } from 'framer-motion';
import {
  ArrowLeft,
  ArrowRight,
  CheckCircle2,
  Eye,
  EyeOff,
  KeyRound,
  Loader2,
  Lock,
  Mail,
} from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import {
  MaskedTextReveal,
  MOTION_DURATION,
  MOTION_EASE,
} from '@/components/MotionPrimitives';
import { UserRole } from '@/types';

export const LoginPage: React.FC = () => {
  const { login, loginAsDemoRole } = useAuth();
  const { showToast } = useAppData();
  const navigate = useNavigate();
  const prefersReduced = useReducedMotion();
  const [searchParams] = useSearchParams();
  const isTeacherMode = searchParams.get('role') === 'repetiteur';

  const [identifier, setIdentifier] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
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

  const registerPath = isTeacherMode ? '/inscription?role=repetiteur' : '/inscription';

  return (
    <section
      aria-labelledby="login-title"
      className="relative isolate flex min-h-[calc(100vh-4.5rem)] w-full max-w-full flex-col justify-center overflow-x-clip bg-canvas px-4 py-10 text-text-primary sm:px-6 sm:py-16 lg:px-8"
    >
      {/* Arrière-plan discret cohérent avec WelcomeGate & Commencer */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 -z-10 overflow-hidden"
      >
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  x: [0, 16, -10, 0],
                  y: [0, -12, 10, 0],
                }
          }
          transition={{ duration: 26, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute -left-24 top-12 h-80 w-80 rounded-full bg-brand-soft/60 blur-3xl sm:h-[24rem] sm:w-[24rem]"
        />
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  x: [0, -14, 10, 0],
                  y: [0, 14, -10, 0],
                }
          }
          transition={{ duration: 28, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-surface-muted/90 blur-2xl sm:h-[26rem] sm:w-[26rem]"
        />
        <motion.div
          animate={
            prefersReduced
              ? undefined
              : {
                  rotate: [0, 5, -4, 0],
                  y: [0, -8, 8, 0],
                }
          }
          transition={{ duration: 24, repeat: Infinity, ease: 'easeInOut' }}
          className="absolute right-[10%] top-[16%] hidden h-48 w-48 rounded-full border border-border/70 lg:block"
        />
      </div>

      <div className="mx-auto flex w-full max-w-md flex-col items-center">
        {/* 1. Logo AGED — Masked Reveal 1 200 ms */}
        <div className="overflow-hidden py-1">
          <motion.div
            initial={prefersReduced ? false : { y: '110%', opacity: 0.01 }}
            animate={{ y: '0%', opacity: 1 }}
            transition={{
              duration: MOTION_DURATION.section,
              delay: 0.05,
              ease: MOTION_EASE.reveal,
            }}
          >
            <BrandLogo compact />
          </motion.div>
        </div>

        {/* 2. Titre & 3. Sous-titre */}
        <div className="mt-7 w-full text-center sm:mt-8">
          <MaskedTextReveal
            as="h1"
            id="login-title"
            trigger="mount"
            delay={0.16}
            duration={MOTION_DURATION.heading}
            className="text-balance font-serif text-3xl font-medium tracking-tight text-text-primary sm:text-4xl"
          >
            {forgotMode ? 'Mot de passe oublié.' : 'Heureux de vous retrouver.'}
          </MaskedTextReveal>

          <MaskedTextReveal
            as="p"
            trigger="mount"
            delay={0.34}
            duration={MOTION_DURATION.section}
            className="mt-3 text-sm font-medium text-text-secondary sm:text-base"
          >
            {forgotMode
              ? 'Recevez un code sécurisé par email ou SMS.'
              : isTeacherMode
                ? 'Connectez-vous à votre espace enseignant.'
                : 'Connectez-vous à votre compte.'}
          </MaskedTextReveal>
        </div>

        {/* 4. Formulaire — Révélation douce par masque (1 200 ms) */}
        <motion.div
          initial={
            prefersReduced
              ? false
              : { clipPath: 'inset(0% 0% 100% 0%)', opacity: 0.2 }
          }
          animate={
            prefersReduced
              ? undefined
              : {
                  clipPath: 'inset(0% 0% 0% 0%)',
                  opacity: 1,
                  transitionEnd: { clipPath: 'none' },
                }
          }
          transition={{
            duration: MOTION_DURATION.section,
            delay: 0.42,
            ease: MOTION_EASE.reveal,
          }}
          className="mt-8 w-full rounded-2xl border border-border bg-surface p-6 shadow-card sm:p-8"
        >
          <AnimatePresence mode="wait" initial={false}>
            {forgotMode ? (
              <motion.div
                key="forgot-form"
                initial={prefersReduced ? false : { opacity: 0, y: 8 }}
                animate={{ opacity: 1, y: 0 }}
                exit={prefersReduced ? undefined : { opacity: 0, y: -6 }}
                transition={{ duration: 0.25, ease: MOTION_EASE.ui }}
              >
                <button
                  type="button"
                  onClick={() => {
                    setForgotMode(false);
                    setForgotSent(false);
                  }}
                  className="aged-focus inline-flex items-center gap-1.5 rounded-sm text-xs font-semibold text-interactive transition-colors hover:text-interactive-hover hover:underline"
                >
                  <ArrowLeft className="h-3.5 w-3.5" aria-hidden="true" />
                  Retour à la connexion
                </button>

                {forgotSent ? (
                  <motion.div
                    initial={prefersReduced ? false : { opacity: 0, y: 6 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{ duration: 0.25, ease: MOTION_EASE.ui }}
                    className="mt-5 rounded-xl border border-success/30 bg-success-soft p-5 text-sm text-text-primary"
                  >
                    <div className="flex items-start gap-2.5">
                      <CheckCircle2 className="mt-0.5 h-5 w-5 shrink-0 text-success" aria-hidden="true" />
                      <div>
                        <p className="font-semibold">Code de réinitialisation envoyé</p>
                        <p className="mt-1 text-xs leading-relaxed text-text-secondary">
                          Vérifiez votre boîte mail ou vos SMS ({forgotTarget}) pour définir un
                          nouveau mot de passe.
                        </p>
                      </div>
                    </div>
                  </motion.div>
                ) : (
                  <form
                    onSubmit={(e) => {
                      e.preventDefault();
                      if (!forgotTarget.trim()) return;
                      setForgotSent(true);
                      showToast('Lien envoyé', `Instructions envoyées à ${forgotTarget}.`, 'info');
                    }}
                    className="mt-5 space-y-5"
                  >
                    <div>
                      <label htmlFor="forgot-target" className="block text-xs font-semibold text-text-secondary">
                        Email ou téléphone (+225)
                      </label>
                      <input
                        id="forgot-target"
                        type="text"
                        required
                        value={forgotTarget}
                        onChange={(e) => setForgotTarget(e.target.value)}
                        placeholder="ex: aminata.ouattara@aged-ci.example"
                        className="mt-2 w-full rounded-xl border border-border-strong bg-canvas px-4 py-3 text-base text-text-primary transition-all duration-200 ease-premium placeholder:text-text-muted/70 focus:border-interactive focus:outline-none focus:ring-4 focus:ring-focus-ring/15 sm:text-sm"
                      />
                    </div>
                    <button
                      type="submit"
                      className="aged-focus btn-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3.5 text-sm font-medium transition-transform duration-200 hover:-translate-y-0.5 active:scale-[0.99]"
                    >
                      Envoyer le code
                      <ArrowRight className="h-4 w-4" aria-hidden="true" />
                    </button>
                  </form>
                )}
              </motion.div>
            ) : (
              <motion.div
                key="login-form"
                initial={prefersReduced ? false : { opacity: 0, y: 8 }}
                animate={{ opacity: 1, y: 0 }}
                exit={prefersReduced ? undefined : { opacity: 0, y: -6 }}
                transition={{ duration: 0.25, ease: MOTION_EASE.ui }}
              >
                {/* Message d'erreur avec apparition fluide */}
                <AnimatePresence initial={false}>
                  {error && (
                    <motion.div
                      key="login-error"
                      role="alert"
                      initial={prefersReduced ? false : { opacity: 0, y: -6, height: 0 }}
                      animate={{ opacity: 1, y: 0, height: 'auto' }}
                      exit={prefersReduced ? undefined : { opacity: 0, y: -4, height: 0 }}
                      transition={{ duration: 0.25, ease: MOTION_EASE.ui }}
                      className="mb-5 overflow-hidden"
                    >
                      <div className="rounded-xl border border-danger/30 bg-danger-soft px-4 py-3 text-sm text-danger">
                        {error}
                      </div>
                    </motion.div>
                  )}
                </AnimatePresence>

                <form onSubmit={handleSubmit} className="space-y-5" noValidate>
                  <div>
                    <label htmlFor="login-id" className="block text-xs font-semibold text-text-secondary">
                      Email ou téléphone (+225)
                    </label>
                    <div className="relative mt-2">
                      <Mail
                        className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted transition-colors"
                        aria-hidden="true"
                      />
                      <input
                        id="login-id"
                        type="text"
                        autoComplete="username"
                        value={identifier}
                        onChange={(e) => setIdentifier(e.target.value)}
                        placeholder={
                          isTeacherMode
                            ? 'kouassi.yao@aged-ci.example'
                            : 'aminata.ouattara@aged-ci.example'
                        }
                        className="w-full rounded-xl border border-border-strong bg-canvas py-3 pl-10 pr-4 text-base text-text-primary transition-all duration-200 ease-premium placeholder:text-text-muted/70 focus:border-interactive focus:outline-none focus:ring-4 focus:ring-focus-ring/15 sm:text-sm"
                      />
                    </div>
                  </div>

                  <div>
                    <div className="flex items-center justify-between gap-2">
                      <label htmlFor="login-pw" className="block text-xs font-semibold text-text-secondary">
                        Mot de passe
                      </label>
                      <button
                        type="button"
                        onClick={() => setForgotMode(true)}
                        className="aged-focus rounded-sm text-xs font-medium text-interactive transition-colors hover:text-interactive-hover hover:underline"
                      >
                        Mot de passe oublié ?
                      </button>
                    </div>
                    <div className="relative mt-2">
                      <Lock
                        className="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-text-muted"
                        aria-hidden="true"
                      />
                      <input
                        id="login-pw"
                        type={showPassword ? 'text' : 'password'}
                        autoComplete="current-password"
                        value={password}
                        onChange={(e) => setPassword(e.target.value)}
                        placeholder="Votre mot de passe"
                        className="w-full rounded-xl border border-border-strong bg-canvas py-3 pl-10 pr-11 text-base text-text-primary transition-all duration-200 ease-premium placeholder:text-text-muted/70 focus:border-interactive focus:outline-none focus:ring-4 focus:ring-focus-ring/15 sm:text-sm"
                      />
                      <button
                        type="button"
                        onClick={() => setShowPassword((prev) => !prev)}
                        aria-label={showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'}
                        className="aged-focus absolute right-2.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-text-muted transition-colors hover:bg-surface-muted hover:text-interactive"
                      >
                        <AnimatePresence mode="wait" initial={false}>
                          <motion.span
                            key={showPassword ? 'hide' : 'show'}
                            initial={prefersReduced ? false : { opacity: 0, scale: 0.8 }}
                            animate={{ opacity: 1, scale: 1 }}
                            exit={prefersReduced ? undefined : { opacity: 0, scale: 0.8 }}
                            transition={{ duration: 0.16, ease: MOTION_EASE.ui }}
                            className="inline-flex"
                          >
                            {showPassword ? (
                              <EyeOff className="h-4 w-4" aria-hidden="true" />
                            ) : (
                              <Eye className="h-4 w-4" aria-hidden="true" />
                            )}
                          </motion.span>
                        </AnimatePresence>
                      </button>
                    </div>
                  </div>

                  {/* 5. Bouton Se connecter — apparition différée + retour visuel subtil */}
                  <motion.div
                    initial={prefersReduced ? false : { opacity: 0, y: 10 }}
                    animate={{ opacity: 1, y: 0 }}
                    transition={{
                      duration: MOTION_DURATION.secondary,
                      delay: 0.62,
                      ease: MOTION_EASE.reveal,
                    }}
                    className="pt-1"
                  >
                    <motion.button
                      type="submit"
                      disabled={submitting}
                      whileHover={prefersReduced || submitting ? undefined : { y: -1 }}
                      whileTap={prefersReduced || submitting ? undefined : { scale: 0.99 }}
                      transition={{ duration: 0.2, ease: MOTION_EASE.ui }}
                      className="aged-focus btn-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3.5 text-sm font-medium disabled:cursor-not-allowed disabled:opacity-70"
                    >
                      {submitting ? (
                        <>
                          <Loader2 className="h-4 w-4 animate-spin" aria-hidden="true" />
                          <span>Connexion en cours…</span>
                        </>
                      ) : (
                        <>
                          <span>Se connecter</span>
                          <ArrowRight className="h-4 w-4" aria-hidden="true" />
                        </>
                      )}
                    </motion.button>
                  </motion.div>
                </form>
              </motion.div>
            )}
          </AnimatePresence>
        </motion.div>

        {/* 6. Liens secondaires — apparition finale discrète */}
        <motion.div
          initial={prefersReduced ? false : { opacity: 0, y: 10 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{
            duration: MOTION_DURATION.section,
            delay: 0.86,
            ease: MOTION_EASE.reveal,
          }}
          className="mt-7 flex flex-col items-center gap-3 text-center"
        >
          <p className="text-sm text-text-secondary">
            Pas encore de compte ?{' '}
            <Link
              to={registerPath}
              className="aged-focus font-medium text-interactive underline decoration-brand-border underline-offset-4 transition-colors hover:text-interactive-hover hover:decoration-interactive"
            >
              Créer un compte
            </Link>
          </p>

          <p className="text-xs text-text-muted">
            Accès démo :{' '}
            <button
              type="button"
              onClick={() => handleDemoAccess('parent')}
              className="aged-focus cursor-pointer font-medium text-text-secondary underline decoration-border underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive"
            >
              Parent
            </button>
            <span className="mx-2" aria-hidden="true">·</span>
            <button
              type="button"
              onClick={() => handleDemoAccess('repetiteur')}
              className={`aged-focus cursor-pointer font-medium underline underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive ${
                isTeacherMode
                  ? 'text-interactive decoration-brand-border'
                  : 'text-text-secondary decoration-border'
              }`}
            >
              Répétiteur
            </button>
            <span className="mx-2" aria-hidden="true">·</span>
            <button
              type="button"
              onClick={() => handleDemoAccess('admin')}
              className="aged-focus cursor-pointer font-medium text-text-secondary underline decoration-border underline-offset-4 transition-colors hover:text-interactive hover:decoration-interactive"
            >
              Admin
            </button>
          </p>
        </motion.div>
      </div>

      {/* Modale de vérification OTP existante */}
      <AnimatePresence>
        {otpModalOpen && (
          <motion.div
            initial={prefersReduced ? false : { opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={prefersReduced ? undefined : { opacity: 0 }}
            transition={{ duration: 0.2, ease: MOTION_EASE.ui }}
            className="fixed inset-0 z-50 flex items-center justify-center bg-text-primary/45 p-4 backdrop-blur-[2px]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="otp-modal-title"
          >
            <motion.form
              onSubmit={handleVerifyOtp}
              initial={prefersReduced ? false : { opacity: 0, scale: 0.97, y: 10 }}
              animate={{ opacity: 1, scale: 1, y: 0 }}
              exit={prefersReduced ? undefined : { opacity: 0, scale: 0.97, y: 8 }}
              transition={{ duration: 0.25, ease: MOTION_EASE.ui }}
              className="w-full max-w-md rounded-2xl border border-border bg-surface p-6 shadow-float sm:p-7"
            >
              <div className="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-soft text-brand">
                <KeyRound className="h-5 w-5" aria-hidden="true" />
              </div>
              <h2 id="otp-modal-title" className="mt-4 font-serif text-2xl font-medium text-text-primary">
                Vérification sécurisée
              </h2>
              <p className="mt-1.5 text-xs leading-relaxed text-text-secondary">
                Un code à 6 chiffres a été envoyé à <strong>{identifier}</strong>. En mode démo,
                saisissez n’importe quel code (ex: <strong>482910</strong>).
              </p>
              <input
                type="text"
                inputMode="numeric"
                value={otpCode}
                onChange={(e) => setOtpCode(e.target.value)}
                placeholder="482910"
                className="mt-4 w-full rounded-xl border border-border-strong bg-canvas px-4 py-3 text-center font-mono text-lg tracking-widest text-text-primary transition-all duration-200 focus:border-interactive focus:outline-none focus:ring-4 focus:ring-focus-ring/15"
              />
              <div className="mt-5 flex justify-end gap-2.5">
                <button
                  type="button"
                  onClick={() => setOtpModalOpen(false)}
                  className="aged-focus btn-secondary rounded-xl px-4 py-2.5 text-xs font-semibold"
                >
                  Annuler
                </button>
                <button
                  type="submit"
                  className="aged-focus btn-primary rounded-xl px-5 py-2.5 text-xs font-semibold"
                >
                  Valider et accéder
                </button>
              </div>
            </motion.form>
          </motion.div>
        )}
      </AnimatePresence>
    </section>
  );
};

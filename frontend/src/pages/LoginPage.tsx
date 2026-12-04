import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { Lock, Mail } from 'lucide-react';
import { useAuth } from '@/context/AuthContext';

export function LoginPage() {
  const { login } = useAuth();
  const navigate = useNavigate();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError(null);
    setLoading(true);
    try {
      await login(email, password);
      navigate('/dashboard');
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Identifiants invalides.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="mx-auto flex min-h-[calc(100vh-140px)] max-w-md items-center px-4 py-12">
      <div className="w-full rounded-3xl border border-slate-200/80 bg-white p-7 shadow-card">
        <h1 className="text-2xl font-extrabold text-ink">Connexion à AGED v2</h1>
        <p className="mt-1 text-sm text-ink-muted">
          Accédez à votre espace Parent, Répétiteur ou Administrateur.
        </p>

        {error && (
          <div className="mt-4 rounded-xl bg-red-50 p-3 text-xs font-semibold text-red-700">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit} className="mt-6 space-y-4">
          <div>
            <label className="block text-xs font-bold uppercase tracking-wider text-ink-muted">
              Adresse email
            </label>
            <div className="mt-1.5 flex items-center gap-2 rounded-xl border border-slate-200 bg-surface px-3 py-2.5 focus-within:border-primary">
              <Mail className="h-4 w-4 text-ink-muted" />
              <input
                type="email"
                required
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder="parent@aged.ci"
                className="w-full bg-transparent text-sm text-ink focus:outline-none"
              />
            </div>
          </div>

          <div>
            <label className="block text-xs font-bold uppercase tracking-wider text-ink-muted">
              Mot de passe
            </label>
            <div className="mt-1.5 flex items-center gap-2 rounded-xl border border-slate-200 bg-surface px-3 py-2.5 focus-within:border-primary">
              <Lock className="h-4 w-4 text-ink-muted" />
              <input
                type="password"
                required
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="••••••••"
                className="w-full bg-transparent text-sm text-ink focus:outline-none"
              />
            </div>
          </div>

          <button
            type="submit"
            disabled={loading}
            className="w-full rounded-xl bg-primary py-3 text-sm font-bold text-white transition hover:bg-primary-600 disabled:opacity-60"
          >
            {loading ? 'Connexion…' : 'Se connecter'}
          </button>
        </form>

        <div className="mt-5 rounded-2xl bg-surface-low p-3 text-xs text-ink-muted">
          <p className="font-bold text-ink">Comptes de démo (mot de passe : password) :</p>
          <div className="mt-2 flex flex-wrap gap-1.5">
            {['parent@aged.ci', 'tutor@aged.ci', 'admin@aged.ci'].map((demo) => (
              <button
                key={demo}
                type="button"
                onClick={() => {
                  setEmail(demo);
                  setPassword('password');
                }}
                className="rounded-lg bg-white px-2.5 py-1 font-semibold text-primary shadow-subtle hover:bg-primary-50"
              >
                {demo}
              </button>
            ))}
          </div>
        </div>

        <p className="mt-5 text-center text-xs text-ink-muted">
          Pas encore de compte ?{' '}
          <Link to="/register" className="font-bold text-primary hover:underline">
            Créer un compte
          </Link>
        </p>
      </div>
    </div>
  );
}

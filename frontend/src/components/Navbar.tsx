import { Link, NavLink, useNavigate } from 'react-router-dom';
import { GraduationCap, LogOut, Menu, User as UserIcon, X } from 'lucide-react';
import { useState } from 'react';
import { useAuth } from '@/context/AuthContext';

export function Navbar() {
  const { user, logout } = useAuth();
  const navigate = useNavigate();
  const [open, setOpen] = useState(false);

  const handleLogout = async () => {
    await logout();
    navigate('/');
  };

  const navLinkClass = ({ isActive }: { isActive: boolean }) =>
    `text-sm font-semibold transition-colors ${
      isActive ? 'text-primary' : 'text-ink-muted hover:text-primary'
    }`;

  return (
    <header className="sticky top-0 z-50 border-b border-slate-200/80 glass-nav">
      <div className="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        <Link to="/" className="flex items-center gap-2.5">
          <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white shadow-sm">
            <GraduationCap className="h-5 w-5" />
          </div>
          <div>
            <div className="flex items-center gap-1.5">
              <span className="text-lg font-extrabold tracking-tight text-ink">AGED</span>
              <span className="rounded-full bg-secondary-50 px-2 py-0.5 text-[11px] font-bold text-secondary-700">
                v2
              </span>
            </div>
            <p className="hidden text-[11px] font-medium text-ink-muted sm:block">
              Excellence Académique à Domicile
            </p>
          </div>
        </Link>

        <nav className="hidden items-center gap-7 md:flex">
          <NavLink to="/" className={navLinkClass}>
            Accueil
          </NavLink>
          <NavLink to="/tutors" className={navLinkClass}>
            Trouver un répétiteur
          </NavLink>
          {user && (
            <NavLink to="/dashboard" className={navLinkClass}>
              Tableau de bord
            </NavLink>
          )}
        </nav>

        <div className="hidden items-center gap-3 md:flex">
          {user ? (
            <>
              <Link
                to="/dashboard"
                className="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-ink shadow-subtle transition hover:border-primary/40"
              >
                <UserIcon className="h-4 w-4 text-primary" />
                <span>{user.name}</span>
                <span className="rounded-md bg-primary-50 px-1.5 py-0.5 text-[11px] font-bold uppercase text-primary">
                  {user.role}
                </span>
              </Link>
              <button
                onClick={handleLogout}
                className="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-sm font-semibold text-ink-muted transition hover:bg-red-50 hover:text-red-600"
                title="Se déconnecter"
              >
                <LogOut className="h-4 w-4" />
              </button>
            </>
          ) : (
            <>
              <Link
                to="/login"
                className="rounded-xl px-4 py-2 text-sm font-semibold text-ink transition hover:bg-surface-low"
              >
                Connexion
              </Link>
              <Link
                to="/register"
                className="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-600"
              >
                Créer un compte
              </Link>
            </>
          )}
        </div>

        <button
          className="rounded-xl p-2 text-ink md:hidden"
          onClick={() => setOpen((v) => !v)}
          aria-label="Menu"
        >
          {open ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
        </button>
      </div>

      {open && (
        <div className="border-t border-slate-200 bg-white px-4 py-4 md:hidden">
          <div className="flex flex-col gap-3">
            <Link to="/" onClick={() => setOpen(false)} className="text-sm font-semibold text-ink">
              Accueil
            </Link>
            <Link
              to="/tutors"
              onClick={() => setOpen(false)}
              className="text-sm font-semibold text-ink"
            >
              Trouver un répétiteur
            </Link>
            {user ? (
              <>
                <Link
                  to="/dashboard"
                  onClick={() => setOpen(false)}
                  className="text-sm font-semibold text-primary"
                >
                  Tableau de bord ({user.name})
                </Link>
                <button
                  onClick={() => {
                    setOpen(false);
                    handleLogout();
                  }}
                  className="text-left text-sm font-semibold text-red-600"
                >
                  Se déconnecter
                </button>
              </>
            ) : (
              <div className="flex gap-2 pt-2">
                <Link
                  to="/login"
                  onClick={() => setOpen(false)}
                  className="flex-1 rounded-xl border border-slate-200 py-2 text-center text-sm font-semibold text-ink"
                >
                  Connexion
                </Link>
                <Link
                  to="/register"
                  onClick={() => setOpen(false)}
                  className="flex-1 rounded-xl bg-primary py-2 text-center text-sm font-semibold text-white"
                >
                  Inscription
                </Link>
              </div>
            )}
          </div>
        </div>
      )}
    </header>
  );
}

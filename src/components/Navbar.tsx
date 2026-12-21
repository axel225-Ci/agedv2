import React, { useEffect, useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import { Menu, X, LayoutDashboard, LogOut } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { Avatar } from '@/components/Avatar';
import { useAuth } from '@/context/AuthContext';

const PUBLIC_LINKS = [
  { to: '/accueil', label: 'Accueil' },
  { to: '/a-propos', label: 'À propos' },
  { to: '/services', label: 'Nos services' },
  { to: '/repetiteurs', label: 'Trouver un répétiteur' },
  { to: '/tarifs', label: 'Tarifs' },
  { to: '/blog', label: 'Blog' },
  { to: '/contact', label: 'Contact' },
];

export const Navbar: React.FC = () => {
  const { user, logout } = useAuth();
  const [mobileOpen, setMobileOpen] = useState(false);
  const navigate = useNavigate();

  const dashboardPath =
    user?.role === 'admin'
      ? '/espace-admin'
      : user?.role === 'repetiteur'
      ? '/espace-repetiteur'
      : '/espace-parent';

  const handleLogout = async () => {
    await logout();
    setMobileOpen(false);
    navigate('/');
  };

  useEffect(() => {
    if (!mobileOpen) return;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';

    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setMobileOpen(false);
      }
    };
    window.addEventListener('keydown', onKeyDown);

    return () => {
      document.body.style.overflow = prevOverflow;
      window.removeEventListener('keydown', onKeyDown);
    };
  }, [mobileOpen]);

  return (
    <>
      <header className="sticky top-0 z-40 border-b border-slate-200/80 glass-header no-print">
      <div className="mx-auto flex h-16 max-w-7xl items-center justify-between gap-2 sm:gap-4 px-4 sm:px-6 lg:px-8">
        <Link
          to="/accueil"
          className="order-2 xl:order-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] rounded-lg"
          aria-label="AGED — Accueil"
        >
          <BrandLogo compact />
        </Link>

        <nav
          aria-label="Navigation principale"
          className="hidden xl:flex items-center gap-6 text-sm font-medium text-slate-600"
        >
          {PUBLIC_LINKS.map((item) => (
            <NavLink
              key={item.to}
              to={item.to}
              end={item.to === '/accueil'}
              className={({ isActive }) =>
                `whitespace-nowrap shrink-0 py-1 transition-colors border-b-2 ${
                  isActive
                    ? 'border-[#0052CC] text-[#0052CC] font-semibold'
                    : 'border-transparent hover:text-[#0F2A5F] hover:border-slate-300'
                }`
              }
            >
              {item.label}
            </NavLink>
          ))}
        </nav>

        <div className="hidden xl:flex items-center gap-3 shrink-0">
          {user ? (
            <>
              <Link
                to={dashboardPath}
                className="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm font-medium text-[#0F2A5F] hover:border-[#0052CC]/40 hover:bg-blue-50/50 transition-colors whitespace-nowrap shrink-0"
              >
                <Avatar src={user.avatarUrl} name={user.name} size="sm" className="!h-7 !w-7 !rounded-md" />
                <span className="max-w-[140px] truncate">{user.firstName}</span>
                <LayoutDashboard className="h-4 w-4 text-[#0052CC]" aria-hidden="true" />
              </Link>
              <button
                type="button"
                onClick={handleLogout}
                title="Déconnexion"
                aria-label="Se déconnecter"
                className="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors"
              >
                <LogOut className="h-4 w-4" />
              </button>
            </>
          ) : (
            <>
              <Link
                to="/connexion"
                className="rounded-lg px-4 py-2 text-sm font-medium text-[#0F2A5F] hover:bg-slate-100 transition-colors whitespace-nowrap shrink-0"
              >
                Connexion
              </Link>
              <Link
                to="/choisir-profil"
                className="rounded-lg bg-[#0052CC] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0042A6] transition-colors whitespace-nowrap shrink-0"
              >
                Commencer
              </Link>
            </>
          )}
        </div>

        <div className="order-1 flex items-center gap-2 xl:order-none xl:hidden">
          <button
            type="button"
            onClick={() => setMobileOpen((prev) => !prev)}
            aria-label={mobileOpen ? 'Fermer le menu' : 'Ouvrir le menu'}
            aria-expanded={mobileOpen}
            className="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
          >
            {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
          </button>
          {user && (
            <Link
              to={dashboardPath}
              className="inline-flex items-center gap-1.5 rounded-lg bg-[#0052CC] px-3 py-1.5 text-xs font-semibold text-white whitespace-nowrap"
            >
              <LayoutDashboard className="h-3.5 w-3.5" aria-hidden="true" />
              Mon espace
            </Link>
          )}
        </div>
        </div>
      </header>

      {/* Mobile backdrop */}
      {mobileOpen && (
        <div
          className="fixed inset-0 z-40 bg-[#0F2A5F]/45 backdrop-blur-[1px] transition-opacity duration-200 xl:hidden"
          onClick={() => setMobileOpen(false)}
          aria-hidden="true"
        />
      )}

      {/* Left-side mobile slide-over drawer */}
      <aside
        aria-label="Menu mobile"
        className={`fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] flex-col border-r border-slate-200 bg-white shadow-2xl transition-transform duration-200 ease-out xl:hidden no-print ${
          mobileOpen ? 'translate-x-0 pointer-events-auto visible' : '-translate-x-full pointer-events-none invisible'
        }`}
      >
        <div className="flex h-16 items-center justify-between border-b border-slate-200 px-5">
          <Link
            to="/accueil"
            onClick={() => setMobileOpen(false)}
            className="rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC]"
            aria-label="AGED — Accueil"
          >
            <BrandLogo compact />
          </Link>
          <button
            type="button"
            onClick={() => setMobileOpen(false)}
            aria-label="Fermer le menu"
            className="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50"
          >
            <X className="h-5 w-5" />
          </button>
        </div>

        <nav className="flex-1 space-y-1 overflow-y-auto px-4 py-4" aria-label="Navigation mobile">
          {PUBLIC_LINKS.map((item) => (
            <NavLink
              key={item.to}
              to={item.to}
              end={item.to === '/accueil'}
              onClick={() => setMobileOpen(false)}
              className={({ isActive }) =>
                `block rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors ${
                  isActive
                    ? 'bg-blue-50 text-[#0052CC] font-semibold'
                    : 'text-slate-700 hover:bg-slate-50'
                }`
              }
            >
              {item.label}
            </NavLink>
          ))}
          <NavLink
            to="/faq"
            onClick={() => setMobileOpen(false)}
            className={({ isActive }) =>
              `block rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors ${
                isActive ? 'bg-blue-50 text-[#0052CC] font-semibold' : 'text-slate-700 hover:bg-slate-50'
              }`
            }
          >
            FAQ
          </NavLink>
        </nav>

        <div className="flex flex-col gap-2 border-t border-slate-200 p-4">
          {user ? (
            <>
              <Link
                to={dashboardPath}
                onClick={() => setMobileOpen(false)}
                className="flex items-center justify-center gap-2 rounded-xl bg-[#0052CC] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#0042A6] transition-colors"
              >
                <LayoutDashboard className="h-4 w-4" />
                Mon tableau de bord ({user.firstName})
              </Link>
              <button
                type="button"
                onClick={handleLogout}
                className="flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-red-50 hover:text-red-600 transition-colors"
              >
                <LogOut className="h-4 w-4" />
                Déconnexion
              </button>
            </>
          ) : (
            <div className="grid grid-cols-2 gap-2">
              <Link
                to="/connexion"
                onClick={() => setMobileOpen(false)}
                className="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-[#0F2A5F] hover:bg-slate-50"
              >
                Connexion
              </Link>
              <Link
                to="/choisir-profil"
                onClick={() => setMobileOpen(false)}
                className="rounded-xl bg-[#0052CC] px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-[#0042A6]"
              >
                Commencer
              </Link>
            </div>
          )}
        </div>
      </aside>
    </>
  );
};

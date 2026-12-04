import React, { useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import { Menu, X, LayoutDashboard, LogOut } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { Avatar } from '@/components/Avatar';
import { useAuth } from '@/context/AuthContext';

const PUBLIC_LINKS = [
  { to: '/', label: 'Accueil' },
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

  return (
    <header className="sticky top-0 z-40 border-b border-slate-200/80 glass-header no-print">
      <div className="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <Link
          to="/"
          className="focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0052CC] rounded-lg"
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
              end={item.to === '/'}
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
                to="/inscription"
                className="rounded-lg bg-[#0052CC] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0042A6] transition-colors whitespace-nowrap shrink-0"
              >
                Inscription
              </Link>
            </>
          )}
        </div>

        <div className="flex items-center gap-2 xl:hidden">
          {user && (
            <Link
              to={dashboardPath}
              className="inline-flex items-center gap-1.5 rounded-lg bg-[#0052CC] px-3 py-1.5 text-xs font-semibold text-white whitespace-nowrap"
            >
              <LayoutDashboard className="h-3.5 w-3.5" aria-hidden="true" />
              Mon espace
            </Link>
          )}
          <button
            type="button"
            onClick={() => setMobileOpen((prev) => !prev)}
            aria-label={mobileOpen ? 'Fermer le menu' : 'Ouvrir le menu'}
            aria-expanded={mobileOpen}
            className="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"
          >
            {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
          </button>
        </div>
      </div>

      {mobileOpen && (
        <div className="border-t border-slate-200 bg-white px-4 pb-5 pt-3 shadow-lg xl:hidden">
          <nav className="flex flex-col gap-1" aria-label="Navigation mobile">
            {PUBLIC_LINKS.map((item) => (
              <NavLink
                key={item.to}
                to={item.to}
                end={item.to === '/'}
                onClick={() => setMobileOpen(false)}
                className={({ isActive }) =>
                  `rounded-lg px-3 py-2.5 text-sm font-medium transition-colors ${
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
                `rounded-lg px-3 py-2.5 text-sm font-medium transition-colors ${
                  isActive ? 'bg-blue-50 text-[#0052CC] font-semibold' : 'text-slate-700 hover:bg-slate-50'
                }`
              }
            >
              FAQ
            </NavLink>
          </nav>

          <div className="mt-4 flex flex-col gap-2 border-t border-slate-100 pt-4">
            {user ? (
              <>
                <Link
                  to={dashboardPath}
                  onClick={() => setMobileOpen(false)}
                  className="flex items-center justify-center gap-2 rounded-lg bg-[#0052CC] px-4 py-2.5 text-sm font-semibold text-white"
                >
                  <LayoutDashboard className="h-4 w-4" />
                  Accéder à mon tableau de bord ({user.firstName})
                </Link>
                <button
                  type="button"
                  onClick={handleLogout}
                  className="flex items-center justify-center gap-2 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700"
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
                  className="rounded-lg border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-[#0F2A5F]"
                >
                  Connexion
                </Link>
                <Link
                  to="/inscription"
                  onClick={() => setMobileOpen(false)}
                  className="rounded-lg bg-[#0052CC] px-4 py-2.5 text-center text-sm font-semibold text-white"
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
};

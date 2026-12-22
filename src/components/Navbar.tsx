import React, { useEffect, useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import { AnimatePresence, motion } from 'framer-motion';
import { Menu, X, LayoutDashboard, LogOut } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { Avatar } from '@/components/Avatar';
import { useAuth } from '@/context/AuthContext';
import { SMOOTH_EASE } from '@/components/MotionPrimitives';

const PUBLIC_LINKS = [
  { to: '/accueil', label: 'Accueil' },
  { to: '/a-propos', label: 'À propos' },
  { to: '/services', label: 'Nos services' },
  { to: '/repetiteurs', label: 'Trouver un répétiteur' },
  { to: '/tarifs', label: 'Tarifs' },
  { to: '/blog', label: 'Blog' },
  { to: '/contact', label: 'Contact' },
];

const focusRing =
  'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy/40 focus-visible:ring-offset-2 focus-visible:ring-offset-ivory';

export const Navbar: React.FC = () => {
  const { user, logout } = useAuth();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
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

  // Changement d'apparence discret au défilement (aucune variation de hauteur → zéro décalage).
  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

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
      <header
        className={`no-print sticky top-0 z-40 border-b transition duration-300 ease-premium ${
          scrolled
            ? 'border-line bg-ivory/90 shadow-card backdrop-blur-md'
            : 'border-transparent bg-ivory'
        }`}
      >
        <div className="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:h-18 sm:px-6 lg:px-8">
          <Link
            to="/accueil"
            className={`order-2 rounded-md xl:order-none ${focusRing}`}
            aria-label="AGED — Accueil"
          >
            <BrandLogo compact />
          </Link>

          <nav aria-label="Navigation principale" className="hidden items-center gap-7 xl:flex">
            {PUBLIC_LINKS.map((item) => (
              <NavLink
                key={item.to}
                to={item.to}
                end={item.to === '/accueil'}
                className={({ isActive }) =>
                  `relative shrink-0 whitespace-nowrap rounded-sm py-2 text-sm transition-colors duration-200 ${focusRing} ${
                    isActive ? 'font-medium text-navy' : 'text-ink-soft hover:text-navy'
                  }`
                }
              >
                {({ isActive }) => (
                  <>
                    {item.label}
                    {isActive && (
                      <motion.span
                        layoutId="aged-nav-active"
                        transition={{ duration: 0.35, ease: SMOOTH_EASE }}
                        className="absolute inset-x-0 -bottom-px h-0.5 rounded-full bg-accent"
                        aria-hidden="true"
                      />
                    )}
                  </>
                )}
              </NavLink>
            ))}
          </nav>

          <div className="hidden shrink-0 items-center gap-2 xl:flex">
            {user ? (
              <>
                <Link
                  to={dashboardPath}
                  className={`inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-lg border border-line bg-white px-3 py-1.5 text-sm font-medium text-navy transition-colors duration-200 hover:border-line-strong ${focusRing}`}
                >
                  <Avatar src={user.avatarUrl} name={user.name} size="sm" className="h-7! w-7! rounded-md!" />
                  <span className="max-w-36 truncate">{user.firstName}</span>
                  <LayoutDashboard className="h-4 w-4 text-ink-soft" aria-hidden="true" />
                </Link>
                <button
                  type="button"
                  onClick={handleLogout}
                  title="Déconnexion"
                  aria-label="Se déconnecter"
                  className={`inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line text-ink-soft transition-colors duration-200 hover:border-red-200 hover:bg-red-50 hover:text-red-700 ${focusRing}`}
                >
                  <LogOut className="h-4 w-4" aria-hidden="true" />
                </button>
              </>
            ) : (
              <>
                <Link
                  to="/connexion"
                  className={`shrink-0 whitespace-nowrap rounded-lg px-3.5 py-2 text-sm font-medium text-navy transition-colors duration-200 hover:bg-ivory-deep ${focusRing}`}
                >
                  Connexion
                </Link>
                <Link
                  to="/choisir-profil"
                  className={`shrink-0 whitespace-nowrap rounded-lg bg-navy px-4 py-2 text-sm font-medium text-white transition duration-150 hover:bg-navy-deep active:scale-98 ${focusRing}`}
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
              aria-controls="aged-mobile-menu"
              className={`inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line bg-white text-navy transition-colors duration-200 hover:bg-ivory-deep ${focusRing}`}
            >
              {mobileOpen ? <X className="h-5 w-5" aria-hidden="true" /> : <Menu className="h-5 w-5" aria-hidden="true" />}
            </button>
          </div>

          <div className="order-3 xl:hidden">
            {user ? (
              <Link
                to={dashboardPath}
                className={`inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg bg-navy px-3 py-2 text-xs font-medium text-white ${focusRing}`}
              >
                <LayoutDashboard className="h-3.5 w-3.5" aria-hidden="true" />
                Mon espace
              </Link>
            ) : (
              <Link
                to="/connexion"
                className={`inline-flex items-center whitespace-nowrap rounded-lg px-2 py-2 text-sm font-medium text-navy ${focusRing}`}
              >
                Connexion
              </Link>
            )}
          </div>
        </div>
      </header>

      {/* Fond du menu mobile — fondu */}
      <AnimatePresence>
        {mobileOpen && (
          <motion.div
            key="aged-mobile-backdrop"
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            transition={{ duration: 0.2, ease: 'easeOut' }}
            className="fixed inset-0 z-40 bg-navy/40 xl:hidden"
            onClick={() => setMobileOpen(false)}
            aria-hidden="true"
          />
        )}
      </AnimatePresence>

      {/* Tiroir mobile — translation GPU (transform uniquement) */}
      <aside
        id="aged-mobile-menu"
        aria-label="Menu mobile"
        className={`no-print fixed inset-y-0 left-0 z-50 flex w-80 max-w-[86vw] flex-col border-r border-line bg-ivory shadow-float transition-[transform,visibility] duration-300 ease-premium xl:hidden ${
          mobileOpen ? 'visible translate-x-0' : 'invisible -translate-x-full'
        }`}
      >
        <div className="flex h-16 items-center justify-between border-b border-line px-5">
          <Link
            to="/accueil"
            onClick={() => setMobileOpen(false)}
            className={`rounded-md ${focusRing}`}
            aria-label="AGED — Accueil"
          >
            <BrandLogo compact />
          </Link>
          <button
            type="button"
            onClick={() => setMobileOpen(false)}
            aria-label="Fermer le menu"
            className={`inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line text-navy hover:bg-ivory-deep ${focusRing}`}
          >
            <X className="h-5 w-5" aria-hidden="true" />
          </button>
        </div>

        <nav className="flex-1 overflow-y-auto px-3 py-4" aria-label="Navigation mobile">
          {[...PUBLIC_LINKS, { to: '/faq', label: 'FAQ' }].map((item) => (
            <NavLink
              key={item.to}
              to={item.to}
              end={item.to === '/accueil'}
              onClick={() => setMobileOpen(false)}
              className={({ isActive }) =>
                `flex items-center justify-between border-b border-line/70 px-3 py-3.5 text-base transition-colors duration-200 ${focusRing} ${
                  isActive ? 'font-medium text-navy' : 'text-ink-soft hover:text-navy'
                }`
              }
            >
              {({ isActive }) => (
                <>
                  <span>{item.label}</span>
                  {isActive && <span className="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true" />}
                </>
              )}
            </NavLink>
          ))}
        </nav>

        <div className="flex flex-col gap-2 border-t border-line p-4">
          {user ? (
            <>
              <Link
                to={dashboardPath}
                onClick={() => setMobileOpen(false)}
                className={`flex items-center justify-center gap-2 rounded-lg bg-navy px-4 py-3 text-sm font-medium text-white transition-colors hover:bg-navy-deep ${focusRing}`}
              >
                <LayoutDashboard className="h-4 w-4" aria-hidden="true" />
                Mon tableau de bord ({user.firstName})
              </Link>
              <button
                type="button"
                onClick={handleLogout}
                className={`flex items-center justify-center gap-2 rounded-lg border border-line px-4 py-3 text-sm font-medium text-ink-soft transition-colors hover:bg-red-50 hover:text-red-700 ${focusRing}`}
              >
                <LogOut className="h-4 w-4" aria-hidden="true" />
                Déconnexion
              </button>
            </>
          ) : (
            <div className="grid grid-cols-2 gap-2">
              <Link
                to="/connexion"
                onClick={() => setMobileOpen(false)}
                className={`rounded-lg border border-line bg-white px-4 py-3 text-center text-sm font-medium text-navy hover:border-line-strong ${focusRing}`}
              >
                Connexion
              </Link>
              <Link
                to="/choisir-profil"
                onClick={() => setMobileOpen(false)}
                className={`rounded-lg bg-navy px-4 py-3 text-center text-sm font-medium text-white hover:bg-navy-deep ${focusRing}`}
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

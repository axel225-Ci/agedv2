import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import {
  Bell,
  Menu,
  X,
  LogOut,
  ExternalLink,
  CheckCheck,
  Repeat,
} from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { Avatar } from '@/components/Avatar';
import { useAuth } from '@/context/AuthContext';
import { useAppData } from '@/context/AppDataContext';
import { UserRole } from '@/types';

export interface SidebarNavItem {
  id: string;
  label: string;
  icon: React.ComponentType<{ className?: string }>;
  badge?: number;
}

interface DashboardLayoutProps {
  roleLabel: string;
  items: SidebarNavItem[];
  activeTab: string;
  onSelectTab: (id: string) => void;
  children: React.ReactNode;
}

export const DashboardLayout: React.FC<DashboardLayoutProps> = ({
  roleLabel,
  items,
  activeTab,
  onSelectTab,
  children,
}) => {
  const { user, loginAsDemoRole, logout } = useAuth();
  const { notifications, markNotificationRead, markAllNotificationsRead } = useAppData();
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [notifOpen, setNotifOpen] = useState(false);
  const navigate = useNavigate();

  const currentRole: UserRole = user?.role || 'parent';
  const roleNotifs = notifications.filter((n) => n.role === currentRole);
  const unreadCount = roleNotifs.filter((n) => !n.read).length;

  const handleSwitchRole = (targetRole: UserRole) => {
    loginAsDemoRole(targetRole);
    setSidebarOpen(false);
    if (targetRole === 'admin') navigate('/espace-admin');
    else if (targetRole === 'repetiteur') navigate('/espace-repetiteur');
    else navigate('/espace-parent');
  };

  const handleLogout = async () => {
    await logout();
    navigate('/');
  };

  const activeItem = items.find((i) => i.id === activeTab);

  return (
    <div className="flex min-h-screen w-full max-w-full overflow-x-clip bg-surface-muted">
      {/* Mobile backdrop */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-40 bg-text-primary/40 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Sidebar */}
      <aside
        className={`fixed inset-y-0 left-0 z-50 flex w-68 flex-col border-r border-border bg-surface transition-transform duration-200 lg:static lg:translate-x-0 no-print ${
          sidebarOpen ? 'translate-x-0 pointer-events-auto visible' : '-translate-x-full pointer-events-none invisible lg:pointer-events-auto lg:visible'
        }`}
      >
        <div className="flex h-16 items-center justify-between border-b border-border px-5">
          <Link to="/accueil" aria-label="Retour au site public AGED" className="aged-focus rounded-md">
            <BrandLogo compact />
          </Link>
          <button
            type="button"
            onClick={() => setSidebarOpen(false)}
            aria-label="Fermer le menu latéral"
            className="aged-focus rounded-lg p-1.5 text-text-secondary hover:bg-surface-muted hover:text-interactive lg:hidden"
          >
            <X className="h-5 w-5" />
          </button>
        </div>

        <div className="border-b border-border/70 px-5 py-3">
          <p className="text-[11px] font-semibold uppercase tracking-wider text-text-muted">
            {roleLabel}
          </p>
          <p className="mt-0.5 truncate text-sm font-semibold text-text-primary">{user?.name}</p>
        </div>

        <nav className="flex-1 space-y-1 overflow-y-auto p-3" aria-label="Menu espace personnel">
          {items.map((item) => {
            const Icon = item.icon;
            const isActive = activeTab === item.id;
            return (
              <button
                key={item.id}
                type="button"
                onClick={() => {
                  onSelectTab(item.id);
                  setSidebarOpen(false);
                }}
                className={`aged-focus flex w-full items-center justify-between rounded-lg px-3.5 py-2.5 text-sm font-medium transition-colors ${
                  isActive
                    ? 'bg-interactive text-white'
                    : 'text-text-secondary hover:bg-interactive-soft hover:text-interactive'
                }`}
              >
                <span className="flex items-center gap-3 truncate">
                  <Icon className="h-4 w-4 shrink-0" aria-hidden="true" />
                  <span className="truncate">{item.label}</span>
                </span>
                {item.badge !== undefined && item.badge > 0 && (
                  <span
                    className={`rounded-md px-1.5 py-0.5 text-[11px] font-semibold tabular-nums ${
                      isActive ? 'bg-white/20 text-white' : 'bg-brand-soft text-brand'
                    }`}
                  >
                    {item.badge}
                  </span>
                )}
              </button>
            );
          })}
        </nav>

        {/* Quick Demo Role Switcher */}
        <div className="border-t border-border p-3">
          <p className="mb-2 flex items-center gap-1.5 px-2 text-[11px] font-semibold text-text-muted">
            <Repeat className="h-3.5 w-3.5 text-interactive" aria-hidden="true" />
            Tester un autre espace démo
          </p>
          <div className="grid grid-cols-3 gap-1 rounded-lg bg-surface-muted p-1">
            {(
              [
                { role: 'parent', label: 'Parent' },
                { role: 'repetiteur', label: 'Prof' },
                { role: 'admin', label: 'Admin' },
              ] as const
            ).map((opt) => (
              <button
                key={opt.role}
                type="button"
                onClick={() => handleSwitchRole(opt.role)}
                className={`aged-focus rounded-md py-1.5 text-xs font-semibold transition-colors ${
                  currentRole === opt.role
                    ? 'bg-surface text-interactive shadow-xs'
                    : 'text-text-secondary hover:text-interactive'
                }`}
              >
                {opt.label}
              </button>
            ))}
          </div>

          <div className="mt-3 flex items-center justify-between gap-2 px-1">
            <Link
              to="/accueil"
              className="aged-focus inline-flex items-center gap-1.5 rounded-sm text-xs font-medium text-interactive hover:underline"
            >
              <ExternalLink className="h-3.5 w-3.5" />
              Site public
            </Link>
            <button
              type="button"
              onClick={handleLogout}
              className="aged-focus inline-flex items-center gap-1.5 rounded-sm text-xs font-medium text-danger hover:underline"
            >
              <LogOut className="h-3.5 w-3.5" />
              Déconnexion
            </button>
          </div>
        </div>
      </aside>

      {/* Main Content Area */}
      <div className="flex min-w-0 flex-1 flex-col">
        <header className="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-border bg-surface px-4 sm:px-6 no-print">
          <div className="flex min-w-0 items-center gap-3">
            <button
              type="button"
              onClick={() => setSidebarOpen(true)}
              aria-label="Ouvrir le menu latéral"
              className="aged-focus inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border text-interactive hover:bg-interactive-soft lg:hidden"
            >
              <Menu className="h-5 w-5" />
            </button>
            <div className="min-w-0">
              <p className="hidden text-xs text-text-muted sm:block">{roleLabel}</p>
              <h1 className="truncate text-base font-semibold text-text-primary sm:text-lg">
                {activeItem?.label || 'Tableau de bord'}
              </h1>
            </div>
          </div>

          <div className="flex shrink-0 items-center gap-3">
            {/* Notifications Bell */}
            <div className="relative">
              <button
                type="button"
                onClick={() => setNotifOpen((prev) => !prev)}
                aria-label="Afficher les notifications"
                className="aged-focus relative inline-flex h-10 w-10 items-center justify-center rounded-lg border border-border bg-surface text-interactive transition-colors hover:border-brand-border hover:bg-interactive-soft"
              >
                <Bell className="h-4.5 w-4.5" />
                {unreadCount > 0 && (
                  <span className="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-interactive px-1 text-[10px] font-bold text-white tabular-nums">
                    {unreadCount}
                  </span>
                )}
              </button>

              {notifOpen && (
                <div className="fixed inset-x-4 top-16 z-40 rounded-xl border border-border bg-surface p-4 shadow-float sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96">
                  <div className="flex items-center justify-between border-b border-border pb-3">
                    <p className="text-sm font-semibold text-text-primary">Notifications</p>
                    <button
                      type="button"
                      onClick={() => markAllNotificationsRead(currentRole)}
                      className="aged-focus inline-flex items-center gap-1 rounded-sm text-xs font-medium text-interactive hover:underline"
                    >
                      <CheckCheck className="h-3.5 w-3.5" />
                      Tout marquer lu
                    </button>
                  </div>
                  <div className="mt-2 max-h-72 space-y-2 overflow-y-auto">
                    {roleNotifs.length === 0 ? (
                      <p className="py-6 text-center text-xs text-text-muted">Aucune notification.</p>
                    ) : (
                      roleNotifs.map((n) => (
                        <button
                          key={n.id}
                          type="button"
                          onClick={() => markNotificationRead(n.id)}
                          className={`aged-focus w-full rounded-lg border p-3 text-left transition-colors ${
                            n.read
                              ? 'border-border bg-surface text-text-secondary'
                              : 'border-brand-border bg-brand-soft text-text-primary'
                          }`}
                        >
                          <div className="flex items-center justify-between gap-2">
                            <p className="text-xs font-semibold text-text-primary">{n.title}</p>
                            <span className="shrink-0 text-[11px] text-text-muted">{n.createdAt}</span>
                          </div>
                          <p className="mt-1 text-xs leading-relaxed text-text-secondary">{n.description}</p>
                        </button>
                      ))
                    )}
                  </div>
                </div>
              )}
            </div>

            {user && (
              <div className="hidden items-center gap-2.5 rounded-lg border border-border bg-surface-muted px-3 py-1.5 sm:flex">
                <Avatar src={user.avatarUrl} name={user.name} size="sm" className="h-7! w-7! rounded-md!" />
                <div className="leading-tight">
                  <p className="max-w-36 truncate text-xs font-semibold text-text-primary">
                    {user.name}
                  </p>
                  <p className="text-[11px] text-text-muted">{user.commune || 'Abidjan'}</p>
                </div>
              </div>
            )}
          </div>
        </header>

        <main className="mx-auto w-full min-w-0 max-w-7xl flex-1 p-3.5 sm:p-6 lg:p-8">{children}</main>
      </div>
    </div>
  );
};

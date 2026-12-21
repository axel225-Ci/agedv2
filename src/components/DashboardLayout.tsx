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
    <div className="flex min-h-screen w-full max-w-full overflow-x-clip bg-[#F8FAFC]">
      {/* Mobile backdrop */}
      {sidebarOpen && (
        <div
          className="fixed inset-0 z-40 bg-[#0F2A5F]/50 lg:hidden"
          onClick={() => setSidebarOpen(false)}
        />
      )}

      {/* Sidebar */}
      <aside
        className={`fixed inset-y-0 left-0 z-50 flex w-68 flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:static lg:translate-x-0 no-print ${
          sidebarOpen ? 'translate-x-0 pointer-events-auto visible' : '-translate-x-full pointer-events-none invisible lg:pointer-events-auto lg:visible'
        }`}
      >
        <div className="flex h-16 items-center justify-between border-b border-slate-200 px-5">
          <Link to="/accueil" aria-label="Retour au site public AGED">
            <BrandLogo compact />
          </Link>
          <button
            type="button"
            onClick={() => setSidebarOpen(false)}
            aria-label="Fermer le menu latéral"
            className="rounded-lg p-1.5 text-slate-500 hover:bg-slate-100 lg:hidden"
          >
            <X className="h-5 w-5" />
          </button>
        </div>

        <div className="border-b border-slate-100 px-5 py-3">
          <p className="text-[11px] font-semibold uppercase tracking-wider text-slate-400">
            {roleLabel}
          </p>
          <p className="mt-0.5 text-sm font-semibold text-[#0F2A5F] truncate">{user?.name}</p>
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
                className={`flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium transition-colors ${
                  isActive
                    ? 'bg-[#0052CC] text-white'
                    : 'text-slate-700 hover:bg-slate-100 hover:text-[#0F2A5F]'
                }`}
              >
                <span className="flex items-center gap-3 truncate">
                  <Icon className="h-4 w-4 shrink-0" aria-hidden="true" />
                  <span className="truncate">{item.label}</span>
                </span>
                {item.badge !== undefined && item.badge > 0 && (
                  <span
                    className={`rounded-md px-1.5 py-0.5 text-[11px] font-bold tabular-nums ${
                      isActive ? 'bg-white/20 text-white' : 'bg-[#FF9800]/15 text-[#F57C00]'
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
        <div className="border-t border-slate-200 p-3">
          <p className="mb-2 flex items-center gap-1.5 px-2 text-[11px] font-semibold text-slate-500">
            <Repeat className="h-3.5 w-3.5 text-[#0052CC]" aria-hidden="true" />
            Tester un autre espace démo
          </p>
          <div className="grid grid-cols-3 gap-1 rounded-lg bg-slate-100 p-1">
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
                className={`rounded-md py-1.5 text-xs font-semibold transition-colors ${
                  currentRole === opt.role
                    ? 'bg-white text-[#0052CC] shadow-xs'
                    : 'text-slate-600 hover:text-[#0F2A5F]'
                }`}
              >
                {opt.label}
              </button>
            ))}
          </div>

          <div className="mt-3 flex items-center justify-between gap-2 px-1">
            <Link
              to="/accueil"
              className="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-[#0052CC]"
            >
              <ExternalLink className="h-3.5 w-3.5" />
              Site public
            </Link>
            <button
              type="button"
              onClick={handleLogout}
              className="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 hover:text-red-700"
            >
              <LogOut className="h-3.5 w-3.5" />
              Déconnexion
            </button>
          </div>
        </div>
      </aside>

      {/* Main Content Area */}
      <div className="flex min-w-0 flex-1 flex-col">
        <header className="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6 no-print">
          <div className="flex items-center gap-3 min-w-0">
            <button
              type="button"
              onClick={() => setSidebarOpen(true)}
              aria-label="Ouvrir le menu latéral"
              className="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 lg:hidden"
            >
              <Menu className="h-5 w-5" />
            </button>
            <div className="min-w-0">
              <p className="text-xs text-slate-500 hidden sm:block">{roleLabel}</p>
              <h1 className="text-base sm:text-lg font-bold text-[#0F2A5F] truncate">
                {activeItem?.label || 'Tableau de bord'}
              </h1>
            </div>
          </div>

          <div className="flex items-center gap-3 shrink-0">
            {/* Notifications Bell */}
            <div className="relative">
              <button
                type="button"
                onClick={() => setNotifOpen((prev) => !prev)}
                aria-label="Afficher les notifications"
                className="relative inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"
              >
                <Bell className="h-4.5 w-4.5" />
                {unreadCount > 0 && (
                  <span className="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-[#FF9800] px-1 text-[10px] font-bold text-white tabular-nums">
                    {unreadCount}
                  </span>
                )}
              </button>

              {notifOpen && (
                <div className="fixed inset-x-4 top-16 sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-96 rounded-2xl border border-slate-200 bg-white p-4 shadow-xl z-40">
                  <div className="flex items-center justify-between border-b border-slate-100 pb-3">
                    <p className="text-sm font-bold text-[#0F2A5F]">Notifications</p>
                    <button
                      type="button"
                      onClick={() => markAllNotificationsRead(currentRole)}
                      className="inline-flex items-center gap-1 text-xs font-medium text-[#0052CC] hover:underline"
                    >
                      <CheckCheck className="h-3.5 w-3.5" />
                      Tout marquer lu
                    </button>
                  </div>
                  <div className="mt-2 max-h-72 space-y-2 overflow-y-auto">
                    {roleNotifs.length === 0 ? (
                      <p className="py-6 text-center text-xs text-slate-500">Aucune notification.</p>
                    ) : (
                      roleNotifs.map((n) => (
                        <button
                          key={n.id}
                          type="button"
                          onClick={() => markNotificationRead(n.id)}
                          className={`w-full rounded-xl border p-3 text-left transition-colors ${
                            n.read
                              ? 'border-slate-100 bg-white text-slate-600'
                              : 'border-blue-100 bg-blue-50/50 text-[#111C2D]'
                          }`}
                        >
                          <div className="flex items-center justify-between gap-2">
                            <p className="text-xs font-semibold text-[#0F2A5F]">{n.title}</p>
                            <span className="text-[11px] text-slate-400 shrink-0">{n.createdAt}</span>
                          </div>
                          <p className="mt-1 text-xs text-slate-600 leading-relaxed">{n.description}</p>
                        </button>
                      ))
                    )}
                  </div>
                </div>
              )}
            </div>

            {user && (
              <div className="hidden sm:flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5">
                <Avatar src={user.avatarUrl} name={user.name} size="sm" className="!h-7 !w-7 !rounded-md" />
                <div className="leading-tight">
                  <p className="text-xs font-semibold text-[#0F2A5F] max-w-[140px] truncate">
                    {user.name}
                  </p>
                  <p className="text-[11px] text-slate-500">{user.commune || 'Abidjan'}</p>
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

import React, { createContext, useCallback, useContext, useState } from 'react';
import { User, UserRole } from '@/types';
import { DEMO_USERS } from '@/data/mockData';
import { agedApi } from '@/services/api';

interface AuthContextValue {
  user: User | null;
  loading: boolean;
  login: (identifier: string, password: string) => Promise<User>;
  loginAsDemoRole: (role: UserRole) => User;
  registerParent: (payload: {
    firstName: string;
    lastName: string;
    email: string;
    phone: string;
    commune: string;
    quartier: string;
    password: string;
  }) => Promise<User>;
  updateCurrentUser: (patch: Partial<User>) => void;
  logout: () => Promise<void>;
}

const STORAGE_KEY = 'aged_demo_user';

const AuthContext = createContext<AuthContextValue | null>(null);

function loadStoredUser(): User | null {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    return raw ? (JSON.parse(raw) as User) : null;
  } catch {
    return null;
  }
}

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(() => loadStoredUser());
  const [loading, setLoading] = useState(false);

  const persistUser = useCallback((next: User | null) => {
    setUser(next);
    if (next) {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
    } else {
      localStorage.removeItem(STORAGE_KEY);
    }
  }, []);

  const login = useCallback(
    async (identifier: string, password: string): Promise<User> => {
      setLoading(true);
      try {
        const res = await agedApi.login(identifier, password);
        persistUser(res.user);
        return res.user;
      } finally {
        setLoading(false);
      }
    },
    [persistUser]
  );

  const loginAsDemoRole = useCallback(
    (role: UserRole): User => {
      const demo = DEMO_USERS[role];
      agedApi.setToken(`demo-sanctum-${role}-${Date.now()}`);
      persistUser(demo);
      return demo;
    },
    [persistUser]
  );

  const registerParent = useCallback(
    async (payload: {
      firstName: string;
      lastName: string;
      email: string;
      phone: string;
      commune: string;
      quartier: string;
      password: string;
    }): Promise<User> => {
      setLoading(true);
      try {
        const res = await agedApi.register({ ...payload, role: 'parent' });
        persistUser(res.user);
        return res.user;
      } finally {
        setLoading(false);
      }
    },
    [persistUser]
  );

  const updateCurrentUser = useCallback(
    (patch: Partial<User>) => {
      setUser((prev) => {
        if (!prev) return prev;
        const updated = { ...prev, ...patch };
        localStorage.setItem(STORAGE_KEY, JSON.stringify(updated));
        return updated;
      });
    },
    []
  );

  const logout = useCallback(async () => {
    await agedApi.logout();
    persistUser(null);
  }, [persistUser]);

  return (
    <AuthContext.Provider
      value={{
        user,
        loading,
        login,
        loginAsDemoRole,
        registerParent,
        updateCurrentUser,
        logout,
      }}
    >
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth(): AuthContextValue {
  const ctx = useContext(AuthContext);
  if (!ctx) {
    throw new Error('useAuth doit être utilisé dans AuthProvider');
  }
  return ctx;
}

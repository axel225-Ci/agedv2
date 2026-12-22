import React, { useEffect } from 'react';
import { BrowserRouter, Navigate, Outlet, Route, Routes, useLocation } from 'react-router-dom';
import { MotionConfig } from 'framer-motion';
import { Agentation } from 'agentation';
import { AuthProvider, useAuth } from '@/context/AuthContext';
import { AppDataProvider } from '@/context/AppDataContext';
import { Navbar } from '@/components/Navbar';
import { Footer } from '@/components/Footer';
import { ToastContainer } from '@/components/ToastContainer';
import { PageTransition } from '@/components/MotionPrimitives';

import { HomePage } from '@/pages/public/HomePage';
import { WelcomeGatePage } from '@/pages/public/WelcomeGatePage';
import { AboutPage } from '@/pages/public/AboutPage';
import { ServicesPage } from '@/pages/public/ServicesPage';
import { PricingPage } from '@/pages/public/PricingPage';
import { FaqPage } from '@/pages/public/FaqPage';
import { BlogPage } from '@/pages/public/BlogPage';
import { ContactPage } from '@/pages/public/ContactPage';

import { LoginPage } from '@/pages/auth/LoginPage';
import { RegisterPage } from '@/pages/auth/RegisterPage';
import { RoleSelectionPage } from '@/pages/auth/RoleSelectionPage';

import { TutorsPage } from '@/pages/tutors/TutorsPage';
import { TutorDetailPage } from '@/pages/tutors/TutorDetailPage';

import { ParentDashboard } from '@/pages/dashboard/ParentDashboard';
import { TutorDashboard } from '@/pages/dashboard/TutorDashboard';
import { AdminDashboard } from '@/pages/dashboard/AdminDashboard';
import { UserRole } from '@/types';

function ScrollToTop() {
  const { pathname } = useLocation();
  useEffect(() => {
    window.scrollTo({ top: 0, behavior: 'auto' });
  }, [pathname]);
  return null;
}

function PublicLayout() {
  const { pathname } = useLocation();
  return (
    <div className="flex min-h-screen w-full max-w-full flex-col overflow-x-clip bg-canvas">
      <Navbar />
      <main className="flex-1">
        <PageTransition key={pathname}>
          <Outlet />
        </PageTransition>
      </main>
      <Footer />
    </div>
  );
}

function RoleProtectedRoute({
  allowedRole,
  children,
}: {
  allowedRole: UserRole;
  children: React.ReactNode;
}) {
  const { user, loading } = useAuth();
  if (loading) return null;
  if (!user) return <Navigate to="/connexion" replace />;
  if (user.role !== allowedRole) {
    const dest =
      user.role === 'admin'
        ? '/espace-admin'
        : user.role === 'repetiteur'
        ? '/espace-repetiteur'
        : '/espace-parent';
    return <Navigate to={dest} replace />;
  }
  return <>{children}</>;
}

function DashboardRedirect() {
  const { user } = useAuth();
  if (!user) return <Navigate to="/connexion" replace />;
  if (user.role === 'admin') return <Navigate to="/espace-admin" replace />;
  if (user.role === 'repetiteur') return <Navigate to="/espace-repetiteur" replace />;
  return <Navigate to="/espace-parent" replace />;
}

export default function App() {
  return (
    <MotionConfig reducedMotion="user">
      <AuthProvider>
        <AppDataProvider>
          <BrowserRouter>
            <ScrollToTop />
            <Routes>
              {/* Entry Role Gate before visitor page */}
              <Route path="/" element={<WelcomeGatePage />} />

              {/* Public Site & Marketplace */}
              <Route element={<PublicLayout />}>
                <Route path="/accueil" element={<HomePage />} />
                <Route path="/a-propos" element={<AboutPage />} />
                <Route path="/services" element={<ServicesPage />} />
                <Route path="/repetiteurs" element={<TutorsPage />} />
                <Route path="/repetiteurs/:id" element={<TutorDetailPage />} />
                <Route path="/tarifs" element={<PricingPage />} />
                <Route path="/faq" element={<FaqPage />} />
                <Route path="/blog" element={<BlogPage />} />
                <Route path="/contact" element={<ContactPage />} />
                <Route path="/connexion" element={<LoginPage />} />
                <Route path="/inscription" element={<RegisterPage />} />
                <Route path="/choisir-profil" element={<RoleSelectionPage />} />
                <Route path="/commencer" element={<Navigate to="/choisir-profil" replace />} />
                {/* Friendly aliases */}
                <Route path="/tutors" element={<Navigate to="/repetiteurs" replace />} />
                <Route path="/login" element={<Navigate to="/connexion" replace />} />
                <Route path="/register" element={<Navigate to="/inscription" replace />} />
              </Route>

            {/* Role Dashboards */}
            <Route path="/dashboard" element={<DashboardRedirect />} />
            <Route
              path="/espace-parent"
              element={
                <RoleProtectedRoute allowedRole="parent">
                  <ParentDashboard />
                </RoleProtectedRoute>
              }
            />
            <Route
              path="/espace-repetiteur"
              element={
                <RoleProtectedRoute allowedRole="repetiteur">
                  <TutorDashboard />
                </RoleProtectedRoute>
              }
            />
            <Route
              path="/espace-admin"
              element={
                <RoleProtectedRoute allowedRole="admin">
                  <AdminDashboard />
                </RoleProtectedRoute>
              }
            />

            {/* Fallback */}
            <Route path="*" element={<Navigate to="/" replace />} />
          </Routes>
          <ToastContainer />
          {typeof window !== 'undefined' &&
            !window.location.hostname.includes('ngrok') && <Agentation />}
          </BrowserRouter>
        </AppDataProvider>
      </AuthProvider>
    </MotionConfig>
  );
}

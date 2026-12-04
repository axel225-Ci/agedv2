import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { Agentation } from 'agentation';
import { AuthProvider, useAuth } from '@/context/AuthContext';
import { Navbar } from '@/components/Navbar';
import { HomePage } from '@/pages/HomePage';
import { TutorsPage } from '@/pages/TutorsPage';
import { LoginPage } from '@/pages/LoginPage';
import { RegisterPage } from '@/pages/RegisterPage';
import { DashboardPage } from '@/pages/DashboardPage';

function ProtectedRoute({ children }: { children: React.ReactNode }) {
  const { user, loading } = useAuth();
  if (loading) return null;
  return user ? <>{children}</> : <Navigate to="/login" replace />;
}

export default function App() {
  return (
    <AuthProvider>
      <BrowserRouter>
        <div className="flex min-h-screen flex-col">
          <Navbar />
          <main className="flex-1">
            <Routes>
              <Route path="/" element={<HomePage />} />
              <Route path="/tutors" element={<TutorsPage />} />
              <Route path="/login" element={<LoginPage />} />
              <Route path="/register" element={<RegisterPage />} />
              <Route
                path="/dashboard"
                element={
                  <ProtectedRoute>
                    <DashboardPage />
                  </ProtectedRoute>
                }
              />
            </Routes>
          </main>
          <footer className="border-t border-slate-200/80 bg-white py-6 text-center text-xs text-ink-muted">
            © {new Date().getFullYear()} AGED v2 — Excellence Académique à Domicile (Côte d’Ivoire)
          </footer>
          {import.meta.env.DEV &&
            typeof window !== 'undefined' &&
            !window.location.hostname.includes('ngrok') && <Agentation />}
        </div>
      </BrowserRouter>
    </AuthProvider>
  );
}

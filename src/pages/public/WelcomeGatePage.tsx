import React from 'react';
import { useNavigate } from 'react-router-dom';
import { motion } from 'framer-motion';
import { ArrowRight, GraduationCap, Users } from 'lucide-react';
import { BrandLogo } from '@/components/BrandLogo';
import { FloatingAmbientOrbs } from '@/components/MotionPrimitives';

export const WelcomeGatePage: React.FC = () => {
  const navigate = useNavigate();

  return (
    <div className="relative flex min-h-screen w-full max-w-full flex-col justify-between overflow-x-clip bg-gradient-to-b from-[#EEF4FF]/80 via-[#F8FAFC] to-white px-4 py-8 sm:px-6 sm:py-12">
      <FloatingAmbientOrbs />

      {/* Top Brand Header */}
      <motion.header
        initial={{ opacity: 0, y: -14 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.45, ease: [0.22, 1, 0.36, 1] }}
        className="relative z-10 flex justify-center"
      >
        <BrandLogo />
      </motion.header>

      {/* Main Choice Area */}
      <main className="relative z-10 mx-auto my-auto flex w-full max-w-4xl flex-col items-center py-10">
        <motion.div
          initial={{ opacity: 0, y: 18 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.5, delay: 0.08, ease: [0.22, 1, 0.36, 1] }}
          className="max-w-2xl text-center"
        >
          <h1 className="text-balance font-['Poppins'] text-3xl font-extrabold tracking-tight text-[#0F2A5F] sm:text-4xl lg:text-5xl">
            Bienvenue sur AGED
          </h1>
          <p className="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
            Qui êtes-vous ? Sélectionnez votre profil pour accéder directement à votre espace.
          </p>
        </motion.div>

        <div className="mt-10 grid w-full gap-6 md:grid-cols-2">
          {/* Parent Card -> Visitor Page */}
          <motion.button
            type="button"
            onClick={() => navigate('/accueil')}
            initial={{ opacity: 0, y: 26 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.52, delay: 0.16, ease: [0.22, 1, 0.36, 1] }}
            whileHover={{ y: -6, scale: 1.01 }}
            whileTap={{ scale: 0.985 }}
            className="group relative flex min-w-0 flex-col justify-between rounded-3xl border-2 border-slate-200 bg-white p-6 text-left shadow-sm transition-all duration-200 hover:border-[#0052CC] hover:shadow-[0_18px_40px_rgba(0,82,204,0.14)] sm:p-8"
          >
            <div>
              <div className="flex items-center justify-between gap-4">
                <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#0052CC] text-white shadow-sm transition-transform duration-200 group-hover:scale-105 group-hover:-rotate-3">
                  <Users className="h-7 w-7" aria-hidden="true" />
                </div>
                <span className="rounded-full bg-[#EEF4FF] px-3 py-1 text-xs font-bold text-[#0052CC]">
                  Familles & Élèves
                </span>
              </div>

              <h2 className="mt-6 font-['Poppins'] text-2xl font-extrabold text-[#0F2A5F]">
                Je suis Parent
              </h2>
              <p className="mt-2.5 text-sm leading-relaxed text-slate-600">
                Découvrez nos programmes scolaires, parcourez nos répétiteurs certifiés à Abidjan et
                réservez un accompagnement sur mesure pour votre enfant.
              </p>
            </div>

            <div className="mt-8 flex items-center justify-between border-t border-slate-100 pt-5">
              <span className="text-sm font-bold text-[#0052CC]">
                Accéder à la page visiteur
              </span>
              <span className="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#EEF4FF] text-[#0052CC] transition-all duration-200 group-hover:translate-x-1 group-hover:bg-[#0052CC] group-hover:text-white">
                <ArrowRight className="h-5 w-5" aria-hidden="true" />
              </span>
            </div>
          </motion.button>

          {/* Teacher Card -> Teacher Login */}
          <motion.button
            type="button"
            onClick={() => navigate('/connexion?role=repetiteur')}
            initial={{ opacity: 0, y: 26 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.52, delay: 0.24, ease: [0.22, 1, 0.36, 1] }}
            whileHover={{ y: -6, scale: 1.01 }}
            whileTap={{ scale: 0.985 }}
            className="group relative flex min-w-0 flex-col justify-between rounded-3xl border-2 border-slate-200 bg-white p-6 text-left shadow-sm transition-all duration-200 hover:border-[#FF9800] hover:shadow-[0_18px_40px_rgba(255,152,0,0.16)] sm:p-8"
          >
            <div>
              <div className="flex items-center justify-between gap-4">
                <div className="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FF9800] text-white shadow-sm transition-transform duration-200 group-hover:scale-105 group-hover:rotate-3">
                  <GraduationCap className="h-7 w-7" aria-hidden="true" />
                </div>
                <span className="rounded-full bg-[#FFF7ED] px-3 py-1 text-xs font-bold text-[#C2410C]">
                  Corps Enseignant
                </span>
              </div>

              <h2 className="mt-6 font-['Poppins'] text-2xl font-extrabold text-[#0F2A5F]">
                Je suis Enseignant
              </h2>
              <p className="mt-2.5 text-sm leading-relaxed text-slate-600">
                Connectez-vous directement à votre espace répétiteur pour consulter votre planning,
                suivre vos élèves, déclarer vos séances et suivre vos revenus.
              </p>
            </div>

            <div className="mt-8 flex items-center justify-between border-t border-slate-100 pt-5">
              <span className="text-sm font-bold text-[#C2410C]">
                Connexion Espace Enseignant
              </span>
              <span className="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#FFF7ED] text-[#FF9800] transition-all duration-200 group-hover:translate-x-1 group-hover:bg-[#FF9800] group-hover:text-white">
                <ArrowRight className="h-5 w-5" aria-hidden="true" />
              </span>
            </div>
          </motion.button>
        </div>
      </main>

      {/* Minimal Footer */}
      <motion.footer
        initial={{ opacity: 0 }}
        animate={{ opacity: 1 }}
        transition={{ duration: 0.5, delay: 0.35 }}
        className="relative z-10 text-center text-xs text-slate-500"
      >
        © {new Date().getFullYear()} AGED — Excellence Académique à Domicile · Côte d’Ivoire
      </motion.footer>
    </div>
  );
};

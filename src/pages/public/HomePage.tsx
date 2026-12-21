import React, { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { AnimatePresence, motion } from 'framer-motion';
import {
  Search,
  ShieldCheck,
  Lock,
  GraduationCap,
  Clock,
  ArrowRight,
  Star,
  ChevronDown,
  Phone,
  MessageCircle,
  CheckCircle2,
  Sparkles,
} from 'lucide-react';
import heroBrandImg from '@/assets/images/hero-aged-brand.jpg';
import {
  COMMUNES_ABIDJAN,
  MATIERES_LISTE,
  NIVEAUX_SCOLAIRES,
  SERVICES_AGED,
} from '@/constants';
import { useAppData } from '@/context/AppDataContext';
import { TeacherProfile } from '@/types';
import { TutorCard } from '@/components/TutorCard';
import { BookingModal } from '@/components/BookingModal';
import {
  AnimatedCounter,
  FadeInView,
  FloatingAmbientOrbs,
  StaggerContainer,
  StaggerItem,
} from '@/components/MotionPrimitives';

export const HomePage: React.FC = () => {
  const { tutors, testimonials, faqs, siteSettings } = useAppData();
  const navigate = useNavigate();

  const [subject, setSubject] = useState('');
  const [commune, setCommune] = useState('');
  const [level, setLevel] = useState('');
  const [openFaqId, setOpenFaqId] = useState<number | null>(faqs[0]?.id ?? null);
  const [bookingTutor, setBookingTutor] = useState<TeacherProfile | null>(null);

  const recommendedTutors = tutors
    .filter((t) => t.validationStatus === 'validated')
    .slice(0, 3);

  const handleQuickSearch = (e: React.FormEvent) => {
    e.preventDefault();
    const params = new URLSearchParams();
    if (subject) params.set('subject', subject);
    if (commune) params.set('commune', commune);
    if (level) params.set('level', level);
    navigate(`/repetiteurs${params.toString() ? `?${params.toString()}` : ''}`);
  };

  return (
    <div className="bg-[#F8FAFC]">
      {/* Hero Section */}
      <section className="relative overflow-hidden border-b border-slate-200 bg-white">
        <FloatingAmbientOrbs />
        <div className="relative z-10 mx-auto max-w-7xl px-4 pb-14 pt-10 sm:px-6 lg:px-8 lg:pb-16 lg:pt-14">
          <div className="grid items-stretch gap-10 lg:grid-cols-12">
            <motion.div
              initial={{ opacity: 0, y: 20 }}
              animate={{ opacity: 1, y: 0 }}
              transition={{ duration: 0.55, ease: [0.22, 1, 0.36, 1] }}
              className="flex min-w-0 flex-col justify-center lg:col-span-6"
            >
              <p className="inline-flex w-fit items-center gap-2 rounded-full border border-[#0052CC]/15 bg-[#EEF4FF] px-3.5 py-1 text-xs font-semibold text-[#0052CC]">
                <span className="h-2 w-2 rounded-full bg-[#16A34A] animate-pulse" />
                Soutien scolaire encadré · Abidjan & Côte d’Ivoire
              </p>
              <h1 className="mt-4 text-balance font-['Poppins'] text-3xl font-extrabold leading-[1.15] tracking-tight text-[#0F2A5F] sm:text-5xl">
                L’excellence académique à domicile, encadrée de bout en bout.
              </h1>
              <p className="mt-5 max-w-xl text-base leading-relaxed text-slate-600">
                AGED met en relation les familles ivoiriennes avec des répétiteurs vérifiés
                (CV, diplômes et CNI contrôlés), avec suivi pédagogique continu et paiements
                centralisés par Wave, Orange Money et MTN MoMo.
              </p>

              <div className="mt-7 flex flex-wrap items-center gap-3">
                <motion.div whileHover={{ scale: 1.02 }} whileTap={{ scale: 0.98 }} className="w-full sm:w-auto">
                  <Link
                    to="/repetiteurs"
                    className="inline-flex w-full justify-center sm:w-auto items-center gap-2 rounded-xl bg-[#0052CC] px-6 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-[#0042A6] transition-colors whitespace-nowrap"
                  >
                    Trouver un répétiteur
                    <ArrowRight className="h-4 w-4" aria-hidden="true" />
                  </Link>
                </motion.div>
                <motion.div whileHover={{ scale: 1.02 }} whileTap={{ scale: 0.98 }} className="w-full sm:w-auto">
                  <Link
                    to="/choisir-profil"
                    className="inline-flex w-full justify-center sm:w-auto items-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-semibold text-[#0F2A5F] hover:border-[#FF9800] hover:bg-amber-50/50 transition-colors whitespace-nowrap"
                  >
                    <Sparkles className="h-4 w-4 text-[#FF9800]" aria-hidden="true" />
                    Parent ou Enseignant ?
                  </Link>
                </motion.div>
              </div>

              <div className="mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-slate-600">
                <span className="inline-flex items-center gap-1.5">
                  <ShieldCheck className="h-4 w-4 text-[#0052CC]" aria-hidden="true" />
                  Identité & diplômes vérifiés
                </span>
                <span className="inline-flex items-center gap-1.5">
                  <Lock className="h-4 w-4 text-[#16A34A]" aria-hidden="true" />
                  Paiement 100 % centralisé AGED
                </span>
                <span className="inline-flex items-center gap-1.5">
                  <CheckCircle2 className="h-4 w-4 text-[#FF9800]" aria-hidden="true" />
                  Remplacement garanti sous 48h
                </span>
              </div>
            </motion.div>

            <motion.div
              initial={{ opacity: 0, y: 24, scale: 0.98 }}
              animate={{ opacity: 1, y: 0, scale: 1 }}
              transition={{ duration: 0.65, delay: 0.12, ease: [0.22, 1, 0.36, 1] }}
              whileHover={{ y: -4 }}
              className="min-w-0 lg:col-span-6"
            >
              <div className="relative flex h-full min-h-[340px] flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-shadow duration-300 hover:shadow-[0_18px_40px_rgba(15,42,95,0.10)]">
                <span className="absolute right-4 top-4 inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700">
                  <span className="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse" />
                  Abidjan · 12 communes actives
                </span>
                <div className="flex flex-1 items-center justify-center p-8 sm:p-10">
                  <img
                    src={heroBrandImg}
                    alt="Emblème officiel AGED — Excellence Académique à Domicile"
                    className="max-h-[260px] w-auto object-contain animate-float-slow"
                  />
                </div>
                <div className="bg-[#0F2A5F] px-6 py-4 text-white">
                  <p className="text-sm font-semibold">
                    Préparation CEPE · BEPC · BAC A, C, D à Abidjan
                  </p>
                  <p className="mt-1 text-xs text-blue-100">
                    Cours à domicile dans 12 communes ou en ligne · Factures et reçus officiels
                  </p>
                </div>
              </div>
            </motion.div>
          </div>

          {/* Quick Search Bar */}
          <FadeInView delay={0.18}>
            <form
              onSubmit={handleQuickSearch}
              className="mt-10 grid gap-3 rounded-2xl border border-slate-200 bg-[#F8FAFC] p-4 shadow-xs md:grid-cols-4"
            >
            <div>
              <label htmlFor="hero-subject" className="block text-xs font-semibold text-slate-600">
                Matière
              </label>
              <select
                id="hero-subject"
                value={subject}
                onChange={(e) => setSubject(e.target.value)}
                className="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-[#111C2D]"
              >
                <option value="">Toutes les matières</option>
                {MATIERES_LISTE.map((m) => (
                  <option key={m} value={m}>
                    {m}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label htmlFor="hero-commune" className="block text-xs font-semibold text-slate-600">
                Commune
              </label>
              <select
                id="hero-commune"
                value={commune}
                onChange={(e) => setCommune(e.target.value)}
                className="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-[#111C2D]"
              >
                <option value="">Toutes les communes</option>
                {COMMUNES_ABIDJAN.map((c) => (
                  <option key={c} value={c}>
                    {c}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label htmlFor="hero-level" className="block text-xs font-semibold text-slate-600">
                Niveau scolaire
              </label>
              <select
                id="hero-level"
                value={level}
                onChange={(e) => setLevel(e.target.value)}
                className="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-[#111C2D]"
              >
                <option value="">Tous les niveaux</option>
                {NIVEAUX_SCOLAIRES.map((n) => (
                  <option key={n} value={n}>
                    {n}
                  </option>
                ))}
              </select>
            </div>

            <div className="flex items-end">
              <button
                type="submit"
                className="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#FF9800] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#F57C00] transition-colors h-[42px]"
              >
                <Search className="h-4 w-4" aria-hidden="true" />
                Rechercher
              </button>
            </div>
            </form>
          </FadeInView>

          {/* Full-width Key Metrics Row */}
          <StaggerContainer className="mt-10 grid grid-cols-2 gap-6 border-t border-slate-200 pt-8 lg:grid-cols-4">
            {[
              { target: 1480, suffix: '+', decimals: 0, label: 'Élèves accompagnés depuis 2023' },
              { target: 240, suffix: '+', decimals: 0, label: 'Répétiteurs vérifiés (CNI & diplômes)' },
              { target: 96.4, suffix: ' %', decimals: 1, label: 'Taux de satisfaction familles' },
              { target: 12, suffix: ' communes', decimals: 0, label: 'Couvertes dans le Grand Abidjan' },
            ].map((stat) => (
              <StaggerItem key={stat.label}>
                <p className="font-['Poppins'] text-2xl font-extrabold text-[#0F2A5F] sm:text-3xl tabular-nums">
                  <AnimatedCounter
                    target={stat.target}
                    suffix={stat.suffix}
                    decimals={stat.decimals}
                  />
                </p>
                <p className="mt-1 text-xs leading-relaxed text-slate-600">{stat.label}</p>
              </StaggerItem>
            ))}
          </StaggerContainer>
        </div>
      </section>

      {/* Why Choose AGED */}
      <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <FadeInView className="max-w-2xl">
          <p className="text-xs font-semibold text-[#0052CC]">Pourquoi choisir AGED</p>
          <h2 className="mt-2 text-balance font-['Poppins'] text-2xl font-bold text-[#0F2A5F] sm:text-3xl">
            Une organisation structurée qui remplace l’informel
          </h2>
          <p className="mt-3 text-sm leading-relaxed text-slate-600">
            Fini les recherches incertaines par WhatsApp et les règlements sans garantie. AGED
            encadre chaque étape pour protéger les familles comme les enseignants.
          </p>
        </FadeInView>

        <StaggerContainer className="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
          {[
            {
              icon: ShieldCheck,
              title: 'Vérification CNI & Diplômes',
              text: 'Chaque répétiteur dépose son CV, ses diplômes académiques et sa CNI avant validation officielle par la direction pédagogique.',
            },
            {
              icon: Lock,
              title: 'Paiement centralisé sécurisé',
              text: 'Tous les règlements se font auprès d’AGED via Wave, Orange Money ou MTN MoMo. Jamais de paiement direct au répétiteur.',
            },
            {
              icon: GraduationCap,
              title: 'Suivi pédagogique réel',
              text: 'Déclaration des séances effectuées, évaluations sur 4 critères et suivi des progrès trimestriels depuis votre espace parent.',
            },
            {
              icon: Clock,
              title: 'Ponctualité & médiation',
              text: 'Messagerie encadrée avec AGED et module officiel de réclamations (retard, absence) traité sous 24 heures.',
            },
          ].map((item) => {
            const Icon = item.icon;
            return (
              <StaggerItem key={item.title} className="min-w-0">
                <div className="h-full rounded-2xl border border-slate-200 bg-white p-6 transition-all duration-200 hover:-translate-y-1 hover:border-[#0052CC]/30 hover:shadow-md">
                  <div className="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-[#0052CC]">
                    <Icon className="h-5 w-5" aria-hidden="true" />
                  </div>
                  <h3 className="mt-4 text-base font-bold text-[#0F2A5F]">{item.title}</h3>
                  <p className="mt-2 text-sm leading-relaxed text-slate-600">{item.text}</p>
                </div>
              </StaggerItem>
            );
          })}
        </StaggerContainer>
      </section>

      {/* How It Works */}
      <section className="border-y border-slate-200 bg-white py-16">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <FadeInView className="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div className="max-w-xl">
              <p className="text-xs font-semibold text-[#0052CC]">Comment ça fonctionne</p>
              <h2 className="mt-2 font-['Poppins'] text-2xl font-bold text-[#0F2A5F] sm:text-3xl">
                Démarrez les cours en 4 étapes simples
              </h2>
            </div>
            <Link
              to="/repetiteurs"
              className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0052CC] hover:underline"
            >
              Explorer les répétiteurs disponibles
              <ArrowRight className="h-4 w-4" />
            </Link>
          </FadeInView>

          <StaggerContainer className="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            {[
              {
                step: '01',
                title: 'Choisissez le profil adapté',
                desc: 'Filtrez par matière, niveau scolaire (CP1 à Terminale), commune d’Abidjan, disponibilités et budget en FCFA.',
              },
              {
                step: '02',
                title: 'Configurez votre planning',
                desc: 'Sélectionnez votre enfant, le nombre d’heures, la fréquence et la date de début des cours à domicile ou en ligne.',
              },
              {
                step: '03',
                title: 'Réglez en sécurité via AGED',
                desc: 'Payez en un clic par Wave, Orange Money ou MTN MoMo auprès d’AGED et téléchargez immédiatement votre reçu.',
              },
              {
                step: '04',
                title: 'Suivez les progrès',
                desc: 'Consultez le calendrier des séances, notez le répétiteur et échangez à tout moment avec votre conseiller AGED.',
              },
            ].map((item) => (
              <StaggerItem key={item.step} className="min-w-0">
                <div className="h-full rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                  <span className="font-['Poppins'] text-2xl font-extrabold text-[#FF9800] tabular-nums">
                    {item.step}.
                  </span>
                  <h3 className="mt-3 text-base font-bold text-[#0F2A5F]">{item.title}</h3>
                  <p className="mt-2 text-sm leading-relaxed text-slate-600">{item.desc}</p>
                </div>
              </StaggerItem>
            ))}
          </StaggerContainer>
        </div>
      </section>

      {/* Recommended Tutors */}
      <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <FadeInView className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <p className="text-xs font-semibold text-[#0052CC]">Répétiteurs certifiés</p>
            <h2 className="mt-2 font-['Poppins'] text-2xl font-bold text-[#0F2A5F] sm:text-3xl">
              Profils recommandés à Abidjan
            </h2>
          </div>
          <Link
            to="/repetiteurs"
            className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0052CC] hover:underline whitespace-nowrap"
          >
            Voir tout le catalogue ({tutors.filter((t) => t.validationStatus === 'validated').length})
            <ArrowRight className="h-4 w-4" />
          </Link>
        </FadeInView>

        <StaggerContainer className="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
          {recommendedTutors.map((tutor) => (
            <StaggerItem key={tutor.id} className="min-w-0">
              <TutorCard tutor={tutor} onBook={(t) => setBookingTutor(t)} />
            </StaggerItem>
          ))}
        </StaggerContainer>
      </section>

      {/* Services Overview */}
      <section className="border-y border-slate-200 bg-white py-16">
        <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <FadeInView className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div className="max-w-xl">
              <p className="text-xs font-semibold text-[#0052CC]">Nos programmes</p>
              <h2 className="mt-2 font-['Poppins'] text-2xl font-bold text-[#0F2A5F] sm:text-3xl">
                Du CP1 jusqu’aux séries scientifiques et littéraires du BAC
              </h2>
            </div>
            <Link
              to="/services"
              className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0052CC] hover:underline"
            >
              Découvrir tous nos services
              <ArrowRight className="h-4 w-4" />
            </Link>
          </FadeInView>

          <StaggerContainer className="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-4">
            {SERVICES_AGED.slice(0, 4).map((svc) => (
              <StaggerItem key={svc.id} className="min-w-0">
                <div className="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-[#F8FAFC] p-5 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                  <div>
                    <p className="text-xs font-medium text-slate-500">
                      {svc.level} · <span className="text-[#0052CC] font-semibold">{svc.rate}</span>
                    </p>
                    <h3 className="mt-2 text-base font-bold text-[#0F2A5F]">{svc.title}</h3>
                    <p className="mt-2 text-sm leading-relaxed text-slate-600">{svc.summary}</p>
                  </div>
                  <Link
                    to="/services"
                    className="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-[#0052CC] hover:underline"
                  >
                    En savoir plus
                    <ArrowRight className="h-3.5 w-3.5" />
                  </Link>
                </div>
              </StaggerItem>
            ))}
          </StaggerContainer>
        </div>
      </section>

      {/* Verified Testimonials */}
      <section className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <FadeInView className="max-w-xl">
          <p className="text-xs font-semibold text-[#0052CC]">Témoignages vérifiés</p>
          <h2 className="mt-2 font-['Poppins'] text-2xl font-bold text-[#0F2A5F] sm:text-3xl">
            La parole aux parents d’Abidjan
          </h2>
        </FadeInView>

        <StaggerContainer className="mt-8 grid gap-6 md:grid-cols-3">
          {testimonials.slice(0, 3).map((item) => (
            <StaggerItem key={item.id} className="min-w-0">
              <blockquote className="flex h-full flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                <div>
                  <div className="flex items-center justify-between">
                    <div className="flex items-center gap-0.5 text-[#FF9800]" aria-label={`Note ${item.rating} sur 5`}>
                      {Array.from({ length: item.rating }).map((_, idx) => (
                        <Star key={idx} className="h-4 w-4 fill-current" aria-hidden="true" />
                      ))}
                    </div>
                    <span className="text-xs font-semibold text-[#16A34A]">{item.studentOutcome}</span>
                  </div>
                  <p className="mt-4 text-sm leading-relaxed text-slate-700">« {item.quote} »</p>
                </div>

                <footer className="mt-5 border-t border-slate-100 pt-4">
                  <p className="text-sm font-bold text-[#0F2A5F]">{item.parentName}</p>
                  <p className="text-xs text-slate-500">
                    {item.role} · {item.commune}
                  </p>
                </footer>
              </blockquote>
            </StaggerItem>
          ))}
        </StaggerContainer>
      </section>

      {/* Interactive FAQ Accordion */}
      <section className="border-t border-slate-200 bg-white py-16">
        <div className="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
          <FadeInView className="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
              <p className="text-xs font-semibold text-[#0052CC]">Questions fréquentes</p>
              <h2 className="mt-1 font-['Poppins'] text-2xl font-bold text-[#0F2A5F]">
                Tout savoir sur le fonctionnement d’AGED
              </h2>
            </div>
            <Link to="/faq" className="text-sm font-semibold text-[#0052CC] hover:underline">
              Voir toutes les questions
            </Link>
          </FadeInView>

          <div className="mt-8 divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white">
            {faqs.slice(0, 5).map((item) => {
              const isOpen = openFaqId === item.id;
              return (
                <div key={item.id} className="overflow-hidden">
                  <button
                    type="button"
                    onClick={() => setOpenFaqId(isOpen ? null : item.id)}
                    aria-expanded={isOpen}
                    className="flex w-full items-center justify-between gap-4 px-6 py-4 text-left hover:bg-slate-50/80 transition-colors"
                  >
                    <span className="text-sm font-semibold text-[#0F2A5F]">{item.question}</span>
                    <ChevronDown
                      className={`h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 ${
                        isOpen ? 'rotate-180 text-[#0052CC]' : ''
                      }`}
                    />
                  </button>
                  <AnimatePresence initial={false}>
                    {isOpen && (
                      <motion.div
                        initial={{ height: 0, opacity: 0 }}
                        animate={{ height: 'auto', opacity: 1 }}
                        exit={{ height: 0, opacity: 0 }}
                        transition={{ duration: 0.24, ease: [0.22, 1, 0.36, 1] }}
                        className="overflow-hidden"
                      >
                        <div className="px-6 pb-5 text-sm leading-relaxed text-slate-600">
                          {item.answer}
                        </div>
                      </motion.div>
                    )}
                  </AnimatePresence>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* Quick Contact CTA Band */}
      <FadeInView className="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div className="flex flex-col justify-between gap-6 rounded-2xl bg-[#0F2A5F] p-8 text-white lg:flex-row lg:items-center lg:p-10">
          <div className="max-w-2xl">
            <h2 className="font-['Poppins'] text-2xl font-bold text-balance">
              Besoin d’un conseil pédagogique pour choisir le bon répétiteur ?
            </h2>
            <p className="mt-2 text-sm text-blue-100/85">
              Notre équipe basée à Cocody Deux-Plateaux vous accompagne du lundi au samedi pour
              établir un bilan gratuit adapté à la classe de votre enfant.
            </p>
          </div>

          <div className="flex flex-wrap items-center gap-3 shrink-0">
            <motion.a
              whileHover={{ scale: 1.03 }}
              whileTap={{ scale: 0.97 }}
              href={`https://wa.me/${siteSettings.whatsappNumber.replace(/[^0-9]/g, '')}`}
              target="_blank"
              rel="noreferrer"
              className="inline-flex items-center gap-2 rounded-xl bg-[#16A34A] px-5 py-3 text-sm font-semibold text-white hover:bg-green-700 transition-colors whitespace-nowrap"
            >
              <MessageCircle className="h-4 w-4" aria-hidden="true" />
              WhatsApp AGED
            </motion.a>
            <motion.a
              whileHover={{ scale: 1.03 }}
              whileTap={{ scale: 0.97 }}
              href={`tel:${siteSettings.supportPhone.replace(/\s+/g, '')}`}
              className="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition-colors whitespace-nowrap tabular-nums"
            >
              <Phone className="h-4 w-4" aria-hidden="true" />
              {siteSettings.supportPhone}
            </motion.a>
          </div>
        </div>
      </FadeInView>

      <BookingModal tutor={bookingTutor} onClose={() => setBookingTutor(null)} />
    </div>
  );
};

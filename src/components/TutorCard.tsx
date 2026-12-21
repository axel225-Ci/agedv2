import React from 'react';
import { Link } from 'react-router-dom';
import { motion } from 'framer-motion';
import { Star, ShieldCheck, MapPin, Users, ArrowRight } from 'lucide-react';
import { TeacherProfile } from '@/types';
import { Avatar } from '@/components/Avatar';
import { formatFCFA } from '@/constants';

interface TutorCardProps {
  tutor: TeacherProfile;
  onBook: (tutor: TeacherProfile) => void;
}

export const TutorCard: React.FC<TutorCardProps> = ({ tutor, onBook }) => {
  return (
    <motion.article
      whileHover={{ y: -4 }}
      transition={{ type: 'spring', stiffness: 320, damping: 24 }}
      className="flex min-w-0 flex-col justify-between rounded-2xl border border-slate-200 bg-white p-4 sm:p-6 transition-shadow duration-200 hover:border-[#0052CC]/35 hover:shadow-[0_12px_28px_rgba(0,82,204,0.08)]"
    >
      <div>
        <div className="flex items-start gap-4">
          <Avatar src={tutor.avatarUrl} name={tutor.name} size="lg" />
          <div className="min-w-0 flex-1">
            <div className="flex flex-wrap items-center gap-2">
              <h3 className="text-base font-bold text-[#0F2A5F] truncate">{tutor.name}</h3>
              {tutor.validationStatus === 'validated' && (
                <span className="inline-flex items-center gap-1 rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-[#0052CC]">
                  <ShieldCheck className="h-3.5 w-3.5" aria-hidden="true" />
                  Vérifié AGED
                </span>
              )}
            </div>

            <p className="mt-1 flex items-center gap-1.5 text-xs text-slate-600">
              <MapPin className="h-3.5 w-3.5 text-slate-400 shrink-0" aria-hidden="true" />
              <span className="truncate">
                {tutor.commune} · {tutor.quartier}
              </span>
            </p>

            <div className="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-600 tabular-nums">
              <span className="inline-flex items-center gap-1 font-semibold text-[#111C2D]">
                <Star className="h-3.5 w-3.5 fill-[#FF9800] text-[#FF9800]" aria-hidden="true" />
                {tutor.rating > 0 ? tutor.rating.toFixed(1) : 'Nouveau'}
                {tutor.reviewCount > 0 && (
                  <span className="font-normal text-slate-500">({tutor.reviewCount} avis)</span>
                )}
              </span>
              <span aria-hidden="true" className="text-slate-300">·</span>
              <span className="inline-flex items-center gap-1 text-slate-600">
                <Users className="h-3.5 w-3.5 text-slate-400" aria-hidden="true" />
                {tutor.studentsCount} élèves suivis
              </span>
              <span aria-hidden="true" className="text-slate-300">·</span>
              <span>{tutor.experienceYears} ans d’exp.</span>
            </div>
          </div>
        </div>

        <p className="mt-4 text-sm leading-relaxed text-slate-600 line-clamp-2">{tutor.shortBio}</p>

        <div className="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-600">
          <p className="font-medium text-[#0F2A5F]">
            {tutor.subjects.join(' · ')}
          </p>
          <p className="mt-1 text-slate-500 truncate">
            {tutor.gradeLevels.slice(0, 3).join(' / ')}
          </p>
        </div>
      </div>

      <div className="mt-5 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p className="text-[11px] font-medium text-slate-500">Tarif horaire</p>
          <p className="font-['Poppins'] text-base font-bold text-[#0F2A5F] tabular-nums">
            {formatFCFA(tutor.hourlyRate)}
            <span className="text-xs font-normal text-slate-500"> /h</span>
          </p>
        </div>

        <div className="grid grid-cols-2 gap-2 sm:flex sm:items-center sm:shrink-0">
          <Link
            to={`/repetiteurs/${tutor.id}`}
            className="inline-flex items-center justify-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-[#0F2A5F] hover:border-[#0052CC]/40 hover:bg-slate-50 transition-colors whitespace-nowrap"
          >
            Voir le profil
          </Link>
          <button
            type="button"
            onClick={() => onBook(tutor)}
            className="inline-flex items-center justify-center gap-1 rounded-lg bg-[#0052CC] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#0042A6] transition-colors whitespace-nowrap"
          >
            Réserver
            <ArrowRight className="h-3.5 w-3.5" aria-hidden="true" />
          </button>
        </div>
      </div>
    </motion.article>
  );
};

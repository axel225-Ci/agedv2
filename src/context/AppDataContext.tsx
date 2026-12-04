import React, { createContext, useCallback, useContext, useState } from 'react';
import {
  ActivityLog,
  Article,
  Availability,
  Booking,
  BookingStatus,
  CalendarEvent,
  Claim,
  ClaimCategory,
  ClaimStatus,
  FaqItem,
  Message,
  NotificationItem,
  Payment,
  PaymentMethod,
  Review,
  ReviewCriteria,
  SiteSettings,
  Student,
  Subject,
  TeacherProfile,
  Testimonial,
  TutorPayout,
  TutorValidationStatus,
  User,
  UserRole,
} from '@/types';
import {
  INITIAL_ACTIVITY_LOGS,
  INITIAL_ARTICLES,
  INITIAL_BOOKINGS,
  INITIAL_CALENDAR_EVENTS,
  INITIAL_CLAIMS,
  INITIAL_FAQ,
  INITIAL_MESSAGES,
  INITIAL_NOTIFICATIONS,
  INITIAL_PARENTS,
  INITIAL_PAYMENTS,
  INITIAL_PAYOUTS,
  INITIAL_REVIEWS,
  INITIAL_SITE_SETTINGS,
  INITIAL_STUDENTS,
  INITIAL_SUBJECTS,
  INITIAL_TESTIMONIALS,
  INITIAL_TUTORS,
} from '@/data/mockData';

export interface ToastMessage {
  id: number;
  title: string;
  description?: string;
  variant: 'success' | 'info' | 'warning' | 'error';
}

interface AppDataContextValue {
  parents: User[];
  tutors: TeacherProfile[];
  students: Student[];
  subjects: Subject[];
  bookings: Booking[];
  calendarEvents: CalendarEvent[];
  payments: Payment[];
  payouts: TutorPayout[];
  reviews: Review[];
  claims: Claim[];
  messages: Message[];
  notifications: NotificationItem[];
  articles: Article[];
  faqs: FaqItem[];
  testimonials: Testimonial[];
  activityLogs: ActivityLog[];
  siteSettings: SiteSettings;
  toasts: ToastMessage[];
  showToast: (title: string, description?: string, variant?: ToastMessage['variant']) => void;
  dismissToast: (id: number) => void;

  // Parent & Student actions
  addParentUser: (user: User) => void;
  updateParentUser: (userId: number, patch: Partial<User>) => void;
  addStudent: (student: Omit<Student, 'id'>) => Student;
  updateStudent: (id: number, patch: Partial<Student>) => void;
  deleteStudent: (id: number) => void;

  // Tutor actions
  registerTutorCandidate: (candidate: Omit<TeacherProfile, 'id' | 'userId' | 'rating' | 'reviewCount' | 'studentsCount' | 'validationStatus'>) => TeacherProfile;
  setTutorValidation: (tutorId: number, status: TutorValidationStatus, actor?: string) => void;
  updateTutorProfile: (tutorId: number, patch: Partial<TeacherProfile>) => void;
  addTutorAvailability: (tutorId: number, slot: Omit<Availability, 'id' | 'tutorId'>) => void;
  removeTutorAvailability: (tutorId: number, availabilityId: number) => void;

  // Booking & Session actions
  createBooking: (payload: Omit<Booking, 'id' | 'reference' | 'completedSessions' | 'paidAmount' | 'status' | 'createdAt'>) => Booking;
  updateBookingStatus: (bookingId: number, status: BookingStatus, actor?: string) => void;
  assignBookingTutor: (bookingId: number, tutorId: number) => void;
  declareSessionCompleted: (bookingId: number, tutorName: string) => void;
  reportSessionAbsence: (bookingId: number, date: string, reason: string, actor: string) => void;

  // Payments
  submitPayment: (payload: {
    bookingId: number;
    amount: number;
    method: PaymentMethod;
    phoneNumber: string;
    paymentType: 'full' | 'partial';
    parentName: string;
  }) => Payment;
  sendPaymentReminder: (paymentId: number, channel: 'Email' | 'SMS' | 'WhatsApp') => void;

  // Reviews
  addReview: (payload: {
    bookingId: number;
    tutorId: number;
    tutorName: string;
    parentId: number;
    parentName: string;
    parentCommune: string;
    subject: string;
    criteria: ReviewCriteria;
    comment: string;
  }) => void;

  // Claims
  createClaim: (payload: {
    bookingId: number;
    bookingRef: string;
    parentId: number;
    parentName: string;
    tutorName: string;
    category: ClaimCategory;
    description: string;
  }) => void;
  updateClaimStatus: (claimId: number, status: ClaimStatus, adminResponse?: string) => void;

  // Messages & Notifications
  sendMessage: (payload: {
    threadType: 'parent_aged' | 'aged_tutor';
    participantId: number;
    participantName: string;
    senderRole: UserRole;
    senderName: string;
    content: string;
  }) => void;
  markNotificationRead: (id: number) => void;
  markAllNotificationsRead: (role: UserRole) => void;

  // Admin Content & Settings
  addSubject: (name: string, cycle: string, description: string) => void;
  toggleSubjectActive: (id: number) => void;
  addArticle: (article: Omit<Article, 'id' | 'slug' | 'publishedAt'>) => void;
  addFaqItem: (item: Omit<FaqItem, 'id'>) => void;
  addTestimonial: (item: Omit<Testimonial, 'id' | 'verified'>) => void;
  updateSiteSettings: (patch: Partial<SiteSettings>) => void;
  triggerManualBackup: () => void;
}

const AppDataContext = createContext<AppDataContextValue | null>(null);

function nowFormatted(): string {
  const d = new Date();
  const dd = String(d.getDate()).padStart(2, '0');
  const mm = String(d.getMonth() + 1).padStart(2, '0');
  const yyyy = d.getFullYear();
  const hh = String(d.getHours()).padStart(2, '0');
  const min = String(d.getMinutes()).padStart(2, '0');
  return `${dd}/${mm}/${yyyy} ${hh}:${min}`;
}

export function AppDataProvider({ children }: { children: React.ReactNode }) {
  const [parents, setParents] = useState<User[]>(INITIAL_PARENTS);
  const [tutors, setTutors] = useState<TeacherProfile[]>(INITIAL_TUTORS);
  const [students, setStudents] = useState<Student[]>(INITIAL_STUDENTS);
  const [subjects, setSubjects] = useState<Subject[]>(INITIAL_SUBJECTS);
  const [bookings, setBookings] = useState<Booking[]>(INITIAL_BOOKINGS);
  const [calendarEvents, setCalendarEvents] = useState<CalendarEvent[]>(INITIAL_CALENDAR_EVENTS);
  const [payments, setPayments] = useState<Payment[]>(INITIAL_PAYMENTS);
  const [payouts] = useState<TutorPayout[]>(INITIAL_PAYOUTS);
  const [reviews, setReviews] = useState<Review[]>(INITIAL_REVIEWS);
  const [claims, setClaims] = useState<Claim[]>(INITIAL_CLAIMS);
  const [messages, setMessages] = useState<Message[]>(INITIAL_MESSAGES);
  const [notifications, setNotifications] = useState<NotificationItem[]>(INITIAL_NOTIFICATIONS);
  const [articles, setArticles] = useState<Article[]>(INITIAL_ARTICLES);
  const [faqs, setFaqs] = useState<FaqItem[]>(INITIAL_FAQ);
  const [testimonials, setTestimonials] = useState<Testimonial[]>(INITIAL_TESTIMONIALS);
  const [activityLogs, setActivityLogs] = useState<ActivityLog[]>(INITIAL_ACTIVITY_LOGS);
  const [siteSettings, setSiteSettings] = useState<SiteSettings>(INITIAL_SITE_SETTINGS);
  const [toasts, setToasts] = useState<ToastMessage[]>([]);

  const showToast = useCallback(
    (title: string, description?: string, variant: ToastMessage['variant'] = 'success') => {
      const id = Date.now() + Math.floor(Math.random() * 1000);
      setToasts((prev) => [...prev, { id, title, description, variant }]);
      window.setTimeout(() => {
        setToasts((prev) => prev.filter((t) => t.id !== id));
      }, 4500);
    },
    []
  );

  const dismissToast = useCallback((id: number) => {
    setToasts((prev) => prev.filter((t) => t.id !== id));
  }, []);

  const pushLog = useCallback((actor: string, role: UserRole, action: string, target: string) => {
    setActivityLogs((prev) => [
      {
        id: Date.now(),
        actor,
        role,
        action,
        target,
        ip: '197.234.219.41',
        createdAt: nowFormatted(),
      },
      ...prev,
    ]);
  }, []);

  const addParentUser = useCallback((user: User) => {
    setParents((prev) => (prev.some((p) => p.id === user.id) ? prev : [user, ...prev]));
    pushLog(user.name, 'parent', 'Création de compte parent', user.commune || 'Abidjan');
  }, [pushLog]);

  const updateParentUser = useCallback((userId: number, patch: Partial<User>) => {
    setParents((prev) => prev.map((p) => (p.id === userId ? { ...p, ...patch } : p)));
    showToast('Profil mis à jour', 'Vos coordonnées parent ont été enregistrées.');
  }, [showToast]);

  const addStudent = useCallback(
    (student: Omit<Student, 'id'>): Student => {
      const created: Student = { ...student, id: Date.now() };
      setStudents((prev) => [created, ...prev]);
      pushLog('Parent', 'parent', 'Ajout profil élève', `${created.firstName} ${created.lastName} (${created.gradeLevel})`);
      showToast('Élève ajouté', `${created.firstName} ${created.lastName} a été ajouté à votre espace.`);
      return created;
    },
    [pushLog, showToast]
  );

  const updateStudent = useCallback(
    (id: number, patch: Partial<Student>) => {
      setStudents((prev) => prev.map((s) => (s.id === id ? { ...s, ...patch } : s)));
      showToast('Profil élève mis à jour', 'Les informations pédagogiques ont été sauvegardées.');
    },
    [showToast]
  );

  const deleteStudent = useCallback(
    (id: number) => {
      setStudents((prev) => prev.filter((s) => s.id !== id));
      showToast('Élève retiré', 'Le profil élève a été supprimé.', 'info');
    },
    [showToast]
  );

  const registerTutorCandidate = useCallback(
    (
      candidate: Omit<
        TeacherProfile,
        'id' | 'userId' | 'rating' | 'reviewCount' | 'studentsCount' | 'validationStatus'
      >
    ): TeacherProfile => {
      const id = Date.now();
      const created: TeacherProfile = {
        ...candidate,
        id,
        userId: id,
        rating: 0,
        reviewCount: 0,
        studentsCount: 0,
        validationStatus: 'pending',
      };
      setTutors((prev) => [created, ...prev]);
      setNotifications((prev) => [
        {
          id: Date.now(),
          role: 'admin',
          title: `Nouveau dossier répétiteur : ${created.name}`,
          description: `CV, Diplômes et CNI déposés pour ${created.commune}. En attente de validation AGED.`,
          type: 'warning',
          createdAt: 'À l’instant',
          read: false,
        },
        ...prev,
      ]);
      pushLog(created.name, 'repetiteur', 'Candidature répétiteur déposée', `${created.commune} (${created.subjects.join(', ')})`);
      return created;
    },
    [pushLog]
  );

  const setTutorValidation = useCallback(
    (tutorId: number, status: TutorValidationStatus, actor = 'Administration AGED') => {
      setTutors((prev) =>
        prev.map((t) =>
          t.id === tutorId
            ? {
                ...t,
                validationStatus: status,
                documents: t.documents.map((doc) => ({ ...doc, verified: status === 'validated' })),
              }
            : t
        )
      );
      const target = tutors.find((t) => t.id === tutorId);
      pushLog(
        actor,
        'admin',
        status === 'validated' ? 'Validation dossier répétiteur' : 'Refus dossier répétiteur',
        target?.name || `#${tutorId}`
      );
      showToast(
        status === 'validated' ? 'Répétiteur validé et certifié' : 'Candidature refusée',
        status === 'validated'
          ? `${target?.name || 'Le répétiteur'} apparaît désormais avec le badge Vérifié AGED.`
          : `Le candidat a été notifié de la décision.`,
        status === 'validated' ? 'success' : 'warning'
      );
    },
    [pushLog, showToast, tutors]
  );

  const updateTutorProfile = useCallback(
    (tutorId: number, patch: Partial<TeacherProfile>) => {
      setTutors((prev) => prev.map((t) => (t.id === tutorId ? { ...t, ...patch } : t)));
      showToast('Profil répétiteur enregistré', 'Vos informations pédagogiques sont à jour.');
    },
    [showToast]
  );

  const addTutorAvailability = useCallback(
    (tutorId: number, slot: Omit<Availability, 'id' | 'tutorId'>) => {
      const newSlot: Availability = { ...slot, id: Date.now(), tutorId };
      setTutors((prev) =>
        prev.map((t) => (t.id === tutorId ? { ...t, availabilities: [...t.availabilities, newSlot] } : t))
      );
      showToast('Disponibilité ajoutée', `${slot.day} de ${slot.startTime} à ${slot.endTime}`);
    },
    [showToast]
  );

  const removeTutorAvailability = useCallback(
    (tutorId: number, availabilityId: number) => {
      setTutors((prev) =>
        prev.map((t) =>
          t.id === tutorId
            ? { ...t, availabilities: t.availabilities.filter((a) => a.id !== availabilityId) }
            : t
        )
      );
      showToast('Créneau supprimé', 'Votre planning de disponibilités a été mis à jour.', 'info');
    },
    [showToast]
  );

  const createBooking = useCallback(
    (
      payload: Omit<Booking, 'id' | 'reference' | 'completedSessions' | 'paidAmount' | 'status' | 'createdAt'>
    ): Booking => {
      const id = Math.floor(600 + Math.random() * 390);
      const reference = `AGED-2026-0${id}`;
      const booking: Booking = {
        ...payload,
        id,
        reference,
        completedSessions: 0,
        paidAmount: 0,
        status: 'pending',
        createdAt: new Date().toISOString().slice(0, 10),
      };
      setBookings((prev) => [booking, ...prev]);

      // Add pending payment entry
      const duePayment: Payment = {
        id: Date.now(),
        reference: `PAY-ATT-${id}`,
        bookingId: id,
        bookingRef: reference,
        parentId: booking.parentId,
        parentName: booking.parentName,
        tutorName: booking.tutorName,
        subject: booking.subject,
        amount: 0,
        totalDue: booking.totalAmount,
        method: 'wave',
        phoneNumber: '+225 07 48 92 15 30',
        paymentType: 'full',
        status: 'pending',
        dueDate: booking.startDate,
        reminderCount: 0,
      };
      setPayments((prev) => [duePayment, ...prev]);

      // Add calendar course entry
      const startHour = parseInt(booking.timeSlot.split(':')[0] || '16', 10);
      const endHour = String(Math.min(22, startHour + booking.hoursPerSession)).padStart(2, '0');
      const minutes = booking.timeSlot.split(':')[1] || '00';
      setCalendarEvents((prev) => [
        {
          id: `evt-${id}`,
          title: `${booking.subject} — ${booking.studentName.split(' ')[0]}`,
          date: booking.startDate,
          startTime: booking.timeSlot,
          endTime: `${endHour}:${minutes}`,
          type: 'course',
          bookingId: id,
          tutorId: booking.tutorId,
          parentId: booking.parentId,
          subject: booking.subject,
          studentName: booking.studentName,
          tutorName: booking.tutorName,
          note: `Première séance (${booking.frequency}).`,
        },
        ...prev,
      ]);

      setNotifications((prev) => [
        {
          id: Date.now() + 1,
          role: 'repetiteur',
          title: `Nouvelle réservation ${reference}`,
          description: `${booking.studentName} (${booking.subject}) à ${booking.commune}.`,
          type: 'info',
          createdAt: 'À l’instant',
          read: false,
        },
        {
          id: Date.now() + 2,
          role: 'admin',
          title: `Réservation créée : ${reference}`,
          description: `${booking.parentName} — ${booking.subject} (${booking.totalAmount.toLocaleString('fr-FR')} FCFA).`,
          type: 'info',
          createdAt: 'À l’instant',
          read: false,
        },
        ...prev,
      ]);

      pushLog(booking.parentName, 'parent', 'Création réservation de cours', `${reference} — ${booking.subject}`);
      showToast('Réservation confirmée', `Référence ${reference}. Procédez au paiement sécurisé auprès d’AGED.`);
      return booking;
    },
    [pushLog, showToast]
  );

  const updateBookingStatus = useCallback(
    (bookingId: number, status: BookingStatus, actor = 'Administration AGED') => {
      setBookings((prev) => prev.map((b) => (b.id === bookingId ? { ...b, status } : b)));
      const b = bookings.find((x) => x.id === bookingId);
      pushLog(actor, 'admin', `Changement statut réservation (${status})`, b?.reference || `#${bookingId}`);
      showToast('Statut de réservation mis à jour', `${b?.reference || ''} est désormais « ${status} ».`);
    },
    [bookings, pushLog, showToast]
  );

  const assignBookingTutor = useCallback(
    (bookingId: number, tutorId: number) => {
      const tutor = tutors.find((t) => t.id === tutorId);
      if (!tutor) return;
      setBookings((prev) =>
        prev.map((b) => (b.id === bookingId ? { ...b, tutorId: tutor.id, tutorName: tutor.name } : b))
      );
      pushLog('Administration AGED', 'admin', 'Attribution manuelle répétiteur', `${tutor.name} sur #${bookingId}`);
      showToast('Répétiteur attribué', `${tutor.name} a été assigné à cette réservation.`);
    },
    [pushLog, showToast, tutors]
  );

  const declareSessionCompleted = useCallback(
    (bookingId: number, tutorName: string) => {
      setBookings((prev) =>
        prev.map((b) => {
          if (b.id !== bookingId) return b;
          const next = Math.min(b.sessionsCount, b.completedSessions + 1);
          return {
            ...b,
            completedSessions: next,
            status: next >= b.sessionsCount ? 'completed' : 'active',
          };
        })
      );
      pushLog(tutorName, 'repetiteur', 'Cours déclaré effectué', `Réservation #${bookingId}`);
      showToast('Séance enregistrée', 'Le suivi d’heures et le parent ont été mis à jour.');
    },
    [pushLog, showToast]
  );

  const reportSessionAbsence = useCallback(
    (bookingId: number, date: string, reason: string, actor: string) => {
      const booking = bookings.find((b) => b.id === bookingId);
      setCalendarEvents((prev) => [
        {
          id: `abs-${Date.now()}`,
          title: `Absence signalée — ${booking?.studentName || 'Élève'}`,
          date,
          startTime: booking?.timeSlot || '16:00',
          endTime: '18:00',
          type: 'absence',
          bookingId,
          tutorId: booking?.tutorId,
          parentId: booking?.parentId,
          note: reason,
        },
        ...prev,
      ]);
      pushLog(actor, 'repetiteur', 'Signalement absence / report', `${booking?.reference || bookingId} (${date})`);
      showToast('Absence signalée à AGED', 'L’équipe AGED coordonne le report de la séance avec la famille.', 'warning');
    },
    [bookings, pushLog, showToast]
  );

  const submitPayment = useCallback(
    (payload: {
      bookingId: number;
      amount: number;
      method: PaymentMethod;
      phoneNumber: string;
      paymentType: 'full' | 'partial';
      parentName: string;
    }): Payment => {
      const booking = bookings.find((b) => b.id === payload.bookingId);
      const totalDue = booking?.totalAmount || payload.amount;
      const previousPaid = booking?.paidAmount || 0;
      const newPaidTotal = Math.min(totalDue, previousPaid + payload.amount);
      const newStatus: Payment['status'] = newPaidTotal >= totalDue ? 'paid' : 'partial';

      const methodPrefix =
        payload.method === 'wave' ? 'WV' : payload.method === 'orange_money' ? 'OM' : 'MTN';
      const ref = `PAY-${methodPrefix}-2026-${Math.floor(100 + Math.random() * 899)}`;

      const created: Payment = {
        id: Date.now(),
        reference: ref,
        bookingId: payload.bookingId,
        bookingRef: booking?.reference || `AGED-${payload.bookingId}`,
        parentId: booking?.parentId || 101,
        parentName: payload.parentName,
        tutorName: booking?.tutorName || 'Répétiteur AGED',
        subject: booking?.subject || 'Cours particulier',
        amount: newPaidTotal,
        totalDue,
        method: payload.method,
        phoneNumber: payload.phoneNumber,
        paymentType: payload.paymentType,
        status: newStatus,
        paidAt: new Date().toISOString().slice(0, 10),
        dueDate: '2026-12-20',
        reminderCount: 0,
      };

      setPayments((prev) => {
        const existingIndex = prev.findIndex((p) => p.bookingId === payload.bookingId);
        if (existingIndex >= 0) {
          const copy = [...prev];
          copy[existingIndex] = { ...copy[existingIndex], ...created, id: copy[existingIndex].id };
          return copy;
        }
        return [created, ...prev];
      });

      setBookings((prev) =>
        prev.map((b) =>
          b.id === payload.bookingId
            ? {
                ...b,
                paidAmount: newPaidTotal,
                status: b.status === 'pending' ? 'active' : b.status,
              }
            : b
        )
      );

      pushLog(
        payload.parentName,
        'parent',
        `Paiement ${payload.method.toUpperCase()} centralisé AGED`,
        `${ref} — ${payload.amount.toLocaleString('fr-FR')} FCFA`
      );
      showToast(
        'Paiement sécurisé confirmé',
        `Reçu ${ref} disponible dans votre espace Documents (${payload.amount.toLocaleString('fr-FR')} FCFA).`
      );
      return created;
    },
    [bookings, pushLog, showToast]
  );

  const sendPaymentReminder = useCallback(
    (paymentId: number, channel: 'Email' | 'SMS' | 'WhatsApp') => {
      setPayments((prev) =>
        prev.map((p) => (p.id === paymentId ? { ...p, reminderCount: p.reminderCount + 1 } : p))
      );
      const p = payments.find((item) => item.id === paymentId);
      pushLog('Administration AGED', 'admin', `Rappel paiement (${channel})`, p?.reference || `#${paymentId}`);
      showToast(`Rappel ${channel} envoyé`, `Relance transmise à ${p?.parentName || 'la famille'} pour ${p?.reference}.`);
    },
    [payments, pushLog, showToast]
  );

  const addReview = useCallback(
    (payload: {
      bookingId: number;
      tutorId: number;
      tutorName: string;
      parentId: number;
      parentName: string;
      parentCommune: string;
      subject: string;
      criteria: ReviewCriteria;
      comment: string;
    }) => {
      const avg = Number(
        (
          (payload.criteria.punctuality +
            payload.criteria.pedagogy +
            payload.criteria.respect +
            payload.criteria.communication) /
          4
        ).toFixed(1)
      );
      const review: Review = {
        ...payload,
        id: Date.now(),
        rating: avg,
        createdAt: new Date().toISOString().slice(0, 10),
      };
      setReviews((prev) => [review, ...prev]);
      setTutors((prev) =>
        prev.map((t) => {
          if (t.id !== payload.tutorId) return t;
          const totalCount = t.reviewCount + 1;
          const nextRating = Number(((t.rating * t.reviewCount + avg) / totalCount).toFixed(1));
          return { ...t, rating: nextRating, reviewCount: totalCount };
        })
      );
      pushLog(payload.parentName, 'parent', 'Publication avis répétiteur', `${payload.tutorName} (${avg}/5)`);
      showToast('Merci pour votre avis !', `Votre évaluation de ${payload.tutorName} a été publiée.`);
    },
    [pushLog, showToast]
  );

  const createClaim = useCallback(
    (payload: {
      bookingId: number;
      bookingRef: string;
      parentId: number;
      parentName: string;
      tutorName: string;
      category: ClaimCategory;
      description: string;
    }) => {
      const reference = `REC-2026-0${Math.floor(20 + Math.random() * 79)}`;
      const today = new Date().toISOString().slice(0, 10);
      const claim: Claim = {
        ...payload,
        id: Date.now(),
        reference,
        status: 'pending',
        createdAt: today,
        updatedAt: today,
      };
      setClaims((prev) => [claim, ...prev]);
      setNotifications((prev) => [
        {
          id: Date.now(),
          role: 'admin',
          title: `Nouvelle réclamation : ${reference}`,
          description: `${payload.category} signalé par ${payload.parentName} (${payload.bookingRef}).`,
          type: 'alert',
          createdAt: 'À l’instant',
          read: false,
        },
        ...prev,
      ]);
      pushLog(payload.parentName, 'parent', `Dépôt réclamation (${payload.category})`, reference);
      showToast('Réclamation enregistrée', `Ticket ${reference} transmis à la cellule qualité AGED.`, 'warning');
    },
    [pushLog, showToast]
  );

  const updateClaimStatus = useCallback(
    (claimId: number, status: ClaimStatus, adminResponse?: string) => {
      const today = new Date().toISOString().slice(0, 10);
      setClaims((prev) =>
        prev.map((c) =>
          c.id === claimId
            ? { ...c, status, adminResponse: adminResponse ?? c.adminResponse, updatedAt: today }
            : c
        )
      );
      const c = claims.find((item) => item.id === claimId);
      pushLog('Administration AGED', 'admin', `Traitement réclamation (${status})`, c?.reference || `#${claimId}`);
      showToast('Réclamation mise à jour', `Le statut de ${c?.reference || ''} a été actualisé.`);
    },
    [claims, pushLog, showToast]
  );

  const sendMessage = useCallback(
    (payload: {
      threadType: 'parent_aged' | 'aged_tutor';
      participantId: number;
      participantName: string;
      senderRole: UserRole;
      senderName: string;
      content: string;
    }) => {
      const msg: Message = {
        ...payload,
        id: Date.now(),
        createdAt: nowFormatted(),
        read: false,
      };
      setMessages((prev) => [...prev, msg]);
      showToast('Message envoyé', 'Votre message a été transmis dans le fil sécurisé AGED.', 'info');
    },
    [showToast]
  );

  const markNotificationRead = useCallback((id: number) => {
    setNotifications((prev) => prev.map((n) => (n.id === id ? { ...n, read: true } : n)));
  }, []);

  const markAllNotificationsRead = useCallback((role: UserRole) => {
    setNotifications((prev) => prev.map((n) => (n.role === role ? { ...n, read: true } : n)));
  }, []);

  const addSubject = useCallback(
    (name: string, cycle: string, description: string) => {
      setSubjects((prev) => [{ id: Date.now(), name, cycle, description, active: true }, ...prev]);
      showToast('Matière ajoutée', `${name} est désormais disponible dans le catalogue.`);
    },
    [showToast]
  );

  const toggleSubjectActive = useCallback((id: number) => {
    setSubjects((prev) => prev.map((s) => (s.id === id ? { ...s, active: !s.active } : s)));
  }, []);

  const addArticle = useCallback(
    (article: Omit<Article, 'id' | 'slug' | 'publishedAt'>) => {
      const slug = article.title
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/(^-|-$)/g, '');
      setArticles((prev) => [
        {
          ...article,
          id: Date.now(),
          slug,
          publishedAt: '4 décembre 2026',
        },
        ...prev,
      ]);
      showToast('Article publié', `« ${article.title} » est visible dans le blog AGED.`);
    },
    [showToast]
  );

  const addFaqItem = useCallback(
    (item: Omit<FaqItem, 'id'>) => {
      setFaqs((prev) => [{ ...item, id: Date.now() }, ...prev]);
      showToast('Question FAQ ajoutée', 'La rubrique FAQ publique a été mise à jour.');
    },
    [showToast]
  );

  const addTestimonial = useCallback(
    (item: Omit<Testimonial, 'id' | 'verified'>) => {
      setTestimonials((prev) => [{ ...item, id: Date.now(), verified: true }, ...prev]);
      showToast('Témoignage publié', 'Le témoignage parent vérifié apparaît sur le site.');
    },
    [showToast]
  );

  const updateSiteSettings = useCallback(
    (patch: Partial<SiteSettings>) => {
      setSiteSettings((prev) => ({ ...prev, ...patch }));
      pushLog('Administration AGED', 'admin', 'Modification paramètres plateforme', Object.keys(patch).join(', '));
      showToast('Paramètres enregistrés', 'La configuration globale d’AGED a été mise à jour.');
    },
    [pushLog, showToast]
  );

  const triggerManualBackup = useCallback(() => {
    const stamp = nowFormatted();
    setSiteSettings((prev) => ({ ...prev, lastBackupAt: `${stamp} (manuelle)` }));
    pushLog('Administration AGED', 'admin', 'Sauvegarde base de données', 'Snapshot chiffré AGED');
    showToast('Sauvegarde réussie', `Instantané chiffré créé le ${stamp}.`);
  }, [pushLog, showToast]);

  return (
    <AppDataContext.Provider
      value={{
        parents,
        tutors,
        students,
        subjects,
        bookings,
        calendarEvents,
        payments,
        payouts,
        reviews,
        claims,
        messages,
        notifications,
        articles,
        faqs,
        testimonials,
        activityLogs,
        siteSettings,
        toasts,
        showToast,
        dismissToast,
        addParentUser,
        updateParentUser,
        addStudent,
        updateStudent,
        deleteStudent,
        registerTutorCandidate,
        setTutorValidation,
        updateTutorProfile,
        addTutorAvailability,
        removeTutorAvailability,
        createBooking,
        updateBookingStatus,
        assignBookingTutor,
        declareSessionCompleted,
        reportSessionAbsence,
        submitPayment,
        sendPaymentReminder,
        addReview,
        createClaim,
        updateClaimStatus,
        sendMessage,
        markNotificationRead,
        markAllNotificationsRead,
        addSubject,
        toggleSubjectActive,
        addArticle,
        addFaqItem,
        addTestimonial,
        updateSiteSettings,
        triggerManualBackup,
      }}
    >
      {children}
    </AppDataContext.Provider>
  );
}

export function useAppData(): AppDataContextValue {
  const ctx = useContext(AppDataContext);
  if (!ctx) {
    throw new Error('useAppData doit être utilisé dans AppDataProvider');
  }
  return ctx;
}

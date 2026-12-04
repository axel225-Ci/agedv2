export type UserRole = 'parent' | 'repetiteur' | 'admin';

export type PaymentMethod = 'wave' | 'orange_money' | 'mtn_money';

export type PaymentStatus = 'paid' | 'partial' | 'pending' | 'overdue';

export type BookingStatus = 'pending' | 'accepted' | 'active' | 'completed' | 'cancelled';

export type ClaimCategory =
  | 'Retard'
  | 'Absence'
  | 'Mauvais enseignement'
  | 'Mauvais comportement';

export type ClaimStatus = 'pending' | 'in_progress' | 'resolved';

export type TutorValidationStatus = 'validated' | 'pending' | 'rejected';

export type CalendarEventType = 'course' | 'availability' | 'absence' | 'holiday';

export interface User {
  id: number;
  firstName: string;
  lastName: string;
  name: string;
  email: string;
  phone: string;
  role: UserRole;
  avatarUrl?: string;
  commune?: string;
  quartier?: string;
  address?: string;
  emailVerified: boolean;
  phoneVerified: boolean;
  createdAt: string;
}

export interface ParentProfile {
  userId: number;
  commune: string;
  quartier: string;
  address: string;
  allowPartialPayment: boolean;
}

export interface Student {
  id: number;
  parentId: number;
  firstName: string;
  lastName: string;
  gender: 'M' | 'F';
  age: number;
  gradeLevel: string;
  school: string;
  difficulties: string;
  desiredSubjects: string[];
}

export interface Subject {
  id: number;
  name: string;
  cycle: string;
  description: string;
  active: boolean;
}

export interface Availability {
  id: number;
  tutorId: number;
  day: string;
  startTime: string;
  endTime: string;
}

export interface TutorDocument {
  type: 'CV' | 'Diplômes' | 'CNI';
  fileName: string;
  uploadedAt: string;
  verified: boolean;
}

export interface TeacherProfile {
  id: number;
  userId: number;
  firstName: string;
  lastName: string;
  name: string;
  gender: 'M' | 'F';
  email: string;
  phone: string;
  avatarUrl?: string;
  bio: string;
  shortBio: string;
  diplomas: string[];
  experienceYears: number;
  hourlyRate: number;
  monthlyRateEstimate: number;
  rating: number;
  reviewCount: number;
  studentsCount: number;
  validationStatus: TutorValidationStatus;
  city: string;
  commune: string;
  quartier: string;
  languages: string[];
  subjects: string[];
  gradeLevels: string[];
  availabilities: Availability[];
  documents: TutorDocument[];
  teachesOnline: boolean;
  teachesAtHome: boolean;
}

export interface Booking {
  id: number;
  reference: string;
  parentId: number;
  parentName: string;
  studentId: number;
  studentName: string;
  studentLevel: string;
  tutorId: number;
  tutorName: string;
  subject: string;
  mode: 'domicile' | 'en_ligne';
  address: string;
  commune: string;
  startDate: string;
  timeSlot: string;
  hoursPerSession: number;
  sessionsCount: number;
  completedSessions: number;
  frequency: string;
  hourlyRate: number;
  totalAmount: number;
  paidAmount: number;
  status: BookingStatus;
  createdAt: string;
}

export interface CalendarEvent {
  id: string;
  title: string;
  date: string; // YYYY-MM-DD
  startTime: string;
  endTime: string;
  type: CalendarEventType;
  bookingId?: number;
  tutorId?: number;
  parentId?: number;
  subject?: string;
  studentName?: string;
  tutorName?: string;
  note?: string;
}

export interface Payment {
  id: number;
  reference: string;
  bookingId: number;
  bookingRef: string;
  parentId: number;
  parentName: string;
  tutorName: string;
  subject: string;
  amount: number;
  totalDue: number;
  method: PaymentMethod;
  phoneNumber: string;
  paymentType: 'full' | 'partial';
  status: PaymentStatus;
  paidAt?: string;
  dueDate: string;
  reminderCount: number;
}

export interface TutorPayout {
  id: number;
  reference: string;
  tutorId: number;
  tutorName: string;
  period: string;
  sessionsCompleted: number;
  hoursTotal: number;
  grossAmount: number;
  agedFee: number;
  netAmount: number;
  method: PaymentMethod;
  status: 'paid' | 'scheduled';
  paidAt: string;
}

export interface ReviewCriteria {
  punctuality: number;
  pedagogy: number;
  respect: number;
  communication: number;
}

export interface Review {
  id: number;
  bookingId: number;
  tutorId: number;
  tutorName: string;
  parentId: number;
  parentName: string;
  parentCommune: string;
  subject: string;
  rating: number;
  criteria: ReviewCriteria;
  comment: string;
  createdAt: string;
}

export interface Claim {
  id: number;
  reference: string;
  bookingId: number;
  bookingRef: string;
  parentId: number;
  parentName: string;
  tutorName: string;
  category: ClaimCategory;
  description: string;
  status: ClaimStatus;
  adminResponse?: string;
  createdAt: string;
  updatedAt: string;
}

export interface Message {
  id: number;
  threadType: 'parent_aged' | 'aged_tutor';
  participantId: number;
  participantName: string;
  senderRole: 'parent' | 'repetiteur' | 'admin';
  senderName: string;
  content: string;
  createdAt: string;
  read: boolean;
}

export interface NotificationItem {
  id: number;
  role: UserRole;
  userId?: number;
  title: string;
  description: string;
  type: 'info' | 'success' | 'warning' | 'alert';
  createdAt: string;
  read: boolean;
}

export interface Article {
  id: number;
  slug: string;
  title: string;
  category: 'Actualités' | 'Conseils' | 'Réussite scolaire' | 'Orientation';
  excerpt: string;
  content: string[];
  author: string;
  authorRole: string;
  publishedAt: string;
  readTime: string;
  featured?: boolean;
}

export interface FaqItem {
  id: number;
  category: 'Parents' | 'Répétiteurs' | 'Paiements & Règles AGED';
  question: string;
  answer: string;
}

export interface Testimonial {
  id: number;
  parentName: string;
  role: string;
  commune: string;
  studentOutcome: string;
  quote: string;
  rating: number;
  verified: boolean;
}

export interface ActivityLog {
  id: number;
  actor: string;
  role: UserRole;
  action: string;
  target: string;
  ip: string;
  createdAt: string;
}

export interface SiteSettings {
  siteName: string;
  tagline: string;
  primaryColor: string;
  secondaryColor: string;
  supportPhone: string;
  whatsappNumber: string;
  supportEmail: string;
  openingHours: string;
  allowDirectContact: boolean;
  allowPartialPayments: boolean;
  commissionRatePercent: number;
  activePromotionText: string;
  lastBackupAt: string;
}

export interface TutorFilters {
  search: string;
  subject: string;
  level: string;
  city: string;
  commune: string;
  quartier: string;
  gender: '' | 'M' | 'F';
  availabilityDay: string;
  maxRate: number;
  minExperience: number;
  minRating: number;
}

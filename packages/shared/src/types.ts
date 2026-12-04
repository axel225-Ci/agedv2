export type UserRole = 'parent' | 'repetiteur' | 'admin';

export interface User {
  id: number;
  name: string;
  email: string;
  role: UserRole;
  avatar_url?: string | null;
  email_verified_at?: string | null;
  created_at?: string;
}

export interface Subject {
  id: number;
  nom: string;
  description?: string | null;
}

export interface TeacherProfile {
  id: number;
  user_id: number;
  bio: string | null;
  experience: number;
  tarif: number;
  note: number | null;
  validation: boolean;
  commune: string | null;
  quartier?: string | null;
  latitude?: number | null;
  longitude?: number | null;
  niveaux: string[];
  distance_km?: number;
  user?: Pick<User, 'id' | 'name' | 'email' | 'avatar_url'>;
  subjects?: Subject[];
}

export interface Student {
  id: number;
  user_id: number;
  first_name: string;
  last_name: string;
  grade_level: string;
  academic_difficulties?: string | null;
}

export interface Booking {
  id: number;
  parent_id: number;
  teacher_profile_id: number;
  student_id?: number | null;
  subject_id?: number | null;
  status: 'pending' | 'accepted' | 'active' | 'completed' | 'cancelled' | string;
  montant_total?: number;
  date_debut?: string | null;
  frequence?: string | null;
  created_at?: string;
  tutor?: TeacherProfile;
  student?: Student;
  subject?: Subject;
}

export interface TutorFilters {
  search?: string;
  subject?: string;
  commune?: string;
  niveau?: string;
  max_tarif?: number;
  lat?: number;
  lng?: number;
  page?: number;
}

export interface PaginatedResponse<T> {
  success: boolean;
  data: T[];
  meta: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}

export interface AuthResponse {
  success: boolean;
  token: string;
  user: User;
}

export interface ApiErrorPayload {
  message: string;
  errors?: Record<string, string[]>;
}

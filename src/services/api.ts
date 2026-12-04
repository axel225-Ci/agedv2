import {
  Booking,
  Claim,
  Payment,
  Review,
  Student,
  Subject,
  TeacherProfile,
  TutorFilters,
  User,
  UserRole,
} from '@/types';
import {
  DEMO_USERS,
  INITIAL_BOOKINGS,
  INITIAL_CLAIMS,
  INITIAL_PAYMENTS,
  INITIAL_REVIEWS,
  INITIAL_STUDENTS,
  INITIAL_SUBJECTS,
  INITIAL_TUTORS,
} from '@/data/mockData';

const API_BASE_URL = (import.meta.env.VITE_API_URL as string | undefined) || '';
const DEMO_MODE = (import.meta.env.VITE_USE_LIVE_API as string | undefined) !== 'true';
const TOKEN_STORAGE_KEY = 'aged_sanctum_token';

export interface AuthResponse {
  token: string;
  user: User;
}

class AgedApiClient {
  private getToken(): string | null {
    return localStorage.getItem(TOKEN_STORAGE_KEY);
  }

  public setToken(token: string | null): void {
    if (token) {
      localStorage.setItem(TOKEN_STORAGE_KEY, token);
    } else {
      localStorage.removeItem(TOKEN_STORAGE_KEY);
    }
  }

  public isDemoMode(): boolean {
    return DEMO_MODE || !API_BASE_URL;
  }

  private async request<T>(endpoint: string, options: RequestInit = {}): Promise<T> {
    const token = this.getToken();
    const headers: Record<string, string> = {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(options.headers as Record<string, string> | undefined),
    };

    if (token) {
      headers.Authorization = `Bearer ${token}`;
    }

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
      ...options,
      headers,
    });

    if (!response.ok) {
      const errorBody = await response.json().catch(() => ({ message: 'Erreur réseau API AGED' }));
      throw new Error(errorBody.message || `Erreur HTTP ${response.status}`);
    }

    return response.json() as Promise<T>;
  }

  // Auth endpoints (/api/v1/auth/*)
  async login(identifier: string, password: string): Promise<AuthResponse> {
    if (!this.isDemoMode()) {
      const res = await this.request<AuthResponse>('/api/v1/auth/login', {
        method: 'POST',
        body: JSON.stringify({ email: identifier, password }),
      });
      this.setToken(res.token);
      return res;
    }

    const normalized = identifier.trim().toLowerCase();
    let user = DEMO_USERS.parent;
    if (normalized.includes('admin') || normalized.includes('direction')) {
      user = DEMO_USERS.admin;
    } else if (normalized.includes('kouassi') || normalized.includes('repetiteur') || normalized.includes('prof')) {
      user = DEMO_USERS.repetiteur;
    }

    const token = `demo-sanctum-${user.role}-${Date.now()}`;
    this.setToken(token);
    return { token, user };
  }

  async register(payload: {
    firstName: string;
    lastName: string;
    email: string;
    phone: string;
    role: UserRole;
    commune?: string;
    quartier?: string;
    password: string;
  }): Promise<AuthResponse> {
    if (!this.isDemoMode()) {
      const res = await this.request<AuthResponse>('/api/v1/auth/register', {
        method: 'POST',
        body: JSON.stringify(payload),
      });
      this.setToken(res.token);
      return res;
    }

    const user: User = {
      id: Math.floor(1000 + Math.random() * 9000),
      firstName: payload.firstName,
      lastName: payload.lastName,
      name: `${payload.firstName} ${payload.lastName}`,
      email: payload.email,
      phone: payload.phone,
      role: payload.role,
      commune: payload.commune || 'Cocody',
      quartier: payload.quartier || 'Riviera 2',
      address: `${payload.quartier || ''}, ${payload.commune || 'Abidjan'}`,
      emailVerified: true,
      phoneVerified: true,
      createdAt: new Date().toISOString().slice(0, 10),
    };
    const token = `demo-sanctum-${user.role}-${Date.now()}`;
    this.setToken(token);
    return { token, user };
  }

  async me(): Promise<User | null> {
    if (!this.isDemoMode()) {
      return this.request<User>('/api/v1/auth/me');
    }
    return null;
  }

  async logout(): Promise<void> {
    if (!this.isDemoMode()) {
      await this.request('/api/v1/auth/logout', { method: 'POST' }).catch(() => undefined);
    }
    this.setToken(null);
  }

  // Catalog & Core Resources
  async getSubjects(): Promise<Subject[]> {
    if (!this.isDemoMode()) return this.request<Subject[]>('/api/v1/subjects');
    return INITIAL_SUBJECTS;
  }

  async getTutors(filters?: Partial<TutorFilters>): Promise<TeacherProfile[]> {
    if (!this.isDemoMode()) {
      const params = new URLSearchParams();
      if (filters?.search) params.set('search', filters.search);
      if (filters?.subject) params.set('subject', filters.subject);
      if (filters?.commune) params.set('commune', filters.commune);
      if (filters?.level) params.set('niveau', filters.level);
      if (filters?.maxRate) params.set('max_tarif', String(filters.maxRate));
      return this.request<TeacherProfile[]>(`/api/v1/tutors?${params.toString()}`);
    }
    return INITIAL_TUTORS.filter((t) => t.validationStatus === 'validated');
  }

  async getTutorById(id: number): Promise<TeacherProfile | undefined> {
    if (!this.isDemoMode()) return this.request<TeacherProfile>(`/api/v1/tutors/${id}`);
    return INITIAL_TUTORS.find((t) => t.id === id);
  }

  async getDashboard(): Promise<Record<string, unknown>> {
    if (!this.isDemoMode()) return this.request<Record<string, unknown>>('/api/v1/dashboard');
    return {
      students: INITIAL_STUDENTS,
      bookings: INITIAL_BOOKINGS,
      payments: INITIAL_PAYMENTS,
      claims: INITIAL_CLAIMS,
      reviews: INITIAL_REVIEWS,
    };
  }

  async getBookings(): Promise<Booking[]> {
    if (!this.isDemoMode()) return this.request<Booking[]>('/api/v1/bookings');
    return INITIAL_BOOKINGS;
  }

  async getStudents(): Promise<Student[]> {
    if (!this.isDemoMode()) return this.request<Student[]>('/api/v1/students');
    return INITIAL_STUDENTS;
  }

  async getPayments(): Promise<Payment[]> {
    if (!this.isDemoMode()) return this.request<Payment[]>('/api/v1/payments');
    return INITIAL_PAYMENTS;
  }

  async getClaims(): Promise<Claim[]> {
    if (!this.isDemoMode()) return this.request<Claim[]>('/api/v1/claims');
    return INITIAL_CLAIMS;
  }

  async getReviews(): Promise<Review[]> {
    if (!this.isDemoMode()) return this.request<Review[]>('/api/v1/reviews');
    return INITIAL_REVIEWS;
  }
}

export const agedApi = new AgedApiClient();

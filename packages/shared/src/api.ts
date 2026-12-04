import type {
  AuthResponse,
  Booking,
  PaginatedResponse,
  Student,
  Subject,
  TeacherProfile,
  TutorFilters,
  User,
  UserRole,
} from './types';

export interface TokenStorage {
  getToken: () => string | null | Promise<string | null>;
  setToken: (token: string | null) => void | Promise<void>;
}

export class ApiError extends Error {
  status: number;
  errors?: Record<string, string[]>;

  constructor(message: string, status: number, errors?: Record<string, string[]>) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors;
  }
}

/**
 * Client API AGED v2 agnostique de la plateforme (Web React & futur Mobile React Native / Expo).
 */
export class AgedApiClient {
  private baseUrl: string;
  private storage: TokenStorage;

  constructor(baseUrl: string, storage: TokenStorage) {
    this.baseUrl = baseUrl.replace(/\/+$/, '');
    this.storage = storage;
  }

  private async request<T>(path: string, init: RequestInit = {}): Promise<T> {
    const token = await this.storage.getToken();
    const headers: Record<string, string> = {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(init.headers as Record<string, string> | undefined),
    };

    if (token) {
      headers.Authorization = `Bearer ${token}`;
    }

    const res = await fetch(`${this.baseUrl}${path}`, {
      ...init,
      headers,
    });

    const json = await res.json().catch(() => ({}));
    if (!res.ok) {
      throw new ApiError(
        json.message || `Erreur HTTP ${res.status}`,
        res.status,
        json.errors
      );
    }

    return json as T;
  }

  // Auth
  async login(email: string, password: string): Promise<AuthResponse> {
    const res = await this.request<AuthResponse>('/api/v1/auth/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    });
    await this.storage.setToken(res.token);
    return res;
  }

  async register(payload: {
    name: string;
    email: string;
    password: string;
    password_confirmation: string;
    role: Exclude<UserRole, 'admin'>;
  }): Promise<AuthResponse> {
    const res = await this.request<AuthResponse>('/api/v1/auth/register', {
      method: 'POST',
      body: JSON.stringify(payload),
    });
    await this.storage.setToken(res.token);
    return res;
  }

  async me(): Promise<{ success: boolean; user: User }> {
    return this.request('/api/v1/auth/me');
  }

  async logout(): Promise<void> {
    try {
      await this.request('/api/v1/auth/logout', { method: 'POST' });
    } finally {
      await this.storage.setToken(null);
    }
  }

  // Public catalog
  async getSubjects(): Promise<{ success: boolean; data: Subject[] }> {
    return this.request('/api/v1/subjects');
  }

  async getTutors(filters: TutorFilters = {}): Promise<PaginatedResponse<TeacherProfile>> {
    const params = new URLSearchParams();
    Object.entries(filters).forEach(([k, v]) => {
      if (v !== undefined && v !== null && v !== '') {
        params.set(k, String(v));
      }
    });
    const qs = params.toString();
    return this.request(`/api/v1/tutors${qs ? `?${qs}` : ''}`);
  }

  async getTutor(id: number): Promise<{ success: boolean; data: TeacherProfile }> {
    return this.request(`/api/v1/tutors/${id}`);
  }

  // Authenticated dashboards & resources
  async getDashboard(): Promise<{
    success: boolean;
    role: UserRole;
    stats: Record<string, number | string>;
    recent_bookings?: Booking[];
    students?: Student[];
    profile?: TeacherProfile | null;
  }> {
    return this.request('/api/v1/dashboard');
  }

  async createBooking(payload: {
    teacher_profile_id: number;
    student_id?: number;
    subject_id?: number;
    frequence?: string;
    date_debut?: string;
  }): Promise<{ success: boolean; data: Booking; message: string }> {
    return this.request('/api/v1/bookings', {
      method: 'POST',
      body: JSON.stringify(payload),
    });
  }
}

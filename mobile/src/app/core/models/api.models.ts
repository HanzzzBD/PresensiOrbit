export type AuthRole = 'siswa' | 'admin';

export interface PaginationMeta {
  current_page: number;
  last_page: number;
  per_page: number;
  total: number;
  from: number | null;
  to: number | null;
}

export interface ApiResponse<T> {
  success: boolean;
  message?: string;
  data: T;
  errors?: Record<string, unknown>;
}

export interface AuthUser {
  id?: number;
  email?: string;
  username?: string;
  name?: string;
  nama_lengkap?: string;
  kelas?: string;
  divisi?: string | null;
  no_hp?: string | null;
  gender?: string | null;
  avatar?: string | null;
  avatar_url?: string | null;
  role?: string;
  is_active?: boolean;
}

export interface StoredSession {
  role: AuthRole;
  token: string;
  tokenType: string;
  user: AuthUser;
}

export interface LoginResponseData {
  token: string;
  token_type: string;
  user: AuthUser;
}

export interface AttendanceRecord {
  id?: number;
  email?: string;
  kelas?: string;
  date?: string;
  time?: string | null;
  latitude?: number | null;
  longitude?: number | null;
  distance_meters?: number | null;
  status?: string;
  student?: AuthUser | null;
}

export interface LocationData {
  id?: number;
  name?: string;
  latitude?: number;
  longitude?: number;
  radius_meter?: number;
  created_at?: string;
  updated_at?: string;
}

export interface StudentDashboardData {
  user: AuthUser;
  summary: {
    total_presensi: number;
    presensi_hari_ini: number;
  };
  today_attendance: AttendanceRecord | null;
}

export interface StudentHistoryData {
  records: AttendanceRecord[];
  meta: PaginationMeta;
  stats: {
    total_presensi: number;
    total_hadir: number;
    total_tidak_hadir: number;
  };
}

export interface PresensiStatusData {
  is_open: boolean;
  location: LocationData | null;
}

export interface LocationCheckData {
  within_radius: boolean;
  distance: number | null;
  radius: number | null;
  location?: LocationData | null;
}

export interface AdminDashboardData {
  status: {
    is_open: boolean;
  };
  location: LocationData | null;
  summary: {
    total_siswa: number;
    today_attendance: number;
    today_hadir: number;
    today_tidak_hadir: number;
  };
}

export interface StudentListData {
  records: AuthUser[];
  meta: PaginationMeta;
}

export interface ActivityLogRecord {
  id: number;
  admin_email?: string;
  admin_name?: string;
  action?: string;
  entity_type?: string;
  entity_id?: string | null;
  notes?: string | null;
  meta_before?: Record<string, unknown> | null;
  meta_after?: Record<string, unknown> | null;
  ip_address?: string | null;
  user_agent?: string | null;
  created_at?: string;
}

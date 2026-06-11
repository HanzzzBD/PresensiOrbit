import { HttpClient, HttpParams } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';

import { environment } from '../../../environments/environment';
import {
  ActivityLogRecord,
  AdminDashboardData,
  ApiResponse,
  AttendanceRecord,
  AuthUser,
  LocationData,
  PaginationMeta,
} from '../models/api.models';

@Injectable({
  providedIn: 'root',
})
export class AdminApiService {
  private readonly baseUrl = `${environment.apiBaseUrl}/admin`;

  constructor(private readonly http: HttpClient) {}

  getDashboard(): Observable<ApiResponse<AdminDashboardData>> {
    return this.http.get<ApiResponse<AdminDashboardData>>(`${this.baseUrl}/dashboard`);
  }

  getAttendances(query: Record<string, string | number> = {}): Observable<ApiResponse<{ records: AttendanceRecord[]; meta: PaginationMeta }>> {
    return this.http.get<ApiResponse<{ records: AttendanceRecord[]; meta: PaginationMeta }>>(`${this.baseUrl}/attendances`, {
      params: this.toParams(query),
    });
  }

  toggleStatus(): Observable<ApiResponse<{ status: { is_open: boolean } }>> {
    return this.http.post<ApiResponse<{ status: { is_open: boolean } }>>(`${this.baseUrl}/attendances/toggle-status`, {});
  }

  markHadir(email: string, date: string): Observable<ApiResponse<{ attendance: AttendanceRecord }>> {
    return this.http.post<ApiResponse<{ attendance: AttendanceRecord }>>(`${this.baseUrl}/attendances/mark-hadir`, {
      email,
      date,
    });
  }

  markTidakHadir(email: string, date: string): Observable<ApiResponse<{ attendance: AttendanceRecord }>> {
    return this.http.post<ApiResponse<{ attendance: AttendanceRecord }>>(`${this.baseUrl}/attendances/mark-tidak-hadir`, {
      email,
      date,
    });
  }

  markAbsent(date: string): Observable<ApiResponse<{ marked_count: number; date: string }>> {
    return this.http.post<ApiResponse<{ marked_count: number; date: string }>>(`${this.baseUrl}/attendances/mark-absent`, {
      date,
    });
  }

  getLocation(): Observable<ApiResponse<{ location: LocationData | null }>> {
    return this.http.get<ApiResponse<{ location: LocationData | null }>>(`${this.baseUrl}/location`);
  }

  updateLocation(payload: Record<string, unknown>): Observable<ApiResponse<{ location: LocationData }>> {
    return this.http.put<ApiResponse<{ location: LocationData }>>(`${this.baseUrl}/location`, payload);
  }

  getAttendanceSummary(query: Record<string, string | number> = {}): Observable<ApiResponse<unknown>> {
    return this.http.get<ApiResponse<unknown>>(`${this.baseUrl}/attendance-summary`, {
      params: this.toParams(query),
    });
  }

  getStudents(query: Record<string, string | number> = {}): Observable<ApiResponse<{ records: AuthUser[]; meta: PaginationMeta }>> {
    return this.http.get<ApiResponse<{ records: AuthUser[]; meta: PaginationMeta }>>(`${this.baseUrl}/students`, {
      params: this.toParams(query),
    });
  }

  createStudent(payload: Record<string, unknown>): Observable<ApiResponse<{ student: AuthUser }>> {
    return this.http.post<ApiResponse<{ student: AuthUser }>>(`${this.baseUrl}/register`, payload);
  }

  getStudent(email: string): Observable<ApiResponse<{ student: AuthUser }>> {
    return this.http.get<ApiResponse<{ student: AuthUser }>>(`${this.baseUrl}/students/${encodeURIComponent(email)}`);
  }

  updateStudent(email: string, payload: FormData | Record<string, unknown>): Observable<ApiResponse<{ student: AuthUser }>> {
    return this.http.put<ApiResponse<{ student: AuthUser }>>(`${this.baseUrl}/students/${encodeURIComponent(email)}`, payload);
  }

  deleteStudent(email: string): Observable<ApiResponse<unknown>> {
    return this.http.delete<ApiResponse<unknown>>(`${this.baseUrl}/students/${encodeURIComponent(email)}`);
  }

  resetDay(action: string, payload: Record<string, unknown>): Observable<ApiResponse<unknown>> {
    return this.http.post<ApiResponse<unknown>>(`${this.baseUrl}/reset/day/${action}`, payload);
  }

  resetWeek(action: string, payload: Record<string, unknown>): Observable<ApiResponse<unknown>> {
    return this.http.post<ApiResponse<unknown>>(`${this.baseUrl}/reset/week/${action}`, payload);
  }

  resetAll(payload: Record<string, unknown>): Observable<ApiResponse<unknown>> {
    return this.http.post<ApiResponse<unknown>>(`${this.baseUrl}/reset/all`, payload);
  }

  getActivityLogs(query: Record<string, string | number> = {}): Observable<ApiResponse<{ records: ActivityLogRecord[]; meta: PaginationMeta }>> {
    return this.http.get<ApiResponse<{ records: ActivityLogRecord[]; meta: PaginationMeta }>>(`${this.baseUrl}/activity-logs`, {
      params: this.toParams(query),
    });
  }

  getResetLogs(query: Record<string, string | number> = {}): Observable<ApiResponse<{ records: ActivityLogRecord[]; meta: PaginationMeta }>> {
    return this.http.get<ApiResponse<{ records: ActivityLogRecord[]; meta: PaginationMeta }>>(`${this.baseUrl}/reset-logs`, {
      params: this.toParams(query),
    });
  }

  getExportAttendanceUrl(query: Record<string, string | number> = {}): string {
    const params = this.toParams(query).toString();
    return `${this.baseUrl}/attendances/export${params ? `?${params}` : ''}`;
  }

  private toParams(query: Record<string, string | number>): HttpParams {
    let params = new HttpParams();

    Object.entries(query).forEach(([key, value]) => {
      params = params.set(key, String(value));
    });

    return params;
  }
}

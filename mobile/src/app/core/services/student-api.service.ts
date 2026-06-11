import { HttpClient, HttpParams } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';

import { environment } from '../../../environments/environment';
import {
  ApiResponse,
  AttendanceRecord,
  AuthUser,
  LocationCheckData,
  PresensiStatusData,
  StudentDashboardData,
  StudentHistoryData,
} from '../models/api.models';

@Injectable({
  providedIn: 'root',
})
export class StudentApiService {
  private readonly baseUrl = `${environment.apiBaseUrl}/siswa`;

  constructor(private readonly http: HttpClient) {}

  getDashboard(): Observable<ApiResponse<StudentDashboardData>> {
    return this.http.get<ApiResponse<StudentDashboardData>>(`${this.baseUrl}/dashboard`);
  }

  getProfile(): Observable<ApiResponse<{ user: AuthUser }>> {
    return this.http.get<ApiResponse<{ user: AuthUser }>>(`${this.baseUrl}/profile`);
  }

  updateProfile(payload: FormData | Record<string, unknown>): Observable<ApiResponse<{ user: AuthUser }>> {
    return this.http.put<ApiResponse<{ user: AuthUser }>>(`${this.baseUrl}/profile`, payload);
  }

  getHistory(query: Record<string, string | number> = {}): Observable<ApiResponse<StudentHistoryData>> {
    return this.http.get<ApiResponse<StudentHistoryData>>(`${this.baseUrl}/riwayat-presensi`, {
      params: this.toParams(query),
    });
  }

  getPresensiStatus(): Observable<ApiResponse<PresensiStatusData>> {
    return this.http.get<ApiResponse<PresensiStatusData>>(`${this.baseUrl}/presensi/status`);
  }

  checkLocation(lat: number, lng: number): Observable<ApiResponse<LocationCheckData>> {
    return this.http.post<ApiResponse<LocationCheckData>>(`${this.baseUrl}/presensi/location-check`, {
      lat,
      lng,
    });
  }

  submitPresensi(latitude: number, longitude: number): Observable<ApiResponse<{ attendance: AttendanceRecord }>> {
    return this.http.post<ApiResponse<{ attendance: AttendanceRecord }>>(`${this.baseUrl}/presensi`, {
      latitude,
      longitude,
    });
  }

  private toParams(query: Record<string, string | number>): HttpParams {
    let params = new HttpParams();

    Object.entries(query).forEach(([key, value]) => {
      params = params.set(key, String(value));
    });

    return params;
  }
}

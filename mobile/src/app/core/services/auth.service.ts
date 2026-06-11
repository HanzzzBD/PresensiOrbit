import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable, of } from 'rxjs';
import { catchError, map, tap } from 'rxjs/operators';

import { environment } from '../../../environments/environment';
import { ApiResponse, AuthRole, LoginResponseData, StoredSession } from '../models/api.models';

@Injectable({
  providedIn: 'root',
})
export class AuthService {
  private readonly storageKey = 'presensi_orbit_mobile_session';
  private readonly sessionSubject = new BehaviorSubject<StoredSession | null>(this.readSession());

  readonly session$ = this.sessionSubject.asObservable();

  constructor(private readonly http: HttpClient) {}

  get session(): StoredSession | null {
    return this.sessionSubject.value;
  }

  restoreSession(): void {
    this.sessionSubject.next(this.readSession());
  }

  isAuthenticated(): boolean {
    return this.session !== null;
  }

  hasRole(role: AuthRole): boolean {
    return this.session?.role === role;
  }

  loginStudent(payload: { email: string; password: string; device_name?: string }): Observable<StoredSession> {
    return this.http
      .post<ApiResponse<LoginResponseData>>(`${environment.apiBaseUrl}/siswa/login`, payload)
      .pipe(map((response) => this.persistSession('siswa', response.data)));
  }

  loginAdmin(payload: { username: string; password: string; device_name?: string }): Observable<StoredSession> {
    return this.http
      .post<ApiResponse<LoginResponseData>>(`${environment.apiBaseUrl}/admin/login`, payload)
      .pipe(map((response) => this.persistSession('admin', response.data)));
  }

  logout(): Observable<void> {
    const session = this.session;

    if (!session) {
      return of(void 0);
    }

    const endpoint = session.role === 'admin' ? 'admin/logout' : 'siswa/logout';

    return this.http.post<ApiResponse<unknown>>(`${environment.apiBaseUrl}/${endpoint}`, {}).pipe(
      tap(() => this.clearSession()),
      map(() => void 0),
      catchError(() => {
        this.clearSession();
        return of(void 0);
      })
    );
  }

  clearSession(): void {
    localStorage.removeItem(this.storageKey);
    this.sessionSubject.next(null);
  }

  private persistSession(role: AuthRole, data: LoginResponseData): StoredSession {
    const session: StoredSession = {
      role,
      token: data.token,
      tokenType: data.token_type,
      user: data.user,
    };

    localStorage.setItem(this.storageKey, JSON.stringify(session));
    this.sessionSubject.next(session);

    return session;
  }

  private readSession(): StoredSession | null {
    const raw = localStorage.getItem(this.storageKey);

    if (!raw) {
      return null;
    }

    try {
      return JSON.parse(raw) as StoredSession;
    } catch {
      localStorage.removeItem(this.storageKey);
      return null;
    }
  }
}

import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { forkJoin } from 'rxjs';
import { finalize } from 'rxjs/operators';

import {
  AttendanceRecord,
  PresensiStatusData,
  StudentDashboardData,
} from '../../core/models/api.models';
import { AuthService } from '../../core/services/auth.service';
import { StudentApiService } from '../../core/services/student-api.service';

@Component({
  selector: 'app-student-dashboard',
  templateUrl: './dashboard.page.html',
  styleUrls: ['./dashboard.page.scss'],
  standalone: false,
})
export class StudentDashboardPage implements OnInit {
  dashboard: StudentDashboardData | null = null;
  presensiStatus: PresensiStatusData | null = null;
  history: AttendanceRecord[] = [];
  isLoading = true;
  isCheckingLocation = false;
  isSubmitting = false;
  locationMessage = '';
  actionMessage = '';
  errorMessage = '';

  constructor(
    private readonly studentApi: StudentApiService,
    private readonly authService: AuthService,
    private readonly router: Router
  ) {}

  ngOnInit(): void {
    this.loadData();
  }

  loadData(event?: CustomEvent): void {
    this.errorMessage = '';
    this.locationMessage = '';

    forkJoin([
      this.studentApi.getDashboard(),
      this.studentApi.getPresensiStatus(),
      this.studentApi.getHistory({ per_page: 5 }),
    ])
      .pipe(
        finalize(() => {
          this.isLoading = false;
          event?.detail.complete();
        })
      )
      .subscribe({
        next: ([dashboardResponse, statusResponse, historyResponse]) => {
          this.dashboard = dashboardResponse.data;
          this.presensiStatus = statusResponse.data;
          this.history = historyResponse.data.records.slice(0, 5);
        },
        error: (error) => {
          this.errorMessage = error?.error?.message ?? 'Gagal memuat data siswa.';
        },
      });
  }

  checkLocation(): void {
    this.locationMessage = '';
    this.errorMessage = '';
    this.isCheckingLocation = true;

    this.getCurrentPosition()
      .then((position) => {
        this.studentApi
          .checkLocation(position.coords.latitude, position.coords.longitude)
          .pipe(finalize(() => (this.isCheckingLocation = false)))
          .subscribe({
            next: (response) => {
              const data = response.data;
              this.locationMessage = `${response.message ?? 'Lokasi diperiksa.'} Jarak: ${data.distance ?? '-'} meter.`;
            },
            error: (error) => {
              this.errorMessage = error?.error?.message ?? 'Gagal memeriksa lokasi.';
            },
          });
      })
      .catch((message) => {
        this.isCheckingLocation = false;
        this.errorMessage = message;
      });
  }

  submitPresensi(): void {
    this.actionMessage = '';
    this.errorMessage = '';
    this.isSubmitting = true;

    this.getCurrentPosition()
      .then((position) => {
        this.studentApi
          .submitPresensi(position.coords.latitude, position.coords.longitude)
          .pipe(finalize(() => (this.isSubmitting = false)))
          .subscribe({
            next: (response) => {
              this.actionMessage = response.message ?? 'Presensi berhasil dikirim.';
              this.loadData();
            },
            error: (error) => {
              this.errorMessage = error?.error?.message ?? 'Gagal mengirim presensi.';
            },
          });
      })
      .catch((message) => {
        this.isSubmitting = false;
        this.errorMessage = message;
      });
  }

  logout(): void {
    this.authService.logout().subscribe(() => {
      void this.router.navigateByUrl('/login', { replaceUrl: true });
    });
  }

  private getCurrentPosition(): Promise<GeolocationPosition> {
    return new Promise((resolve, reject) => {
      if (!navigator.geolocation) {
        reject('Browser atau device ini tidak mendukung geolocation.');
        return;
      }

      navigator.geolocation.getCurrentPosition(resolve, () => reject('Izin lokasi dibutuhkan untuk fitur presensi.'), {
        enableHighAccuracy: true,
        timeout: 10000,
      });
    });
  }
}

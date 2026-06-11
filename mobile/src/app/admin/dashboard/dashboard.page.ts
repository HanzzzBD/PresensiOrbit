import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { forkJoin } from 'rxjs';
import { finalize } from 'rxjs/operators';

import {
  ActivityLogRecord,
  AdminDashboardData,
  AuthUser,
} from '../../core/models/api.models';
import { AdminApiService } from '../../core/services/admin-api.service';
import { AuthService } from '../../core/services/auth.service';

@Component({
  selector: 'app-admin-dashboard',
  templateUrl: './dashboard.page.html',
  styleUrls: ['./dashboard.page.scss'],
  standalone: false,
})
export class AdminDashboardPage implements OnInit {
  dashboard: AdminDashboardData | null = null;
  students: AuthUser[] = [];
  logs: ActivityLogRecord[] = [];
  isLoading = true;
  isTogglingStatus = false;
  isCreatingStudent = false;
  successMessage = '';
  errorMessage = '';

  studentForm = {
    email: '',
    nama_lengkap: '',
    kelas: '',
    divisi: '',
    no_hp: '',
    gender: '',
    password: '',
    password_confirmation: '',
  };

  constructor(
    private readonly adminApi: AdminApiService,
    private readonly authService: AuthService,
    private readonly router: Router
  ) {}

  ngOnInit(): void {
    this.loadData();
  }

  loadData(event?: CustomEvent): void {
    this.errorMessage = '';

    forkJoin([
      this.adminApi.getDashboard(),
      this.adminApi.getStudents({ per_page: 5 }),
      this.adminApi.getActivityLogs({ per_page: 5 }),
    ])
      .pipe(
        finalize(() => {
          this.isLoading = false;
          event?.detail.complete();
        })
      )
      .subscribe({
        next: ([dashboardResponse, studentsResponse, logsResponse]) => {
          this.dashboard = dashboardResponse.data;
          this.students = studentsResponse.data.records.slice(0, 5);
          this.logs = logsResponse.data.records.slice(0, 5);
        },
        error: (error) => {
          this.errorMessage = error?.error?.message ?? 'Gagal memuat dashboard admin.';
        },
      });
  }

  toggleStatus(): void {
    this.successMessage = '';
    this.errorMessage = '';
    this.isTogglingStatus = true;

    this.adminApi
      .toggleStatus()
      .pipe(finalize(() => (this.isTogglingStatus = false)))
      .subscribe({
        next: (response) => {
          this.successMessage = response.message ?? 'Status presensi berhasil diubah.';
          this.loadData();
        },
        error: (error) => {
          this.errorMessage = error?.error?.message ?? 'Gagal mengubah status presensi.';
        },
      });
  }

  createStudent(): void {
    this.successMessage = '';
    this.errorMessage = '';
    this.isCreatingStudent = true;

    this.adminApi
      .createStudent({
        ...this.studentForm,
        divisi: this.studentForm.divisi || null,
        no_hp: this.studentForm.no_hp || null,
        gender: this.studentForm.gender || null,
      })
      .pipe(finalize(() => (this.isCreatingStudent = false)))
      .subscribe({
        next: (response) => {
          this.successMessage = response.message ?? 'Akun siswa berhasil dibuat.';
          this.resetStudentForm();
          this.loadData();
        },
        error: (error) => {
          this.errorMessage = error?.error?.message ?? 'Gagal membuat akun siswa.';
        },
      });
  }

  logout(): void {
    this.authService.logout().subscribe(() => {
      void this.router.navigateByUrl('/login', { replaceUrl: true });
    });
  }

  private resetStudentForm(): void {
    this.studentForm = {
      email: '',
      nama_lengkap: '',
      kelas: '',
      divisi: '',
      no_hp: '',
      gender: '',
      password: '',
      password_confirmation: '',
    };
  }
}

import { HttpErrorResponse } from '@angular/common/http';
import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { finalize } from 'rxjs/operators';

import { environment } from '../../../environments/environment';
import { AuthRole } from '../../core/models/api.models';
import { AuthService } from '../../core/services/auth.service';

@Component({
  selector: 'app-login',
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
  standalone: false,
})
export class LoginPage {
  apiBaseUrl = environment.apiBaseUrl;
  role: AuthRole = 'siswa';
  email = '';
  username = '';
  password = '';
  isLoading = false;
  errorMessage = '';

  constructor(private readonly authService: AuthService, private readonly router: Router) {}

  submit(): void {
    this.errorMessage = '';
    this.isLoading = true;

    const request$ = this.role === 'admin'
      ? this.authService.loginAdmin({
          username: this.username,
          password: this.password,
          device_name: 'ionic-mobile',
        })
      : this.authService.loginStudent({
          email: this.email,
          password: this.password,
          device_name: 'ionic-mobile',
        });

    request$
      .pipe(finalize(() => (this.isLoading = false)))
      .subscribe({
        next: (session) => {
          void this.router.navigateByUrl(session.role === 'admin' ? '/admin' : '/student', { replaceUrl: true });
        },
        error: (error: HttpErrorResponse) => {
          this.errorMessage = this.resolveErrorMessage(error);
        },
      });
  }

  private resolveErrorMessage(error: HttpErrorResponse): string {
    const apiMessage = error?.error?.message;

    if (typeof apiMessage === 'string' && apiMessage.trim() !== '') {
      return `Login gagal: ${apiMessage}`;
    }

    if (error.status === 0) {
      return 'Login gagal: koneksi ke server terblokir atau backend belum bisa dijangkau dari Android.';
    }

    if (typeof error.message === 'string' && error.message.trim() !== '') {
      return `Login gagal: ${error.message}`;
    }

    return 'Login gagal: periksa kembali koneksi dan kredensial.';
  }
}

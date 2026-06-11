import { Injectable } from '@angular/core';
import { ActivatedRouteSnapshot, CanActivate, Router, RouterStateSnapshot, UrlTree } from '@angular/router';

import { AuthRole } from '../models/api.models';
import { AuthService } from '../services/auth.service';

@Injectable({
  providedIn: 'root',
})
export class AuthGuard implements CanActivate {
  constructor(private readonly authService: AuthService, private readonly router: Router) {}

  canActivate(route: ActivatedRouteSnapshot, _state: RouterStateSnapshot): boolean | UrlTree {
    const session = this.authService.session;

    if (!session) {
      return this.router.createUrlTree(['/login']);
    }

    const expectedRole = route.data['role'] as AuthRole | undefined;

    if (expectedRole && session.role !== expectedRole) {
      return this.router.createUrlTree([session.role === 'admin' ? '/admin' : '/student']);
    }

    return true;
  }
}

@Injectable({
  providedIn: 'root',
})
export class GuestGuard implements CanActivate {
  constructor(private readonly authService: AuthService, private readonly router: Router) {}

  canActivate(): boolean | UrlTree {
    const session = this.authService.session;

    if (!session) {
      return true;
    }

    return this.router.createUrlTree([session.role === 'admin' ? '/admin' : '/student']);
  }
}

# Manual Testing Instructions for Superadmin Login and Dashboard Fixes

## Overview
This document outlines manual testing steps to verify the login validation, dashboard redirect, route navigation protections, and logout flow for the Superadmin panel in QSU Virtual Tour project.

## 1. Superadmin Login Validation
- Navigate to `/login` page.
- Enter correct Superadmin credentials (Email: superadmin2025@gmail.com, Password: Super.Admin@2025).
- Submit login form.
- Verify login succeeds with redirect to `/superadmin/dashboard`.
- Try invalid credentials (wrong email or password).
- Verify error message shown and no redirect occurs.
- Test with and without "Remember me" checkbox.

## 2. Superadmin Dashboard Access
- Attempt to access `/superadmin/dashboard` URL directly when not logged in.
- Verify user is redirected to `/login`.
- After login as superadmin, verify dashboard loads with user info and menus.
- Attempt accessing other protected superadmin routes like `/superadmin/logs`, `/superadmin/manage-admins`.
- Verify access allowed only when logged in as superadmin.

## 3. Navigation and Route Protections
- Click all navigation links and menu items under superadmin panel.
- Verify all links route correctly and only accessible when logged in as superadmin.
- Attempt to access admin or user restricted URLs.
- Verify user is redirected or blocked appropriately.

## 4. Logout Flow
- From any superadmin page, click logout.
- Verify user is logged out, session invalidated, and redirected to login.
- Attempt navigating back to dashboard URLs after logout.
- Verify redirect back to login occurs.

## 5. API Endpoints (Superadmin Protected)
- Use API client (e.g., Postman) to test API endpoints under `/api` prefix with `auth` and `is_superadmin` middleware.
- Check for correct realtime data, statistics, and feedback APIs.
- Verify authorized requests succeed and unauthorized requests are rejected with 401.

## Additional Notes
- Clear browser cookies and local/session storage before testing to avoid caching issues.
- Use the `/reset-session` route to clear application sessions if needed.
- Monitor Laravel logs for any warnings or errors during testing.
- After fixing migration conflict, rerun automated tests via `php artisan test`.

---

Please perform these tests and report any issues or unexpected behavior to continue refinement.

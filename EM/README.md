# Employee Management System — Admin Portal

Built with **HTML5, CSS3, JavaScript, PHP, and MySQL** following the **MVC structure** and secure coding requirements of **Web Technology — Fall 2026 (AIUB)** (`WT_Fall2026`).

## Features (Admin Role)

- **MVC Architecture**: Clean separation into `model/`, `control/`, and `view/` directories.
- **Home Page (`view/home.php`)**: Public landing page with cookie-based visitor greeting.
- **Authentication & Sessions**:
  - Admin Registration (`view/registration.php`) with client-side JS + server-side PHP validation, unique Email & Employee ID checks, strong password policy, `password_hash()`, and validated profile photo upload.
  - Role-based Login (`view/login.php`) using `password_verify()`, `session_regenerate_id(true)`, and "Remember Email" cookie.
  - Protected admin pages with session verification and clean Logout (`control/logout_control.php`).
- **Admin Dashboard (`view/profile.php`)**: KPI cards (Total Employees, Active Staff, Departments, Monthly Payroll), department & role breakdown charts, recent employees, and activity logs.
- **Employee CRUD (`view/employees.php`, `view/employee_form.php`)**: Add, view, filter (by keyword, role, department, status), edit, activate/deactivate, and delete employees with photo uploads.
- **Department CRUD (`view/departments.php`)**: Create, edit, and delete departments with live employee count and salary totals (blocks deleting departments that still have assigned employees).
- **AJAX Live Search (`view/searchuser.php`)**: Real-time `XMLHttpRequest` JSON search against `control/searchuser_control.php` with debouncing and XSS-safe DOM rendering.
- **Workforce Reports (`view/reports.php`)**: Department-wise & role-wise headcount and payroll summaries, printable layout, and CSV export.
- **My Account (`view/viewaccount.php`)**: Update admin profile details, replace profile photo, and change password with current password verification.
- **Security Practices**:
  - Prepared statements (`mysqli::prepare`) for every database query.
  - Output escaping with `htmlspecialchars()` (`e()` helper).
  - CSRF tokens on state-changing POST forms.
  - Password hashing via `password_hash()` / `password_verify()`.
  - Strict file upload validation (extension allowlist, MIME inspection via `finfo`, 2 MB size cap, randomized filenames).
  - `.gitignore` excludes `uploads/` and `.env`.

## Setup in XAMPP

1. Start **Apache** and **MySQL** in XAMPP.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`), create or import `database.sql` (it automatically creates the `employee_management` database and sample data).
3. Open your browser at:
   ```
   http://localhost/EM/
   ```

## Default Seeded Credentials

- **Role**: Admin
- **Email**: `admin@ems.com`
- **Password**: `Admin@123`

*(Other seeded manager/accountant/employee records use password `Staff@123` for reference.)*

## Folder Structure

```text
EM/
├── index.php                 # Redirects to view/home.php
├── login.php                 # Redirects to view/login.php (legacy compatibility)
├── database.sql              # MySQL schema + seed data
├── .gitignore                # Ignores uploads/ and .env
├── model/
│   └── db.php                # Prepared-statement MySQLi data layer
├── control/
│   ├── helpers.php           # Auth, CSRF, flash, escaping, upload & validation helpers
│   ├── login_control.php
│   ├── registration_control.php
│   ├── logout_control.php
│   ├── dashboard_control.php
│   ├── employees_control.php
│   ├── departments_control.php
│   ├── searchuser_control.php # AJAX JSON endpoint
│   ├── reports_control.php    # Reports + CSV export
│   └── viewaccount_control.php
├── view/
│   ├── home.php
│   ├── login.php
│   ├── registration.php
│   ├── submit.php
│   ├── profile.php            # Admin dashboard
│   ├── employees.php
│   ├── employee_form.php
│   ├── departments.php
│   ├── searchuser.php         # AJAX live search
│   ├── reports.php
│   ├── viewaccount.php
│   └── partials/
│       ├── admin_layout_top.php
│       └── admin_layout_bottom.php
├── css/
│   └── style.css
├── js/
│   ├── validation.js
│   ├── search.js
│   └── app.js
├── image/
│   └── emp.jpg
└── uploads/
    └── .gitkeep
```

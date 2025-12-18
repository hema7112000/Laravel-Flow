# CareOff Admin Panel

## Overview
A comprehensive Laravel-based admin panel for CareOff/CareDial, a service marketplace connecting Care Seekers with Care Providers. The panel provides multi-role authentication, KYC/BGV workflow management, booking lifecycle tracking, payment/refund processing, and real-time analytics.

## Tech Stack
- **Framework**: Laravel 12 (PHP 8.4)
- **Database**: PostgreSQL (Neon-backed)
- **CSS**: Tailwind CSS (CDN for development)
- **Charts**: Chart.js
- **Icons**: Font Awesome
- **Role Management**: Spatie Laravel-Permission
- **2FA**: pragmarx/google2fa-laravel with BaconQrCode

## User Roles (4-level hierarchy)
1. **Super Admin** - Full system access, all approvals, audit log visibility
2. **Admin/Ops** - Daily operations, KYC approvals, refunds up to any amount
3. **Team Lead** - Team oversight, can approve refunds up to ₹5,000
4. **Support Executive** - Ticket handling, read-only access to most modules

## Demo Accounts
All accounts use password: `password`
- superadmin@careoff.com (Super Admin)
- admin@careoff.com (Admin)
- teamlead@careoff.com (Team Lead)
- support@careoff.com (Support Executive)

## Key Features
- **Multi-role Authentication** with role-based dashboard routing
- **Two-Factor Authentication** required for Super Admin and Admin roles
- **Context Toggle** in navbar to switch between Care Seeker and Care Provider views
- **KYC/BGV Workflow** with multi-step approval (Document upload → OCR → Face match → BGV)
- **Booking Lifecycle** with visual timeline stepper
- **Refund Approvals** with role-based thresholds (Team Lead ≤ ₹5,000, Admin/Super Admin any amount)
- **Audit Logging** for all critical actions (Bans, Refunds, Overrides)
- **Real-time Dashboard Analytics** with revenue trends and booking status charts

## Project Structure
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/           # All admin panel controllers
│   │   └── Auth/            # Login, 2FA controllers
│   └── Middleware/
│       └── EnsureTwoFactorVerified.php
├── Models/                  # Eloquent models
database/
├── migrations/              # Database schema
└── seeders/                 # Roles and demo users
resources/
└── views/
    ├── admin/               # Admin panel views
    │   ├── dashboards/      # Role-specific dashboards
    │   ├── customers/       # Customer management
    │   ├── professionals/   # Professional management
    │   ├── bookings/        # Booking management
    │   ├── refunds/         # Refund approvals
    │   ├── tickets/         # Support tickets
    │   └── audit-logs/      # Activity logs
    ├── auth/                # Login, 2FA views
    └── layouts/             # Main layout with sidebar
routes/
└── web.php                  # All routes with middleware
```

## Database Tables
- users, customers, professionals
- service_categories, bookings, booking_timelines
- payments, payouts, refunds
- support_tickets, ticket_responses
- audit_logs
- permission tables (roles, permissions, model_has_roles, etc.)

## Running the Project
The workflow runs: `php artisan serve --host=0.0.0.0 --port=5000`

## Recent Changes
- December 18, 2025: Initial project setup with complete admin panel implementation

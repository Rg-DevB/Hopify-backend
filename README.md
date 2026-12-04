![Hopify - Clinic management, made simple.](docs/brand/banner.svg)

# Hopify Backend

The API behind [Hopify](https://github.com/TheAmazingBuilder/Hopify-frontend), a multi-tenant clinic management platform. Laravel 13, PostgreSQL, one database per clinic.

Every clinic that registers gets its own database, its own subdomain and its own data. Nothing is shared between tenants except the central registry of clinics and domains. The frontend is a separate Next.js app; this repository is the engine.

## Live

- **API**: https://hopify-backend.onrender.com (health check: `/up`)
- **Frontend**: https://hopify-frontend.vercel.app

## Architecture

The codebase is organized in self-contained modules under `app/Modules/`, each following the same pattern (routes, controllers, form requests, DTOs, actions, repositories, resources, policies). Modules are auto-discovered at boot, so adding one is mostly a matter of dropping the folder in.

| Module | Responsibility |
| --- | --- |
| Foundation | Clinics (tenants), domains, users, auth, departments |
| Patient | Patient records, allergies, medical antecedents |
| Scheduling | Appointments, doctor schedules, availability |
| Clinical | Consultations, prescriptions, lab and imaging orders |
| Hospitalization | Admissions, beds, discharges |
| Pharmacy | Medications, stock, transactions |
| Billing | Invoices, payments, tariffs |
| Hr | Employees, shifts, leave requests |

Details in [docs/architecture/modular-architecture.md](docs/architecture/modular-architecture.md).

Key design choices:

- **Tenancy**: [stancl/tenancy](https://tenancyforlaravel.com) with database-per-tenant on PostgreSQL. Tenancy initializes before authentication on every route, because API tokens live in the tenant database.
- **Auth**: Laravel Sanctum. Registration happens on the central domain and provisions the clinic (database, migrations, seed data, first admin). Login happens on the clinic subdomain.
- **Authorization**: spatie/laravel-permission with UUID models, plus tenant-aware policies.
- **UUID primary keys** everywhere.

## API overview

All routes live under `/api/v1`. Central routes: clinic registration. Tenant routes (clinic subdomain + Bearer token): auth (`login`, `logout`, `me`, password reset), dashboard aggregates, patients, appointments, consultations, hospitalizations, pharmacy, billing, HR, audit logs, and the rest of the modules above.

## Getting started

Requirements: PHP 8.4, Composer, PostgreSQL.

```bash
git clone https://github.com/TheAmazingBuilder/Hopify-backend.git
cd Hopify-backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Registering a clinic through `POST /api/v1/auth/register` creates its database automatically. For local tenant subdomains, point a wildcard host (for example `*.hopify.test`) at your machine.

## Tests

```bash
php artisan test
```

The Pest suite covers auth, tenancy isolation, scheduling conflicts, dashboard aggregates, clinical workflows and more. CI runs the full suite plus `composer audit` on every push and pull request.

## Deployment

- **Temporary hosting** (Render + Neon): see [docs/deployment-render-neon.md](docs/deployment-render-neon.md). One Docker container runs the web server, queue worker and scheduler; Neon hosts the central and per-clinic databases.
- **Target hosting** (Oracle Cloud Always Free): see [docs/deployment-oracle.md](docs/deployment-oracle.md). A dedicated VM with its own PostgreSQL, wildcard DNS and nightly backups.

## License

MIT.

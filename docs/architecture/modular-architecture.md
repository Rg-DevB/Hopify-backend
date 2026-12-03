# Hopify Backend - Modular Architecture

Status: completed 2026-12-03 (branch `feature/modular-architecture`).
Reference implementation: the **Patient** module. Every module follows the same pattern.

## Module pattern

Each module lives in `app/Modules/<Module>/` and is self-contained:

```
<Module>/
  <Module>ServiceProvider.php   binds repositories, loads Routes/api.php
  Actions/                      single-purpose use cases (business logic)
  Controllers/                  thin HTTP layer (authorize, delegate, respond)
  DTOs/                         typed input contracts (fromRequest / toArray)
  Models/                       Eloquent models (UUID primary keys)
  Policies/                     spatie/permission abilities + tenant check
  Repositories/                 interface + Eloquent implementation
  Requests/                     FormRequest validation at the API boundary
  Resources/                    JSON response shape (never leak models raw)
  Routes/api.php                api/v1 routes, auth:sanctum + tenancy middleware
  Database/Factories/           model factories (tests)
```

Rules:

- Controllers never contain business logic: they authorize (Policy),
  build a DTO from the validated request, call an Action or a Repository,
  and return a Resource.
- Validation happens once, at the boundary (FormRequest). Internal code
  trusts DTO types.
- Repositories are the only place that queries Eloquent for reads/writes
  of an aggregate. Controllers depend on repository interfaces, bound in
  the module service provider.
- Policies use spatie permissions (`<resource>.<action>`) plus the shared
  `TenantAwarePolicy` trait for tenant coherence.
- Cross-module references go through models/relations only (no reaching
  into another module's controllers or repositories).

## Module registration (ADR-001)

Decision: a single auto-discovery mechanism. `bootstrap/providers.php`
registers `App\Providers\ModuleServiceProvider`, which discovers every
`app/Modules/<Module>/<Module>ServiceProvider.php` and registers it.
Adding a module = creating its folder + provider. No central list to edit,
no double registration.

## Modules

| Module | Responsibility | State |
|---|---|---|
| Foundation | Tenants, users, departments, SaaS (plans, subscriptions) | Department stack complete; SaaS models only |
| Patient | Patients, allergies, medical antecedents, insurances | Complete (reference module) |
| Scheduling | Appointments, doctor schedules | Complete |
| Hospitalization | Rooms, beds, admissions, nursing notes, doctor rounds | Complete |
| Clinical | Consultations, prescriptions, lab, imaging, medications | Complete (HTTP layer added 2026-12-03) |
| Hr | Employees, shifts, leave requests | Complete (built 2026-12-03) |
| Pharmacy | Medication inventory, stock transactions, drug interactions | Complete (built 2026-12-03) |
| Billing | Tariffs, invoices, payments, insurance claims | Complete (built 2026-12-03) |

The former `Doctor` module was an empty shell (provider only, zero
references in the codebase) and was removed. Doctors are `Employee`
records with `role_type = doctor`; their schedules live in Scheduling.

## Tenancy

- stancl/tenancy, one database per tenant, tenant identified by domain.
- Application tenant model: `App\Modules\Foundation\Models\Tenant`
  (extends Stancl's, implements `TenantWithDatabase`, declares the real
  `tenants` table columns via `getCustomColumns()`, factory support).
- `Patient` additionally carries a `tenant_id` column + the shared
  `BelongsToTenant` trait (global scope + auto-assign), as designed in
  the original module and asserted by its tests.
- Tenant routes run behind `InitializeTenancyByDomain` +
  `PreventAccessFromCentralDomains` + `auth:sanctum`.

## API conventions

- Base path `/api/v1`, JSON only, UUID identifiers everywhere.
- Success: Resource / ResourceCollection (`data` wrapper, pagination
  `links`/`meta` on lists).
- Errors: Laravel defaults - 404 `{"message": "..."}`, 422 validation
  errors per field, 403 from policies, 401 unauthenticated.
- State-changing sub-actions are explicit POST endpoints
  (`/appointments/{uuid}/confirm`, `/prescriptions/{uuid}/dispense`,
  `/leave-requests/{uuid}/approve`, ...).

## Permissions

Permission strings used by policies are seeded by
`database/seeders/ModulePermissionSeeder.php` (all modules except
Clinical) and `database/seeders/ClinicalPermissionSeeder.php`.
Run them inside a tenant context after creating roles.

## Known remaining work (out of scope of the architecture completion)

1. **Authentication API** - Sanctum is configured and routes are
   protected, but there is no login/register/token endpoint yet.
2. **Frontend wiring** - Hopify-frontend still uses placeholder
   Supabase clients; it must be switched to this API.
3. **Security** - `Hopify-frontend/.env.local` was committed to a
   public repo: rotate the exposed keys and purge the file/history.
4. **CI** - add a workflow running `php artisan test` (only CodeQL
   exists today, and it does not cover PHP).
5. `README.md` is still the default Laravel README; `ok.md` at the
   repo root is a stray migration dump to remove.

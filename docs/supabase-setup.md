# Supabase setup for Hopify backend

Production database: **Supabase** (PostgreSQL), same as Gaia and
Promethe. Tenancy model: **one schema per tenant** inside the single
Supabase database (Stancl `PostgreSQLSchemaManager`, configured in
`config/tenancy.php`). Central tables (tenants, domains) live in the
`public` schema; each clinic gets its own schema (`tenant<uuid>`).

Local development and tests keep using sqlite files, nothing changes
there.

## Steps (operator)

1. In the Supabase dashboard (organization *TheAmazingBuilder's
   Org*), create a new project named **Hopify**, region
   **ca-central-1** (same as Gaia/Promethe). Save the database
   password in your password manager.
2. In the project, open **Connect** (top bar) and copy the
   **Session pooler** connection parameters (port **5432**).
   Do not use the Transaction pooler (6543): tenancy switches
   `search_path` per connection, which requires session mode.
3. In the backend `.env` (never committed), set:

   ```env
   DB_CONNECTION=pgsql
   DB_HOST=aws-0-ca-central-1.pooler.supabase.com
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres.<project-ref>
   DB_PASSWORD=<database password>
   DB_SSLMODE=require
   TENANT_DOMAIN_SUFFIX=<your platform domain>
   ```

4. Run the central migrations once:

   ```bash
   php artisan migrate
   ```

   Tenant schemas are created, migrated and seeded automatically
   when a clinic registers through `POST /api/v1/auth/register`.

## Security notes

- The frontend never talks to Supabase directly: it only calls the
  Laravel API. No Supabase key (anon or service role) belongs in
  the frontend `.env`.
- Laravel connects with the `postgres` role, which bypasses RLS.
  Tenant isolation is enforced by the application (schema
  switching + tenant scoping), which is the Stancl model. Do not
  enable the Supabase Data API (PostgREST) exposure for tenant
  schemas; if you ever do, RLS policies must be added first.
- Rotate the database password if it ever leaks; update `.env`
  accordingly.

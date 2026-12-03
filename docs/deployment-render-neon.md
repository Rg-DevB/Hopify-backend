# Hopify backend - Render (free) + Neon PostgreSQL

Temporary production setup while Oracle Cloud is not available.
**Multi-tenancy is unchanged**: stancl/tenancy creates one
PostgreSQL database per clinic on demand. Neon allows multiple
databases inside one project and the owner role can run
CREATE DATABASE, which is exactly what tenancy needs.

## 1. Create the Neon project

1. Go to https://console.neon.tech and sign in with GitHub.
2. Create a project named **Hopify**, region **AWS US East (N. Virginia)**
   (same region as Render Virginia and Vercel iad1 = low latency).
3. Neon shows a connection string like
   `postgresql://neondb_owner:<password>@ep-xxx.us-east-1.aws.neon.tech/neondb?sslmode=require`.
   Keep it for step 3. **Never paste it in chat** - it goes directly
   into Render's environment variables.
4. The default database `neondb` becomes the **central** database
   (tenants table, domains). Tenant databases are created
   automatically at clinic registration.

## 2. Create the Render web service

1. Go to https://dashboard.render.com and sign in with GitHub.
2. New > Web Service > connect the repository
   **TheAmazingBuilder/Hopify-backend**.
3. Settings: Runtime **Docker**, Branch **feature-hopify**,
   Region **Virginia**, Instance type **Free**.
   (Render reads `render.yaml` from the repo root.)
4. Create the service. The first build takes a few minutes.

## 3. Environment variables (Render dashboard > Environment)

| Variable | Value |
| --- | --- |
| APP_KEY | generate locally: `php artisan key:generate --show` |
| APP_URL | `https://hopify-backend.onrender.com` (your Render URL) |
| FRONTEND_URL | your Vercel frontend URL |
| DB_HOST | from the Neon string (`ep-xxx...neon.tech`) |
| DB_DATABASE | `neondb` |
| DB_USERNAME | `neondb_owner` |
| DB_PASSWORD | from the Neon string |
| TENANT_DOMAIN_SUFFIX | see step 4 |

Fixed values (already in render.yaml): DB_CONNECTION=pgsql,
DB_PORT=5432, DB_SSLMODE=require, QUEUE_CONNECTION=database,
CACHE_STORE=database, SESSION_DRIVER=database.

## 4. Tenant subdomains (important)

Tenancy is by domain: each clinic lives on
`<slug>.<TENANT_DOMAIN_SUFFIX>`. The free `*.onrender.com`
subdomain does **not** support clinic subdomains, so:

- **Without a custom domain**, only central endpoints work
  (health check `/up`, clinic registration). Clinic logins need
  a resolvable tenant domain.
- **With your own domain** (recommended): in Render, add the
  custom domains `api.<domain>` and `*.api.<domain>`, create the
  matching DNS records (CNAME wildcard), and set
  TENANT_DOMAIN_SUFFIX=`api.<domain>`. HTTPS is automatic.

## 5. Queue worker and scheduler

Render's free tier has no separate worker/cron services, so the
Docker image runs three processes under supervisord: Apache,
`queue:work`, and a scheduler loop (`schedule:run` every minute).
When the free service sleeps (15 min without traffic), everything
sleeps; the next request wakes it and queued jobs drain.

Optional keep-alive: a free pinger (e.g. cron-job.org) hitting
`https://<service>.onrender.com/up` every 10-14 minutes keeps the
service awake (750 free hours cover one always-on service) and
removes cold starts.

## 6. Frontend wiring (Vercel)

Set in the Hopify-frontend Vercel project:

- `NEXT_PUBLIC_API_URL=https://<your-api-domain>`
- `NEXT_PUBLIC_SITE_URL=https://<your-frontend-domain>`

Tenant calls go to `https://<slug>.<api-domain>` automatically.

## 7. Verify

1. `https://<service>.onrender.com/up` returns 200.
2. `POST /api/v1/auth/register` on the central domain creates a
   clinic (tenant + database + admin user + token).
3. With a wildcard domain: login on `https://<slug>.api.<domain>`
   and check `/api/v1/auth/me`.

## Limits to keep in mind

- Neon free: 0.5 GB storage total (all clinic databases), compute
  suspends when idle (few seconds to wake).
- Render free: service sleeps after 15 min idle without a pinger.
- This setup is for development/demo. The long-term target stays
  Oracle Cloud (see docs/deployment-oracle.md): same code, same
  tenancy, own PostgreSQL server.

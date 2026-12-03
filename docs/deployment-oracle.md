# Hopify backend - deployment on Oracle Cloud Always Free

Decision (2026-12-03): the Hopify backend runs on an Oracle Cloud
Always Free VM with its own PostgreSQL server. Reason: Hopify is
multi-tenant (stancl/tenancy) and needs one database per clinic,
created on demand - something managed single-database hosts
(Supabase) cannot do. The frontend stays on Vercel.

## 1. Create the Oracle Cloud account (operator step)

1. Sign up at https://www.oracle.com/cloud/free/ (a credit card is
   required for identity verification; Always Free resources are
   not charged).
2. Choose the home region **Canada Southeast (Montreal)** or
   **Canada Southeast (Toronto)** - closest to our users and to
   Vercel's US East functions.

## 2. Create the VM

1. Compute > Instances > Create instance.
2. Image: **Ubuntu 24.04 LTS**.
3. Shape: **VM.Standard.A1.Flex** (ARM, Always Free eligible),
   2-4 OCPU / 12-24 GB RAM. If ARM capacity is unavailable, retry
   later or use VM.Standard.E2.1.Micro (x86, 1 GB RAM - tight).
4. Add your SSH public key.
5. Networking: keep the default VCN. Then open the ports in the
   security list of the subnet: **22, 80, 443** (ingress, 0.0.0.0/0).

## 3. Provision the server

SSH into the VM, clone this repo, then run the provisioning script:

```bash
sudo bash deploy/oracle/setup-server.sh
```

It installs PHP 8.4 (FPM + extensions), Nginx, PostgreSQL, Redis,
Composer, Node.js, Certbot, UFW and Fail2ban, and creates the
PostgreSQL role `hopify` with the **CREATEDB** privilege plus the
central database `hopify_central`.

## 4. DNS and HTTPS (wildcard)

Tenancy is by domain: each clinic lives on
`<slug>.api.<your-domain>`. You need:

- DNS records: `api.<domain>` A -> VM public IP, and
  `*.api.<domain>` A -> VM public IP.
- A wildcard Let's Encrypt certificate (DNS-01 challenge):

```bash
sudo certbot certonly --manual --preferred-challenges dns \
  -d api.<domain> -d '*.api.<domain>'
```

Then install `deploy/oracle/nginx-hopify.conf` as the Nginx site
(replace the example domain), and reload Nginx.

## 5. Application setup

```bash
cd /var/www/hopify
cp .env.production.example .env   # fill in DB password, APP_URL, FRONTEND_URL, mailer
php artisan key:generate
sudo bash deploy/oracle/deploy.sh
```

`deploy.sh` installs dependencies, builds assets, runs central
and tenant migrations, and caches config/routes/views.

## 6. Queue worker and scheduler

```bash
sudo cp deploy/oracle/hopify-queue.service /etc/systemd/system/
sudo systemctl enable --now hopify-queue
```

Scheduler (crontab of www-data):

```cron
* * * * * cd /var/www/hopify && php artisan schedule:run >> /dev/null 2>&1
```

## 7. Backups

Nightly dump of the central database and every tenant database
(root crontab):

```cron
15 2 * * * /var/www/hopify/deploy/oracle/backup.sh
```

Dumps land in `/var/backups/hopify` with 14-day rotation. Copy
them off-box regularly (object storage or another machine).

## 8. Frontend wiring (Vercel)

Set in the Vercel project (Hopify-frontend):

- `NEXT_PUBLIC_API_URL=https://api.<domain>`
- `NEXT_PUBLIC_SITE_URL=https://<frontend-domain>`

Tenant calls go to `https://<slug>.api.<domain>` automatically.

## Notes

- The app DB user must keep CREATEDB: tenancy creates one
  database per clinic at registration.
- Keep the VM patched (`apt-get upgrade` regularly) and watch
  disk usage: every clinic adds a database.
- Oracle may reclaim completely idle Always Free instances; a
  running API with traffic is not idle.

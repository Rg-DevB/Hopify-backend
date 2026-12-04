#!/usr/bin/env bash
# Hopify - nightly PostgreSQL backup (central + every tenant DB).
# Cron example (root): 15 2 * * * /var/www/hopify/deploy/oracle/backup.sh
set -euo pipefail

BACKUP_DIR="/var/backups/hopify"
RETENTION_DAYS=14
STAMP="$(date +%Y%m%d-%H%M%S)"
DB_USER="hopify"

mkdir -p "${BACKUP_DIR}"

# Every database owned by the app user (central + tenants).
DATABASES="$(sudo -u postgres psql -Atc "SELECT datname FROM pg_database WHERE datdba = (SELECT oid FROM pg_roles WHERE rolname='${DB_USER}') AND datname NOT IN ('postgres','template0','template1');")"

for db in ${DATABASES}; do
  echo "Backing up ${db}"
  sudo -u postgres pg_dump -Fc "${db}" > "${BACKUP_DIR}/${db}-${STAMP}.dump"
done

find "${BACKUP_DIR}" -name "*.dump" -mtime "+${RETENTION_DAYS}" -delete
echo "Backups done in ${BACKUP_DIR} (retention ${RETENTION_DAYS} days)."

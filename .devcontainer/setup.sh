#!/usr/bin/env bash
set -euo pipefail

REPO_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$REPO_ROOT"

echo "[SIM SMKN 1 Masbagik] Menyiapkan MariaDB & database..."
service mariadb start >/dev/null 2>&1 || true

for _ in $(seq 1 30); do
  if mysqladmin ping --silent >/dev/null 2>&1; then
    break
  fi
  sleep 1
done

mysql -u root <<'SQL'
CREATE DATABASE IF NOT EXISTS `db_sim_smkn1masbagik`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'sim_user'@'localhost' IDENTIFIED BY 'sim_masbagik_2026';
CREATE USER IF NOT EXISTS 'sim_user'@'127.0.0.1' IDENTIFIED BY 'sim_masbagik_2026';
GRANT ALL PRIVILEGES ON `db_sim_smkn1masbagik`.* TO 'sim_user'@'localhost';
GRANT ALL PRIVILEGES ON `db_sim_smkn1masbagik`.* TO 'sim_user'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

TABLE_COUNT="$(mysql -u root -N -B -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='db_sim_smkn1masbagik' AND table_name='users';")"
if [ "${TABLE_COUNT:-0}" -eq 0 ]; then
  if [ -f "$REPO_ROOT/database/db_sim_smkn1masbagik.sql" ]; then
    echo "[SIM SMKN 1 Masbagik] Mengimpor skema & data demo (database/db_sim_smkn1masbagik.sql)..."
    mysql -u root db_sim_smkn1masbagik < "$REPO_ROOT/database/db_sim_smkn1masbagik.sql"
  fi
fi

if [ -n "${CODESPACE_NAME:-}" ]; then
  BASE_URL="https://${CODESPACE_NAME}-8080.${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN:-app.github.dev}/"
else
  BASE_URL="http://localhost:8080/"
fi

if [ ! -f "$REPO_ROOT/.env" ]; then
  ENC_KEY="$(php -r 'echo bin2hex(random_bytes(32));')"
  CRON_TOK="$(php -r 'echo bin2hex(random_bytes(16));')"
  cat <<EOF > "$REPO_ROOT/.env"
CI_ENVIRONMENT = production

app.baseURL = '${BASE_URL}'
app.indexPage = ''
app.appTimezone = 'Asia/Makassar'

encryption.key = 'hex2bin:${ENC_KEY}'
sim.cronToken = '${CRON_TOK}'
sim.demoMode = true

database.default.hostname = '127.0.0.1'
database.default.database = 'db_sim_smkn1masbagik'
database.default.username = 'sim_user'
database.default.password = 'sim_masbagik_2026'
database.default.DBDriver = 'MySQLi'
database.default.DBPrefix = ''
database.default.port = 3306
EOF
fi

mkdir -p "$REPO_ROOT/writable/cache" "$REPO_ROOT/writable/logs" "$REPO_ROOT/writable/session" "$REPO_ROOT/writable/uploads"
touch "$REPO_ROOT/writable/.installed"
chmod -R a+rwX "$REPO_ROOT/writable"

echo "[SIM SMKN 1 Masbagik] Setup selesai."

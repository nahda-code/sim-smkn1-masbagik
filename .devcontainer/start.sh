#!/usr/bin/env bash
set -euo pipefail

REPO_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$REPO_ROOT"

if [ ! -f "$REPO_ROOT/.env" ] || [ ! -f "$REPO_ROOT/writable/.installed" ]; then
  bash "$REPO_ROOT/.devcontainer/setup.sh"
fi

service mariadb status >/dev/null 2>&1 || service mariadb start >/dev/null 2>&1

if [ -n "${CODESPACE_NAME:-}" ]; then
  BASE_URL="https://${CODESPACE_NAME}-8080.${GITHUB_CODESPACES_PORT_FORWARDING_DOMAIN:-app.github.dev}/"
  sed -i "s|^app\.baseURL = .*|app.baseURL = '${BASE_URL}'|" "$REPO_ROOT/.env"
else
  BASE_URL="http://localhost:8080/"
fi

ln -sfn "$REPO_ROOT" /var/www/sim-smkn1-masbagik
chmod -R a+rwX "$REPO_ROOT/writable"

service apache2 restart >/dev/null 2>&1 || service apache2 start >/dev/null 2>&1

echo ""
echo "================================================================="
echo "  SIM SMKN 1 Masbagik (CodeIgniter 4.7) SUDAH BERJALAN!"
echo "================================================================="
echo "  URL Aplikasi : ${BASE_URL}"
echo "  Portal Izin  : ${BASE_URL}presensi/izin-ortu"
echo "  Akun Demo    : admin / piket / walikelas / guruwali / kesiswaan"
echo "                 bk / kurikulum / sarpras / perpus / kepsek / asesor"
echo "  Password     : Sim12345!"
echo "================================================================="
echo ""

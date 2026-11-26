#!/usr/bin/env bash
set -Eeuo pipefail

if (( EUID != 0 )); then
  echo "Exécuter avec sudo : sudo bash $0" >&2
  exit 1
fi

if [[ ! -r /etc/os-release ]]; then
  echo "Impossible de détecter le système." >&2
  exit 1
fi
source /etc/os-release
if [[ "${ID:-}" != "debian" ]]; then
  echo "Ce script est réservé à Debian (détecté : ${PRETTY_NAME:-inconnu})." >&2
  exit 1
fi

LOG="/var/log/update-nginx-php-$(date +%Y%m%d-%H%M%S).log"
exec > >(tee -a "$LOG") 2>&1
trap 'echo "ERREUR ligne $LINENO. Consulter $LOG" >&2' ERR

echo "=== $(date -Is) | ${PRETTY_NAME} | $(hostname -f 2>/dev/null || hostname) ==="
echo "Journal : $LOG"
echo "=== Paquets NGINX/PHP installés avant ==="
dpkg-query -W -f='${binary:Package} ${Version}\n' 'nginx*' 'php*' 2>/dev/null | grep -E '^(nginx|php)' || true

echo "=== Mise à jour des index APT ==="
apt-get update

mapfile -t PACKAGES < <(dpkg-query -W -f='${binary:Package} ${db:Status-Abbrev}\n' 'nginx*' 'php*' 2>/dev/null | awk '$2 ~ /^ii/ && $1 ~ /^(nginx|php)/ {print $1}' | sort -u)
if (( ${#PACKAGES[@]} == 0 )); then
  echo "Aucun paquet NGINX/PHP installé via APT : aucune modification."
  exit 0
fi

echo "=== Simulation de mise à jour ==="
apt-get -s install --only-upgrade "${PACKAGES[@]}"

if [[ "${1:-}" != "--apply" ]]; then
  echo
  echo "Mode audit uniquement. Pour appliquer : sudo bash $0 --apply"
  exit 0
fi

echo "=== Installation des mises à jour (sans nouveau paquet, ni suppression) ==="
apt-get install -y --only-upgrade --no-remove "${PACKAGES[@]}"

echo "=== Redémarrage des services PHP-FPM actifs ==="
while IFS= read -r service; do
  [[ -n "$service" ]] || continue
  echo "Redémarrage : $service"
  systemctl restart "$service"
done < <(systemctl list-units --type=service --state=running --no-legend --plain 'php*-fpm.service' | awk '{print $1}')

echo "=== Vérification et rechargement NGINX ==="
if command -v nginx >/dev/null 2>&1; then
  nginx -t
  if systemctl is-active --quiet nginx.service; then
    systemctl reload nginx.service
  else
    echo "NGINX non actif : aucun démarrage forcé."
  fi
fi

echo "=== Versions après mise à jour ==="
dpkg-query -W -f='${binary:Package} ${Version}\n' 'nginx*' 'php*' 2>/dev/null | grep -E '^(nginx|php)' || true

echo "=== Services en échec ==="
systemctl --failed --no-pager || true

echo "=== Terminé. Journal : $LOG ==="
if [[ -f /var/run/reboot-required ]]; then
  echo "ATTENTION : un redémarrage du serveur est requis pour d'autres mises à jour système."
fi

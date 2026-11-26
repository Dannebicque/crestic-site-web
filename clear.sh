#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="/home/dannebicque/public_html/crestic"
LOG_DIR="$PROJECT_DIR/var/log"
DAYS=2

# Sécurité : vérifier que le dossier existe
if [ ! -d "$LOG_DIR" ]; then
  echo "Dossier introuvable : $LOG_DIR"
  exit 1
fi

# Supprime les fichiers logs de plus de J-2
find "$LOG_DIR" \
  -type f \
  -name "*.log" \
  -mtime +"$DAYS" \
  -print \
  -delete


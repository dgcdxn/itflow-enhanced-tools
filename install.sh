#!/usr/bin/env bash
set -euo pipefail

read -rp "Introdu calea catre radacina ITFlow: " ITFLOW_PATH

if [ ! -d "$ITFLOW_PATH/modules" ]; then
    echo "Director invalid. Nu pare o instalare ITFlow."
    exit 1
fi

mkdir -p "$ITFLOW_PATH/modules/unified_intake"
mkdir -p "$ITFLOW_PATH/modules/system_backup"

cp -r modules/unified_intake/* "$ITFLOW_PATH/modules/unified_intake/"
cp -r modules/system_backup/* "$ITFLOW_PATH/modules/system_backup/"

mkdir -p "$ITFLOW_PATH/modules/system_backup/backups"
mkdir -p "$ITFLOW_PATH/modules/system_backup/data"

chmod -R 755 "$ITFLOW_PATH/modules/system_backup/backups"
chmod -R 755 "$ITFLOW_PATH/modules/system_backup/data"

echo "Instalare finalizata."
echo "Adauga in crontab:"
echo "* * * * * /usr/bin/php $ITFLOW_PATH/modules/system_backup/cron_runner.php"

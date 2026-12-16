#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/../.."

MYSQL="/opt/lampp/bin/mysql"
DATABASE="dpzmfuyf_school"

if [[ ! -x "$MYSQL" ]]; then
    echo "Error: MySQL executable not found at $MYSQL" >&2
    exit 1
fi

"$MYSQL" -uroot "$DATABASE" < database/seeds/examination_features.sql

echo "Examination feature seeder completed successfully."

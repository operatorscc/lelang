#!/bin/bash

# This script runs the database migrations for the auction website.

# Load environment variables from .env file
if [ -f .env ]; then
    export $(cat .env | xargs)
fi

# Database connection settings
DB_HOST=${DB_HOST:-localhost}
DB_USER=${DB_USER:-root}
DB_PASS=${DB_PASS:-password}
DB_NAME=${DB_NAME:-auction_db}

# Run migrations
echo "Running migrations..."

for migration in database/migrations/*.sql; do
    echo "Executing $migration..."
    mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < "$migration"
done

echo "Migrations completed."
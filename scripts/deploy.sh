#!/bin/bash

# This script deploys the Shopee-like auction PHP application.

# Define variables
APP_DIR="/path/to/shopee-like-auction-php"
PUBLIC_DIR="$APP_DIR/public"
DEPLOY_DIR="/var/www/html/shopee-like-auction-php"

# Copy application files to the deployment directory
echo "Deploying application files..."
rsync -av --exclude='*.git*' $APP_DIR/ $DEPLOY_DIR/

# Set permissions
echo "Setting permissions..."
chown -R www-data:www-data $DEPLOY_DIR
find $DEPLOY_DIR -type d -exec chmod 755 {} \;
find $DEPLOY_DIR -type f -exec chmod 644 {} \;

# Run database migrations
echo "Running database migrations..."
cd $DEPLOY_DIR/database/migrations
for migration in *.sql; do
    mysql -u username -p database_name < "$migration"
done

# Seed the database
echo "Seeding the database..."
mysql -u username -p database_name < "$DEPLOY_DIR/database/seeds/seed_sample_data.sql"

# Clear cache (if applicable)
# echo "Clearing cache..."
# php $DEPLOY_DIR/artisan cache:clear

echo "Deployment completed successfully!"
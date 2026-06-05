#!/bin/sh

# Write .env from environment variables injected by Docker
printenv | grep -E '^(APP_|DB_|LOG_|SESSION_|QUEUE_|CACHE_|FILESYSTEM_|MAIL_|VITE_)' > /var/www/html/.env

# Run migrations
if [ "$APP_ENV" = "local" ]; then
    php /var/www/html/artisan migrate:fresh --seed --force
else
    php /var/www/html/artisan migrate --force
fi

# Start supervisor
/usr/bin/supervisord -n -c /etc/supervisor/conf.d/supervisord.conf

# Multi-stage build for Laravel 11 with MySQL support on Railway

# Stage 1: Build stage
FROM php:8.1-fpm-alpine as builder

# Install system dependencies
RUN apk add --no-cache \
    build-base \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    postgresql-dev \
    mysql-client \
    git \
    curl \
    npm

# Install PHP extensions for MySQL
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install -j$(nproc) \
    gd \
    pdo \
    pdo_mysql \
    zip \
    bcmath \
    ctype \
    json \
    tokenizer \
    xml \
    mbstring

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /app

# Copy project files
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Install Node dependencies and build assets
RUN npm ci && npm run build

# Stage 2: Runtime stage
FROM php:8.1-fpm-alpine

# Install runtime dependencies only
RUN apk add --no-cache \
    freetype \
    libjpeg-turbo \
    libpng \
    libzip \
    postgresql-libs \
    mysql-client \
    nginx \
    supervisor \
    curl

# Install PHP extensions for MySQL
RUN docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install -j$(nproc) \
    gd \
    pdo \
    pdo_mysql \
    zip \
    bcmath \
    ctype \
    json \
    tokenizer \
    xml \
    mbstring

# Set working directory
WORKDIR /app

# Copy from builder
COPY --from=builder /app .

# Create necessary directories
RUN mkdir -p /app/storage/logs \
    /app/storage/app/public \
    /app/bootstrap/cache && \
    chown -R www-data:www-data /app

# Copy nginx configuration
RUN mkdir -p /etc/nginx/conf.d
COPY <<EOF /etc/nginx/conf.d/default.conf
server {
    listen 8080;
    server_name _;
    root /app/public;
    index index.php index.html;

    client_max_body_size 50M;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location ~ \.php\$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

# Copy supervisor configuration
RUN mkdir -p /etc/supervisor/conf.d
COPY <<EOF /etc/supervisor/conf.d/laravel.conf
[program:laravel-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /app/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
stopasgroup=true
stopwaitsecs=10
redirect_stderr=true
stdout_logfile=/app/storage/logs/queue.log
numprocs=1

[program:php-fpm]
command=/usr/local/sbin/php-fpm
autostart=true
autorestart=true
stopwaitsecs=10
redirect_stderr=true
stdout_logfile=/app/storage/logs/php-fpm.log

[program:nginx]
command=/usr/sbin/nginx -g "daemon off;"
autostart=true
autorestart=true
stopasgroup=true
redirect_stderr=true
stdout_logfile=/app/storage/logs/nginx.log
EOF

# Set permissions
RUN chown -R www-data:www-data /app/storage \
    && chmod -R 755 /app/storage

# Expose port
EXPOSE 8080

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=40s --retries=3 \
    CMD curl -f http://localhost:8080/health || exit 1

# Start application
CMD ["sh", "-c", "php artisan migrate --force && supervisord -c /etc/supervisor/supervisord.conf"]

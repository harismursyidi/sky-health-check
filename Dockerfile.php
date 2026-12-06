FROM php:8.2-fpm

# Install PHP extensions needed by tools
RUN apt-get update && apt-get install -y \
    ca-certificates \
    whois \
    traceroute \
    netbase \
    libsqlite3-dev \
    libcurl4-openssl-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd sockets pdo pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# PHP config tweaks
RUN echo "upload_max_filesize = 10M\npost_max_size = 10M\nmemory_limit = 128M" > /usr/local/etc/php/conf.d/custom.ini

# PHP-FPM: tune for concurrency
RUN echo "pm = dynamic\npm.max_children = 40\npm.start_servers = 4\npm.min_spare_servers = 2\npm.max_spare_servers = 8\npm.max_requests = 500" > /usr/local/etc/php-fpm.d/zz-tuning.conf

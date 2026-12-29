FROM php:8.3-apache-bookworm

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
    mariadb-server \
    mariadb-client \
    libicu-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    libzip-dev \
    git \
    curl \
    unzip \
    ca-certificates \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" intl mysqli pdo_mysql gd zip opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

RUN { \
      echo "date.timezone = Asia/Makassar"; \
      echo "upload_max_filesize = 10M"; \
      echo "post_max_size = 12M"; \
      echo "memory_limit = 256M"; \
    } > /usr/local/etc/php/conf.d/sim-masbagik.ini

RUN echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && printf "Listen 8080\n" > /etc/apache2/ports.conf \
    && cat <<'EOF' > /etc/apache2/sites-available/000-default.conf
<VirtualHost *:8080>
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/sim-smkn1-masbagik/public

    SetEnvIf X-Forwarded-Proto "https" HTTPS=on

    <Directory /var/www/sim-smkn1-masbagik/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        DirectoryIndex index.php index.html
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

EXPOSE 8080

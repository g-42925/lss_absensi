FROM php:8.2-apache

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN apt-get update && apt-get install -y \
    unzip \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite env headers

RUN echo 'ServerName localhost' >> /etc/apache2/apache2.conf

RUN printf '<Directory /var/www/html>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n' > /etc/apache2/conf-available/ci3.conf \
    && a2enconf ci3

WORKDIR /var/www/html

# Copy seluruh source code ke dalam image
COPY . .

# Install Composer dependencies (jika ada composer.json)
RUN if [ -f composer.json ]; then composer install --no-dev --optimize-autoloader --no-interaction; fi

# Buat direktori writable yang dibutuhkan CI3
RUN mkdir -p application/logs \
        application/cache/sessions \
        assets/uploads

# Set ownership ke www-data agar Apache bisa baca & tulis
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 application/logs \
                    application/cache \
                    assets/uploads

EXPOSE 80
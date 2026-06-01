FROM php:8.2-apache

# Install system dependencies and PHP MongoDB Extension
RUN apt-get update && apt-get install -y \
    libssl-dev \
    unzip \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy application source code
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Install composer dependencies if composer.json exists
RUN if [ -f composer.json ]; then \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer && \
    composer install --no-dev --optimize-autoloader; \
    fi

# Set proper permissions for Apache
RUN chown -R www-data:www-data /var/www/html/

# Expose port 80
EXPOSE 80

FROM php:7.2-apache

# Install required extensions
RUN docker-php-ext-install mysqli

# Create session save path directory
RUN mkdir -p /var/lib/php/sessions \
    && chown -R www-data:www-data /var/lib/php/sessions \
    && chmod -R 700 /var/lib/php/sessions

# Configure PHP session save path
RUN echo "session.save_path = '/var/lib/php/sessions'" >> /usr/local/etc/php/conf.d/session.ini

# Copy project files
COPY . /var/www/html

# Set working directory
WORKDIR /var/www/html

# Enable Apache rewrite module
RUN a2enmod rewrite

# Set correct permissions for the web directory
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

RUN apt update \
    && apt install nano -y


FROM php:8.3-apache

RUN docker-php-ext-install mysqli \
 && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
RUN echo 'Listen ${PORT}' > /etc/apache2/ports.conf

# Vercel provides PORT; 80 is the fallback.
ENV PORT=80

COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploaded_img \
 && chown -R www-data:www-data /var/www/html/uploaded_img

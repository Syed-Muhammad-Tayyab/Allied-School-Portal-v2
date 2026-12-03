# Allied School Portal — PHP 8.2 + Apache image
# Developed by Syed Muhammad Tayyab
FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
 && a2enmod headers rewrite deflate \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && { echo 'upload_max_filesize=16M'; echo 'post_max_size=24M'; echo 'expose_php=Off'; } > /usr/local/etc/php/conf.d/allied.ini

COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html/uploads

HEALTHCHECK --interval=30s --timeout=5s --retries=5 CMD curl -fs http://localhost/api/health.php || exit 1

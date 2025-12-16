FROM php:8.2-apache

# Installer et activer mysqli
RUN docker-php-ext-install mysqli

# Enable mod_rewrite
RUN a2enmod rewrite

# Allow .htaccess to use RewriteEngine
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Dossier de travail
WORKDIR /var/www/html

# Donner les droits à www-data sur le dossier web
RUN chown -R www-data:www-data /var/www/html \
      && chmod -R 775 /var/www/html
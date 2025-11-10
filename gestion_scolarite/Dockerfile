# Utiliser l'image officielle PHP avec Apache
FROM php:8.2-apache

# Installer les extensions nécessaires (ex: mysqli et pdo_mysql)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copier le code de ton projet dans le conteneur

# Donner les droits nécessaires
RUN chown -R www-data:www-data /var/www/html

# Exposer le port 80
EXPOSE 80

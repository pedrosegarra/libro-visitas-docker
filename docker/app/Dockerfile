# Imagen del servidor de aplicaciones (PHP-FPM)
FROM php:8.3-fpm-alpine

# PHP-FPM borra las variables de entorno por defecto: así le llega TITULO
RUN printf '[www]\nclear_env = no\n' > /usr/local/etc/php-fpm.d/zz-entorno.conf

# Hora de España en las fechas de los mensajes
RUN printf 'date.timezone = Europe/Madrid\n' > /usr/local/etc/php/conf.d/zona-horaria.ini

# Carpeta de datos. Al crear el volumen vacío, Docker copia este dueño
RUN mkdir -p /var/www/datos && chown www-data:www-data /var/www/datos

WORKDIR /var/www/html

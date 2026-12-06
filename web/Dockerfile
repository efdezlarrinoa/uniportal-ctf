# Usamos PHP 7.4 con Apache (simulando un servidor sin actualizar)
FROM php:7.4-apache

# Instalamos la extensión mysqli para que PHP pueda hablar con MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Creamos las flags típicas de Hack The Box
RUN echo "FLAG{un1p0rt4l_w3b_pwn3d}" > /var/www/user.txt
RUN echo "FLAG{un1p0rt4l_r00t_pwn3d}" > /root/root.txt

# Ajustamos los permisos del servidor web
RUN chown -R www-data:www-data /var/www/html/
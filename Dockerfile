FROM php:8.2-apache

# Copy source code ke dalam container
COPY . /var/www/html/

# Install PDO MySQL untuk koneksi database
RUN docker-php-ext-install pdo pdo_mysql

# Aktifkan mod_rewrite untuk routing .htaccess
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Atur permission
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

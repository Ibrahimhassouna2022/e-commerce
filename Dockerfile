FROM php:8.3-apache

# تثبيت المكتبات المطلوبة
RUN apt-get update \
    && apt-get install -y git curl unzip zip libzip-dev libpng-dev \
    && rm -rf /var/lib/apt/lists/*

# تثبيت إضافات PHP
RUN docker-php-ext-install pdo pdo_mysql mbstring zip gd

# تفعيل mod_rewrite
RUN a2enmod rewrite

# تغيير Apache DocumentRoot إلى public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# مجلد المشروع
WORKDIR /var/www/html

# نسخ ملفات المشروع
COPY . .

# تثبيت Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# تثبيت الحزم
RUN composer install --no-dev --optimize-autoloader

# صلاحيات Laravel
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]
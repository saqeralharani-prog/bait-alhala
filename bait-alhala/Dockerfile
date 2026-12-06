FROM php:8.2-apache
# Render يمرر المنفذ عبر المتغير PORT (الافتراضي 10000)
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf \
 && echo "date.timezone=Asia/Riyadh" > /usr/local/etc/php/conf.d/tz.ini
COPY . /var/www/html/
EXPOSE 10000

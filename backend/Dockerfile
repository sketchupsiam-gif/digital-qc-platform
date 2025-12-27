FROM php:8.2-apache

# ติดตั้ง Extension ที่จำเป็นสำหรับ MySQL และการจัดการรูปภาพ (เผื่อถ่ายรูป QC)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# เปิดใช้งาน mod_rewrite ของ Apache (สำคัญมากสำหรับการทำ API routing)
RUN a2enmod rewrite

# ตั้งค่า Working Directory
WORKDIR /var/www/html

# Copy config ของ Apache (ถ้ามี) หรือใช้ค่า Default
# COPY ./apache-config/000-default.conf /etc/apache2/sites-available/000-default.conf

# อนุญาตให้เข้าถึงไฟล์
RUN chown -R www-data:www-data /var/www/html
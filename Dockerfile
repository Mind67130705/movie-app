# ใช้ Official PHP image พร้อม Apache
FROM php:8.2-apache

# ติดตั้งส่วนขยาย (Extensions) ของ PHP ที่จำเป็นสำหรับการเชื่อมต่อ MySQL
# 'pdo' และ 'pdo_mysql' สำหรับการทำงานกับฐานข้อมูล
RUN docker-php-ext-install pdo pdo_mysql mysqli

# เปิดใช้งาน Apache Rewrite Module (อาจจะจำเป็นสำหรับการทำ URL Rewriting)
RUN a2enmod rewrite

# ตั้งค่า Apache ให้ใช้ index.php เป็นไฟล์เริ่มต้น
RUN echo 'DirectoryIndex index.php' > /etc/apache2/conf-enabled/dir.conf

# คัดลอกโค้ด PHP จากโฟลเดอร์ src/ ไปยัง root ของ web server ใน container
COPY src/ /var/www/html/

# ให้สิทธิ์เขียน/อ่านกับโฟลเดอร์ html 
RUN chown -R www-data:www-data /var/www/html

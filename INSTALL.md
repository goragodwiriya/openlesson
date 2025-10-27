# คู่มือการติดตั้ง

## ความต้องการของระบบ

- **PHP:** 7.4 หรือสูงกว่า
- **Extensions:**
  - mbstring
  - ctype (หรือ symfony/polyfill-ctype)
- **Composer:** สำหรับจัดการ dependencies

## ขั้นตอนการติดตั้ง

### 1. Clone หรือ Download โปรเจกต์

```bash
git clone <repository-url>
cd elearning
```

### 2. ติดตั้ง Dependencies

**วิธีที่ 1: ใช้ composer.phar (แนะนำ)**

```bash
php composer.phar install
```

**วิธีที่ 2: ใช้ composer ที่ติดตั้งในระบบ**

```bash
composer install
```

### 3. ตั้งค่า Permissions

ตรวจสอบว่าโฟลเดอร์ `storage/cache` สามารถเขียนได้:

```bash
chmod -R 775 storage/cache
```

### 4. ตั้งค่า Web Server

#### Apache

ใช้ไฟล์ `.htaccess` ที่มีอยู่แล้ว หรือตั้งค่า Virtual Host:

```apache
<VirtualHost *:80>
    ServerName elearning.local
    DocumentRoot /path/to/elearning

    <Directory /path/to/elearning>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx

```nginx
server {
    listen 80;
    server_name elearning.local;
    root /path/to/elearning;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

#### PHP Built-in Server (สำหรับ Development)

```bash
php -S localhost:8000
```

จากนั้นเปิด: http://localhost:8000

### 5. ทดสอบการติดตั้ง

เปิดเบราว์เซอร์และเข้าไปที่ URL ที่ตั้งค่าไว้ ควรเห็นหน้าแรกของเว็บไซต์

## การแก้ไขปัญหา

### ปัญหา: "Composer dependencies require PHP >= 8.0"

**สาเหตุ:** `composer.lock` ยัง lock PHP version ไว้ที่ 8.0

**วิธีแก้:**

```bash
rm composer.lock
php composer.phar install
```

### ปัญหา: "Cache directory is not writable"

**วิธีแก้:**

```bash
chmod -R 775 storage/cache
# หรือ
chown -R www-data:www-data storage/cache
```

### ปัญหา: "Dependencies missing"

**วิธีแก้:**

```bash
php composer.phar install --no-interaction
```

### ปัญหา: Parse error ใน vendor/

**สาเหตุ:** Composer ในระบบอาจต้องการ PHP 8.0+

**วิธีแก้:** ใช้ composer.phar แทน:

```bash
# Download composer.phar
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"

# ใช้งาน
php composer.phar install
```

## การอัปเดต

เมื่อมีการเปลี่ยนแปลง dependencies:

```bash
php composer.phar update
```

## การล้าง Cache

หากมีปัญหาการแสดงผล ลอง clear cache:

```bash
rm -rf storage/cache/*
```

## ตรวจสอบ PHP Version

```bash
php -v
```

ควรแสดง PHP 7.4.x หรือสูงกว่า

## ตรวจสอบ Extensions

```bash
php -m | grep -E "(mbstring|ctype)"
```

ควรแสดง:
```
ctype
mbstring
```

## การ Deploy บน Production

1. ตั้งค่า environment เป็น production
2. ปิด error display:
   ```php
   ini_set('display_errors', 0);
   ```
3. เปิด OPcache สำหรับประสิทธิภาพ
4. ตั้งค่า cache TTL ที่เหมาะสม
5. ใช้ HTTPS
6. ตั้งค่า security headers

## ข้อมูลเพิ่มเติม

- [PHP 7.4 Documentation](https://www.php.net/manual/en/migration74.php)
- [Composer Documentation](https://getcomposer.org/doc/)
- [PHP74_COMPATIBILITY.md](PHP74_COMPATIBILITY.md) - รายละเอียดการเปลี่ยนแปลงเพื่อรองรับ PHP 7.4

# 🚀 โปรเจ็คตัวอย่าง - Web Development Learning

โฟลเดอร์นี้รวมโปรเจ็คตัวอย่างที่พร้อมใช้งานจริง สำหรับการเรียนรู้ Web Development

## 📂 โปรเจ็คที่มีให้

### 1. Mini CMS (`/mini-cms/`)
ระบบจัดการบทความแบบครบวงจร มี CRUD, ค้นหา และ Responsive Design

**ฟีเจอร์:**
- เพิ่ม/แก้ไข/ลบบทความ
- ค้นหาและกรองข้อมูล
- หมวดหมู่บทความ
- Auto-save draft
- Character counter

**เทคโนโลยี:** HTML, CSS, JavaScript, PHP, MySQL

**[ดูรายละเอียด](mini-cms/README.md)**

---

## 🛠️ การติดตั้งและใช้งาน

### ความต้องการของระบบ
- PHP 7.4+
- MySQL 5.7+
- Apache Web Server
- XAMPP หรือ WAMP

### ขั้นตอนการใช้งาน

1. **ติดตั้ง XAMPP/WAMP**
   ```
   ดาวน์โหลดจาก: https://www.apachefriends.org/
   ```

2. **คัดลอกโปรเจ็ค**
   ```
   คัดลอกโฟลเดอร์โปรเจ็คที่ต้องการไปยัง:
   - XAMPP: C:\xampp\htdocs\
   - WAMP: C:\wamp64\www\
   ```

3. **สร้างฐานข้อมูล**
   ```
   - เปิด phpMyAdmin: http://localhost/phpmyadmin
   - สร้างฐานข้อมูลตามที่ระบุในแต่ละโปรเจ็ค
   - Import ไฟล์ database.sql (ถ้ามี)
   ```

4. **ตั้งค่าการเชื่อมต่อ**
   ```php
   // แก้ไขไฟล์ config.php ในแต่ละโปรเจ็ค
   $host = "localhost";
   $db_user = "root";
   $db_pass = "";  // ใส่รหัสผ่านถ้ามี
   $db_name = "ชื่อฐานข้อมูล";
   ```

5. **เปิดใช้งาน**
   ```
   เปิดเบราว์เซอร์ไปที่: http://localhost/ชื่อโปรเจ็ค/
   ```

---

## 📖 การเรียนรู้

### สำหรับผู้เริ่มต้น
1. เริ่มจาก Mini CMS - เรียนรู้พื้นฐาน CRUD
2. ศึกษาโค้ดในแต่ละไฟล์
3. ทดลองแก้ไขและดูผลลัพธ์
4. เพิ่มฟีเจอร์ใหม่ๆ

### สำหรับผู้ที่มีพื้นฐาน
1. ปรับแต่ง UI/UX ให้สวยงามขึ้น
2. เพิ่มฟีเจอร์ขั้นสูง (Login, Upload, API)
3. ปรับปรุงความปลอดภัย
4. Optimize ประสิทธิภาพ

---

## 🎯 แนวทางการพัฒนาต่อยอด

### ระดับกลาง
- [ ] เพิ่มระบบ Login/Authentication
- [ ] การอัปโหลดไฟล์และรูปภาพ
- [ ] Pagination (แบ่งหน้า)
- [ ] AJAX สำหรับ Dynamic Content
- [ ] API Integration

### ระดับสูง
- [ ] RESTful API
- [ ] Security Enhancement (CSRF, XSS)
- [ ] Caching (Redis, Memcached)
- [ ] Framework Migration (Laravel)
- [ ] Deployment (VPS, Cloud)

---

## 🐛 การแก้ไขปัญหาทั่วไป

### ไม่สามารถเชื่อมต่อฐานข้อมูล
```
✓ ตรวจสอบว่า MySQL เปิดอยู่
✓ ตรวจสอบ username/password ใน config.php
✓ ตรวจสอบว่าสร้างฐานข้อมูลแล้ว
```

### ภาษาไทยแสดงผลผิด
```
✓ ตรวจสอบ charset ของตาราง (utf8mb4)
✓ ตรวจสอบ charset ของไฟล์ PHP (UTF-8)
✓ เพิ่ม $conn->set_charset("utf8mb4");
```

### หน้าเว็บแสดงผลไม่ถูกต้อง
```
✓ ตรวจสอบ path ของ CSS และ JS
✓ เปิด Developer Tools (F12) ดู Console
✓ ตรวจสอบ PHP errors
```

---

## 📚 แหล่งเรียนรู้เพิ่มเติม

- **เอกสารบทเรียน:** [/docs/lesson/project.md](../docs/lesson/project.md)
- **PHP Manual:** https://www.php.net/manual/
- **MySQL Docs:** https://dev.mysql.com/doc/
- **MDN Web Docs:** https://developer.mozilla.org/
- **W3Schools:** https://www.w3schools.com/

---

## 💡 เคล็ดลับ

- 📖 อ่าน README.md ในแต่ละโปรเจ็คก่อนเริ่มใช้งาน
- 🔍 ใช้ Developer Tools (F12) ในการ Debug
- 💾 สำรองข้อมูลก่อนทำการแก้ไข
- 🧪 ทดสอบบนเครื่อง Local ก่อน Deploy
- 📝 เขียน Comment ในโค้ดเพื่อความเข้าใจ

---

## 📝 License

โปรเจ็คทั้งหมดเป็น Open Source สามารถนำไปใช้และแก้ไขได้ตามต้องการ

---

**Happy Coding! 🎉**

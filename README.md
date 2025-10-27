# OpenLesson - บทเรียนการสร้างเว็บไซต์พื้นฐาน

ระบบ E-Learning สำหรับเรียนรู้การพัฒนาเว็บไซต์ด้วย HTML, CSS, JavaScript, PHP และ MySQL แบบภาษาไทย พร้อมระบบแสดงผล Markdown, Quiz, Playground และ AI Assistant

- **ผู้พัฒนา:** Goragod Wiriya
- **Demo:** https://openlesson.goragod.com/
- **GitHub:** https://github.com/goragodwiriya/openlesson

---

## ✨ Features

### 💻 เนื้อหาการเรียนรู้
- 💻 **เนื้อหาภาษาไทย** - บทเรียนที่เข้าใจง่าย เหมาะสำหรับผู้เริ่มต้น
- 💻 **หลักสูตรครบถ้วน** - HTML, CSS, JavaScript, PHP, MySQL, RWD, Security
- 💻 **ตัวอย่างโค้ด** - Code examples พร้อมคำอธิบายในทุกบทเรียน
- 📝 **แบบทดสอบ** - Quiz ท้ายบทเรียนพร้อมคำอธิบายคำตอบ
- 🎯 **Mini Projects** - โปรเจกต์ตัวอย่างที่ใช้งานได้จริง

### 🤖 AI Assistant
- 💬 **แชทกับ AI** - ตอบคำถามเกี่ยวกับการเขียนโปรแกรม
- 🧠 **Gemini 2.0 Flash** - AI model ที่รวดเร็วและแม่นยำ
- 🔗 **Auto-link URLs** - URL ในข้อความกลายเป็นลิงก์อัตโนมัติ
- 💾 **บันทึกประวัติ** - จำการสนทนาและสถานะแชท
- 🎨 **Markdown Support** - รองรับการจัดรูปแบบข้อความ

### 🎨 UI/UX
- 🌓 **Dark/Light Mode** - สลับโหมดสีได้ตามใจชอบ
- 📱 **Responsive Design** - ใช้งานได้ทุกอุปกรณ์
- 🎯 **Syntax Highlighting** - ไฮไลท์โค้ดสวยงาม
- 🗂️ **Navigation** - เมนูด้านข้างแบบ collapsible
- 🔍 **Breadcrumbs** - แสดงตำแหน่งปัจจุบัน

### 🚀 Performance
- ⚡ **Fast Rendering** - ใช้ Parsedown Extra พร้อม cache
- 💾 **File Cache** - บันทึก HTML ที่ render แล้ว
- 🗜️ **Optimized Assets** - CSS/JS ที่เพิ่มประสิทธิภาพ

### 🔒 Security
- 🛡️ **XSS Protection** - ป้องกัน Cross-Site Scripting
- 🔐 **CSRF Protection** - ป้องกัน Cross-Site Request Forgery
- 🚫 **SQL Injection Prevention** - ใช้ PDO Prepared Statements
- 🔒 **Security Headers** - CSP, X-Frame-Options, etc.

---

## 📋 Requirements

- **PHP:** 7.4 หรือสูงกว่า (รองรับ PHP 8.x)
- **Extensions:** mbstring, ctype
- **Composer:** สำหรับจัดการ dependencies
- **Web Server:** Apache/Nginx หรือ PHP built-in server

---

## 🚀 Installation

### วิธีที่ 1: ติดตั้งแบบง่าย

```bash
# 1. Clone repository
git clone https://github.com/goragodwiriya/openlesson.git
cd openlesson

# 2. ติดตั้ง dependencies
php composer.phar install

# 3. ตั้งค่า permissions
chmod -R 775 storage/cache

# 4. รันเซิร์ฟเวอร์
php -S localhost:8000
```

เปิดเบราว์เซอร์: http://localhost:8000

### วิธีที่ 2: ติดตั้งบน Apache/Nginx

ดูคู่มือเต็มที่: [INSTALL.md](INSTALL.md)

---

## 🤖 AI Assistant Setup

AI Assistant ใช้ Gemini 2.0 Flash API (ฟรี!)

### ขั้นตอนการตั้งค่า:

1. **ขอ API Key:**
   - ไปที่ https://aistudio.google.com/apikey
   - สร้าง API Key (ฟรี!)

2. **ตั้งค่าในแชท:**
   - เปิดแชท AI (ปุ่มมุมล่างขวา)
   - พิมพ์: `/setkey YOUR_API_KEY`

3. **เริ่มใช้งาน:**
   - ถามคำถามเกี่ยวกับการเขียนโปรแกรม
   - ขอตัวอย่างโค้ด
   - ขอคำแนะนำ

**Free Tier:**
- 15 requests/นาที
- 1,500 requests/วัน
- 1 ล้าน tokens/วัน

ดูคู่มือเต็มที่: [docs/7ai-assistant.md](docs/7ai-assistant.md)

---

## 📚 เนื้อหาบทเรียน

### 1. หลักสูตร (Curriculum)
- แนะนำหลักสูตร
- เป้าหมายการเรียนรู้
- โครงสร้างบทเรียน

### 2. บทเรียน (Lessons)
1. **HTML** - โครงสร้างเว็บไซต์
2. **CSS** - การตกแต่งหน้าเว็บ
3. **JavaScript** - การเพิ่มการโต้ตอบ
4. **PHP & MySQL** - Backend และฐานข้อมูล
5. **Responsive Web Design** - การออกแบบที่ตอบสนอง
6. **Web Security** - การรักษาความปลอดภัย

### 3. แบบทดสอบ (Quiz)
- HTML Quiz (15 คำถาม)
- CSS Quiz (15 คำถาม)
- JavaScript Quiz (15 คำถาม)
- PHP Quiz (15 คำถาม)
- RWD Quiz (15 คำถาม)
- Security Quiz (15 คำถาม)

### 4. Playground
- ทดลองเขียนโค้ด HTML/CSS/JS
- ดูผลลัพธ์แบบ real-time

### 5. Resources
- เครื่องมือแนะนำ
- แหล่งเรียนรู้เพิ่มเติม
- Community

### 6. Cheat Sheets
- HTML Cheat Sheet
- CSS Cheat Sheet
- JavaScript Cheat Sheet
- PHP Cheat Sheet

### 7. Mini Projects
- **Mini CMS** - ระบบจัดการบทความ
  - CRUD Operations
  - Security Features
  - Responsive Design

---

## 🗂️ Project Structure

```
openlesson/
├── assets/              # CSS, JS, Images
│   ├── css/            # Stylesheets
│   ├── js/             # JavaScript files
│   └── images/         # Images
├── docs/               # เนื้อหาบทเรียน (Markdown)
│   ├── 1curriculum_outline.md
│   ├── 2lesson/        # บทเรียนทั้งหมด
│   ├── 3quiz/          # แบบทดสอบ
│   ├── 4playground.md
│   ├── 5resources.md
│   ├── 6cheatsheet/    # Cheat sheets
│   └── 7ai-assistant.md
├── projects/           # Mini projects
│   └── mini-cms/       # ระบบจัดการบทความ
├── src/                # PHP source code
│   ├── Application.php
│   ├── Cache/          # Caching system
│   ├── Docs/           # Document handling
│   ├── Http/           # HTTP request/response
│   ├── Rendering/      # Markdown rendering
│   └── Support/        # Helper classes
├── storage/            # Cache storage
│   └── cache/
├── templates/          # PHP templates
│   ├── layout.php      # Main layout
│   ├── document.php    # Document template
│   └── 404.php         # Not found page
├── vendor/             # Composer dependencies
├── composer.json       # Composer config
├── index.php           # Entry point
└── README.md           # This file
```

---

## 🎨 Customization

### เปลี่ยนสีธีม

แก้ไขไฟล์ `assets/css/app.css`:

```css
:root {
  --primary-color: #667eea;
  --accent-color: #764ba2;
  --text-primary: #1a202c;
  --bg-primary: #ffffff;
}
```

### เพิ่มบทเรียนใหม่

1. สร้างไฟล์ `.md` ใน `docs/2lesson/`
2. เขียนเนื้อหาด้วย Markdown
3. Refresh หน้าเว็บ - ระบบจะอัปเดตอัตโนมัติ

### เพิ่ม Quiz

1. สร้างไฟล์ `.md` และ `-questions.json` ใน `docs/3quiz/`
2. ดูตัวอย่างจาก `html-questions.json`

---

## 🔧 Development

### Clear Cache

```bash
rm -rf storage/cache/*
```

### Check Syntax

```bash
find src -name "*.php" -exec php -l {} \;
```

### Run Tests

```bash
php -r "require 'index.php';"
```

---

## 📖 Documentation

- [INSTALL.md](INSTALL.md) - คู่มือการติดตั้งแบบละเอียด
- [docs/7ai-assistant.md](docs/7ai-assistant.md) - คู่มือ AI Assistant

---

## 🤝 Contributing

ยินดีรับ contributions! กรุณา:

1. Fork repository
2. สร้าง feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. เปิด Pull Request

---

## 📝 License

This project is open source and available under the MIT License.

---

## 👨‍💻 Author

**Goragod Wiriya**

- Website: https://www.kotchasan.com
- GitHub: https://github.com/goragodwiriya
- Email: goragoddotcom@gmail.com

---

## 🙏 Acknowledgments

- [Parsedown Extra](https://github.com/erusev/parsedown-extra) - Markdown parser
- [Google Gemini](https://ai.google.dev/) - AI Assistant
- [Bootstrap Icons](https://icons.getbootstrap.com/) - Icons
- [Google Fonts](https://fonts.google.com/) - Typography

---

## 📊 Stats

- **บทเรียน:** 6 บท
- **แบบทดสอบ:** 6 ชุด (90 คำถาม)
- **Mini Projects:** 1 โปรเจกต์
- **Cheat Sheets:** 4 ชุด
- **รองรับ PHP:** 7.4 - 8.3

---

## 🌟 Star History

ถ้าโปรเจกต์นี้มีประโยชน์ กรุณา Star ⭐ ให้กำลังใจด้วยนะครับ!

---

**Happy Learning! 🚀**

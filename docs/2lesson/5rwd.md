# Responsive Web Design (RWD) - การออกแบบที่ตอบสนองทุกหน้าจอ

บทเรียนนี้จะอธิบายถึง **Responsive Web Design (RWD)** ซึ่งเป็นแนวทางการออกแบบเว็บไซต์ที่สำคัญที่สุดในปัจจุบัน เพื่อให้เว็บไซต์สามารถแสดงผลได้อย่างเหมาะสมและสวยงามบนทุกขนาดหน้าจอ ตั้งแต่โทรศัพท์มือถือ, แท็บเล็ต, ไปจนถึงคอมพิวเตอร์เดสก์ท็อป

## 5.1 แนวคิดหลักของ RWD

RWD ไม่ใช่เทคโนโลยีเดียว แต่เป็นชุดของเทคนิคและหลักการที่ทำงานร่วมกัน โดยมี 3 เสาหลักที่สำคัญ:

1.  **Fluid Grids (โครงสร้างที่ยืดหยุ่น):** การออกแบบ Layout โดยใช้หน่วยวัดแบบ Relative (เช่น `%`, `vw`, `fr`) แทนหน่วย Absolute (เช่น `px`) เพื่อให้องค์ประกอบต่างๆ ปรับขนาดตามความกว้างของหน้าจอได้เอง
2.  **Flexible Images/Media (รูปภาพและสื่อที่ปรับขนาดได้):** การใช้ CSS เพื่อควบคุมขนาดของรูปภาพ, วิดีโอ, และสื่ออื่นๆ ไม่ให้มีขนาดใหญ่เกินกว่า Container ที่บรรจุอยู่ ซึ่งจะช่วยป้องกันปัญหาการแสดงผลล้นจอ
3.  **Media Queries (การกำหนด Style ตามเงื่อนไข):** การใช้ `@media` Rule ใน CSS เพื่อเปลี่ยน, เพิ่ม, หรือซ่อน Style บางอย่างเมื่อหน้าจอมีคุณสมบัติตรงตามเงื่อนไขที่กำหนด (เช่น ความกว้าง, ความสูง, หรือการหมุนจอ) ซึ่งเป็นหัวใจหลักในการปรับเปลี่ยน Layout สำหรับอุปกรณ์ที่แตกต่างกัน

## 5.2 Viewport Meta Tag: จุดเริ่มต้นของ RWD

สิ่งแรกที่ต้องทำเสมอในการสร้างเว็บแบบ Responsive คือการเพิ่ม **Viewport Meta Tag** ในส่วน `<head>` ของเอกสาร HTML

```html
<meta name="viewport" content="width=device-width, initial-scale=1.0">
```

*   `width=device-width`: สั่งให้เบราว์เซอร์กำหนดความกว้างของหน้าเว็บให้เท่ากับความกว้างจริงของหน้าจออุปกรณ์
*   `initial-scale=1.0`: กำหนดระดับการซูมเริ่มต้นเป็น 100% (ไม่ซูมเข้าหรือออก)

หากไม่มีแท็กนี้ เบราว์เซอร์บนมือถือจะพยายามแสดงผลหน้าเว็บในขนาดของเดสก์ท็อปแล้วย่อลงมา ทำให้ตัวอักษรเล็กและอ่านยาก

## 5.3 Fluid Grids และ Flexible Media

การทำให้ Layout และรูปภาพยืดหยุ่นเป็นพื้นฐานสำคัญ

```css
/* ตัวอย่าง Fluid Grid */
.container {
    width: 90%; /* ใช้เปอร์เซ็นต์เพื่อให้ความกว้างปรับตามหน้าจอ */
    max-width: 1200px; /* จำกัดความกว้างสูงสุดบนจอใหญ่ */
    margin: 0 auto; /* จัดให้อยู่กึ่งกลาง */
}

/* ตัวอย่าง Flexible Images */
img, video {
    max-width: 100%; /* รูปภาพจะไม่มีขนาดใหญ่เกิน Container ที่มันอยู่ */
    height: auto; /* รักษาสัดส่วนของรูปภาพให้ถูกต้องเสมอ */
}
```

## 5.4 Media Queries และ Breakpoints

**Breakpoint** คือจุดเปลี่ยนของขนาดหน้าจอที่เราจะสั่งให้ CSS เปลี่ยนแปลง Layout

**แนวคิด Mobile-First:** เป็นแนวปฏิบัติที่ดีที่สุดในปัจจุบัน คือการเขียน CSS สำหรับหน้าจอขนาดเล็ก (มือถือ) เป็นหลักก่อน แล้วจึงใช้ Media Queries เพื่อเพิ่ม Style สำหรับหน้าจอที่ใหญ่ขึ้น

```css
/* --- Mobile-First Styles (Default) --- */
.main-content {
    width: 100%;
}

.sidebar {
    width: 100%;
    background-color: #f0f0f0;
    padding: 15px;
    margin-top: 20px;
}

/* --- Tablet Styles (768px ขึ้นไป) --- */
@media (min-width: 768px) {
    .container {
        display: flex;
        gap: 20px;
    }

    .main-content {
        flex: 3; /* ให้เนื้อหาหลักใช้พื้นที่ 3 ส่วน */
    }

    .sidebar {
        flex: 1; /* ให้ Sidebar ใช้พื้นที่ 1 ส่วน */
        margin-top: 0;
    }
}

/* --- Desktop Styles (992px ขึ้นไป) --- */
@media (min-width: 992px) {
    .sidebar {
        /* บนจอใหญ่ อาจจะเปลี่ยนสีพื้นหลัง */
        background-color: #e9e9e9;
    }
}
```

## 5.5 การใช้ Flexbox และ Grid ใน RWD

Flexbox และ Grid ถูกออกแบบมาเพื่อสร้าง Layout ที่ยืดหยุ่นและซับซ้อน ทำให้การทำ RWD ง่ายและมีประสิทธิภาพอย่างมาก

**ตัวอย่างการใช้ Grid สำหรับสร้างแกลเลอรีรูปภาพที่ Responsive:**

```css
.gallery {
    display: grid;
    gap: 1rem;
    /*
     * ใช้ auto-fit เพื่อให้ Grid สร้างคอลัมน์ให้มากที่สุดเท่าที่จะทำได้
     * และใช้ minmax(250px, 1fr) เพื่อบอกว่าแต่ละคอลัมน์ต้องมีความกว้างอย่างน้อย 250px
     * แต่ถ้ามีที่ว่างเหลือ ให้ขยายจนเต็มพื้นที่ (1fr)
     */
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
}
```

ด้วยโค้ดเพียงเท่านี้ แกลเลอรีของเราจะแสดงผลเป็น 1 คอลัมน์บนมือถือ, 2-3 คอลัมน์บนแท็บเล็ต, และ 4-5 คอลัมน์บนเดสก์ท็อปโดยอัตโนมัติ โดยที่เราไม่ต้องเขียน Media Query หลายๆ อันเลย

### แบบฝึกหัดท้ายบท (Responsive Web Design)

**คำสั่ง:** สร้างหน้าเว็บที่มี Header, Content, Sidebar, และ Footer โดยใช้หลักการ Mobile-First และ Flexbox

1.  **บนหน้าจอมือถือ (น้อยกว่า 768px):** ให้ทุกส่วนเรียงต่อกันในแนวตั้ง (100% width)
2.  **บนหน้าจอแท็บเล็ตและเดสก์ท็อป (768px ขึ้นไป):** ให้ Content และ Sidebar อยู่ข้างกัน (Content กว้าง 70%, Sidebar กว้าง 30%)

**ตัวอย่างโค้ด HTML:**

```html
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RWD Exercise</title>
    <link rel="stylesheet" href="rwd_style.css">
</head>
<body>
    <header>Header</header>
    <div class="container">
        <main class="content">Main Content</main>
        <aside class="sidebar">Sidebar</aside>
    </div>
    <footer>Footer</footer>
</body>
</html>
```

**แนวทางโค้ด CSS (`rwd_style.css`):**

```css
/* --- General Styles --- */
body { font-family: sans-serif; margin: 0; }
header, footer { background-color: #333; color: white; padding: 1rem; text-align: center; }
.content { background-color: #f4f4f4; padding: 1rem; }
.sidebar { background-color: #ddd; padding: 1rem; }

/* --- Mobile-First Styles --- */
.container {
    padding: 1rem;
}

/* --- Tablet & Desktop Styles --- */
@media (min-width: 768px) {
    .container {
        display: flex;
        gap: 1rem;
    }
    .content {
        flex: 70%;
    }
    .sidebar {
        flex: 30%;
    }
}
```

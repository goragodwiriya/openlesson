<?php
// หน้ารวมโปรเจ็คทั้งหมด
$pageTitle = "รายการโปรเจ็คตัวอย่าง";
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Web Development Learning</title>
    <link rel="stylesheet" href="styles/projects.css">
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>🚀 โปรเจ็คตัวอย่างที่พร้อมใช้งาน</h1>
            <p class="subtitle">เลือกโปรเจ็คที่สนใจเพื่อดูตัวอย่างและเรียนรู้การทำงาน</p>
            <a href="../lesson/project" class="btn-back">← กลับหน้าหลัก</a>
        </header>

        <div class="projects-grid">
            <!-- Project 1: Mini CMS -->
            <div class="project-card featured">
                <div class="project-badge">แนะนำ</div>
                <div class="project-icon">📝</div>
                <h2>Mini CMS</h2>
                <p class="project-desc">ระบบจัดการบทความแบบครบวงจร มี CRUD, ค้นหา และ Responsive Design</p>
                <div class="project-tech">
                    <span class="tech-tag">HTML</span>
                    <span class="tech-tag">CSS</span>
                    <span class="tech-tag">JavaScript</span>
                    <span class="tech-tag">PHP</span>
                    <span class="tech-tag">MySQL</span>
                </div>
                <div class="project-features">
                    <div class="feature">✅ เพิ่ม/แก้ไข/ลบบทความ</div>
                    <div class="feature">✅ ค้นหาและกรองข้อมูล</div>
                    <div class="feature">✅ หมวดหมู่บทความ</div>
                    <div class="feature">✅ Responsive Design</div>
                </div>
                <div class="project-actions">
                    <a href="/projects/mini-cms/" class="btn btn-primary">ดูตัวอย่าง</a>
                    <a href="../lesson/project#61" class="btn btn-secondary">อ่านบทเรียน</a>
                </div>
            </div>

            <!-- Project 2: Todo List -->
            <div class="project-card">
                <div class="project-icon">✓</div>
                <h2>Todo List</h2>
                <p class="project-desc">แอปจัดการรายการสิ่งที่ต้องทำ พร้อมฟีเจอร์กรองและจัดลำดับความสำคัญ</p>
                <div class="project-tech">
                    <span class="tech-tag">HTML</span>
                    <span class="tech-tag">CSS</span>
                    <span class="tech-tag">JavaScript</span>
                    <span class="tech-tag">PHP</span>
                    <span class="tech-tag">MySQL</span>
                </div>
                <div class="project-features">
                    <div class="feature">✅ เพิ่ม/ลบ/แก้ไขรายการ</div>
                    <div class="feature">✅ ทำเครื่องหมายเสร็จ</div>
                    <div class="feature">✅ กรองตามสถานะ</div>
                    <div class="feature">✅ ระดับความสำคัญ</div>
                </div>
                <div class="project-actions">
                    <a href="/projects/todo-list/" class="btn btn-primary">ดูตัวอย่าง</a>
                    <a href="../lesson/project#66" class="btn btn-secondary">อ่านบทเรียน</a>
                </div>
            </div>

            <!-- Project 3: Contact Form -->
            <div class="project-card">
                <div class="project-icon">✉️</div>
                <h2>Contact Form</h2>
                <p class="project-desc">ฟอร์มติดต่อพร้อมส่งอีเมลและบันทึกข้อความลงฐานข้อมูล</p>
                <div class="project-tech">
                    <span class="tech-tag">HTML</span>
                    <span class="tech-tag">CSS</span>
                    <span class="tech-tag">JavaScript</span>
                    <span class="tech-tag">PHP</span>
                    <span class="tech-tag">MySQL</span>
                </div>
                <div class="project-features">
                    <div class="feature">✅ ตรวจสอบข้อมูล</div>
                    <div class="feature">✅ ส่งอีเมลแจ้งเตือน</div>
                    <div class="feature">✅ บันทึกข้อความ</div>
                    <div class="feature">✅ จัดการข้อความ</div>
                </div>
                <div class="project-actions">
                    <a href="/projects/contact-form/" class="btn btn-primary">ดูตัวอย่าง</a>
                    <a href="/docs/lesson/project.md#67" class="btn btn-secondary">อ่านบทเรียน</a>
                </div>
            </div>

            <!-- Project 4: Simple Blog -->
            <div class="project-card">
                <div class="project-icon">📰</div>
                <h2>Simple Blog</h2>
                <p class="project-desc">บล็อกพร้อมระบบคอมเมนต์ หมวดหมู่ และแสดงบทความยอดนิยม</p>
                <div class="project-tech">
                    <span class="tech-tag">HTML</span>
                    <span class="tech-tag">CSS</span>
                    <span class="tech-tag">JavaScript</span>
                    <span class="tech-tag">PHP</span>
                    <span class="tech-tag">MySQL</span>
                </div>
                <div class="project-features">
                    <div class="feature">✅ ระบบคอมเมนต์</div>
                    <div class="feature">✅ หมวดหมู่บทความ</div>
                    <div class="feature">✅ บทความยอดนิยม</div>
                    <div class="feature">✅ Pagination</div>
                </div>
                <div class="project-actions">
                    <a href="/projects/simple-blog/" class="btn btn-primary">ดูตัวอย่าง</a>
                    <a href="/docs/lesson/project.md#68" class="btn btn-secondary">อ่านบทเรียน</a>
                </div>
            </div>

            <!-- Project 5: Product Catalog -->
            <div class="project-card">
                <div class="project-icon">🛍️</div>
                <h2>Product Catalog</h2>
                <p class="project-desc">แคตตาล็อกสินค้าพร้อมระบบค้นหา กรอง และจัดการสินค้า</p>
                <div class="project-tech">
                    <span class="tech-tag">HTML</span>
                    <span class="tech-tag">CSS</span>
                    <span class="tech-tag">JavaScript</span>
                    <span class="tech-tag">PHP</span>
                    <span class="tech-tag">MySQL</span>
                </div>
                <div class="project-features">
                    <div class="feature">✅ แสดงสินค้าแบบ Grid</div>
                    <div class="feature">✅ ค้นหาและกรอง</div>
                    <div class="feature">✅ รายละเอียดสินค้า</div>
                    <div class="feature">✅ จัดการสต็อก</div>
                </div>
                <div class="project-actions">
                    <a href="/projects/product-catalog/" class="btn btn-primary">ดูตัวอย่าง</a>
                    <a href="/docs/lesson/project.md#69" class="btn btn-secondary">อ่านบทเรียน</a>
                </div>
            </div>

            <!-- Coming Soon Card -->
            <div class="project-card coming-soon">
                <div class="project-icon">🔜</div>
                <h2>โปรเจ็คเพิ่มเติม</h2>
                <p class="project-desc">กำลังพัฒนาโปรเจ็คใหม่ๆ เพิ่มเติม...</p>
                <div class="coming-soon-list">
                    <div>• ระบบ Login/Register</div>
                    <div>• Image Gallery</div>
                    <div>• Booking System</div>
                    <div>• Dashboard Analytics</div>
                </div>
            </div>
        </div>

        <footer class="page-footer">
            <div class="footer-content">
                <h3>💡 เริ่มต้นอย่างไร?</h3>
                <ol class="getting-started">
                    <li>เลือกโปรเจ็คที่สนใจจากด้านบน</li>
                    <li>อ่านบทเรียนเพื่อเข้าใจการทำงาน</li>
                    <li>ดูตัวอย่างโค้ดและทดลองรัน</li>
                    <li>ปรับแต่งและพัฒนาต่อยอดเป็นของคุณเอง</li>
                </ol>
                <p class="footer-note">
                    <strong>หมายเหตุ:</strong> โปรเจ็คทั้งหมดต้องใช้ XAMPP หรือ WAMP ในการรัน
                    และต้องสร้างฐานข้อมูลตามที่ระบุในแต่ละบทเรียน
                </p>
            </div>
        </footer>
    </div>
</body>
</html>

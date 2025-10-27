# Code Playground - ทดลองเขียนโค้ด

<div id="playground-app">
    <div class="playground-header">
        <h2>🎮 ทดลองเขียนโค้ดได้เลย!</h2>
        <p>เขียน HTML, CSS, และ JavaScript แล้วดูผลลัพธ์ทันที</p>
    </div>

    <div class="playground-controls">
        <button id="run-code" class="btn-primary">▶ Run Code</button>
        <button id="clear-code" class="btn-secondary">🗑️ Clear</button>
        <button id="save-code" class="btn-secondary">💾 Save</button>
        <button id="load-code" class="btn-secondary">📂 Load</button>
        <select id="template-select" class="template-select">
            <option value="">เลือก Template...</option>
            <option value="basic">Basic HTML</option>
            <option value="flexbox">Flexbox Example</option>
            <option value="grid">Grid Example</option>
            <option value="form">Form Example</option>
            <option value="animation">CSS Animation</option>
        </select>
    </div>

    <div class="playground-editors">
        <div class="editor-panel">
            <div class="editor-header">
                <span class="editor-icon">📄</span>
                <span class="editor-title">HTML</span>
            </div>
            <textarea id="html-editor" class="code-editor" spellcheck="false">
&lt;!DOCTYPE html&gt;
&lt;html lang=&quot;th&quot;&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;title&gt;My Page&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;h1&gt;สวัสดี Playground!&lt;/h1&gt;
    &lt;p&gt;ลองแก้ไขโค้ดและกดปุ่ม Run&lt;/p&gt;
&lt;/body&gt;
&lt;/html&gt;
</textarea>
        </div>

        <div class="editor-panel">
            <div class="editor-header">
                <span class="editor-icon">🎨</span>
                <span class="editor-title">CSS</span>
            </div>
            <textarea id="css-editor" class="code-editor" spellcheck="false">
body {
    font-family: 'Sarabun', sans-serif;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

h1 {
    text-align: center;
    animation: fadeIn 1s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}</textarea>
        </div>

        <div class="editor-panel">
            <div class="editor-header">
                <span class="editor-icon">⚡</span>
                <span class="editor-title">JavaScript</span>
            </div>
            <textarea id="js-editor" class="code-editor" spellcheck="false">
// ลองเขียน JavaScript ที่นี่
console.log('Hello from Playground!');

// ตัวอย่าง: เพิ่ม Event Listener
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded!');
});
</textarea>
        </div>
    </div>

    <div class="playground-output">
        <div class="output-header">
            <span class="output-icon">🖥️</span>
            <span class="output-title">Output</span>
            <button id="refresh-output" class="btn-icon" title="Refresh">🔄</button>
        </div>
        <iframe id="output-frame" sandbox="allow-scripts allow-same-origin"></iframe>
    </div>

    <div class="playground-console">
        <div class="console-header">
            <span class="console-icon">📋</span>
            <span class="console-title">Console</span>
            <button id="clear-console" class="btn-icon" title="Clear Console">🗑️</button>
        </div>
        <div id="console-output" class="console-content"></div>
    </div>
</div>

<style>
#playground-app {
    max-width: 100%;
    margin: 0 auto;
}

.playground-header {
    text-align: center;
    margin-bottom: 2rem;
}

.playground-header h2 {
    margin-bottom: 0.5rem;
}

.playground-controls {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.btn-primary, .btn-secondary, .btn-icon {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.9rem;
    transition: all 0.2s;
}

.btn-primary {
    background: #4CAF50;
    color: white;
    font-weight: 600;
}

.btn-primary:hover {
    background: #45a049;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #f0f0f0;
    color: #333;
}

.btn-secondary:hover {
    background: #e0e0e0;
}

.btn-icon {
    padding: 0.5rem;
    background: transparent;
    font-size: 1rem;
}

.template-select {
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 0.9rem;
}

.playground-editors {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.editor-panel {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    background: white;
}

.editor-header, .output-header, .console-header {
    background: #f8f9fa;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #ddd;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
}

.editor-icon, .output-icon, .console-icon {
    font-size: 1.2rem;
}

.code-editor {
    width: 100%;
    min-height: 200px;
    padding: 1rem;
    border: none;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
    line-height: 1.5;
    resize: vertical;
    background: #1e1e1e;
    color: #d4d4d4;
}

.playground-output {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 1rem;
    background: white;
}

#output-frame {
    width: 100%;
    height: 400px;
    border: none;
    background: white;
}

.playground-console {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    background: white;
}

.console-content {
    padding: 1rem;
    min-height: 150px;
    max-height: 300px;
    overflow-y: auto;
    font-family: 'Courier New', monospace;
    font-size: 0.85rem;
    background: #1e1e1e;
    color: #d4d4d4;
}

.console-log {
    padding: 0.25rem 0;
    border-bottom: 1px solid #333;
}

.console-error {
    color: #ff6b6b;
}

.console-warn {
    color: #ffd93d;
}

@media (max-width: 768px) {
    .playground-editors {
        grid-template-columns: 1fr;
    }

    .code-editor {
        min-height: 150px;
    }

    #output-frame {
        height: 300px;
    }
}
</style>

---

## 💡 Tips การใช้งาน

- **Run Code:** กดปุ่ม ▶ Run Code หรือกด `Ctrl+Enter` (Windows) / `Cmd+Enter` (Mac)
- **Save/Load:** บันทึกโค้ดไว้ใน Browser เพื่อกลับมาแก้ไขต่อได้
- **Templates:** เลือก Template สำเร็จรูปเพื่อเริ่มต้นได้เร็วขึ้น
- **Console:** ดูผลลัพธ์จาก `console.log()` ได้ที่ช่อง Console ด้านล่าง

## 🎯 แนะนำให้ลอง

1. แก้ไขสีพื้นหลังใน CSS
2. เพิ่มปุ่มใน HTML และใส่ Event Listener ใน JavaScript
3. ลองสร้าง Animation ด้วย CSS
4. ทดลองใช้ Flexbox หรือ Grid Layout
5. สร้างฟอร์มและตรวจสอบข้อมูลด้วย JavaScript

**พร้อมเรียนรู้เพิ่มเติม?** กลับไปที่[หน้าแรก](index) หรือดู[แหล่งเรียนรู้](resources)

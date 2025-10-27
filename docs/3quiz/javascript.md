# แบบทดสอบ JavaScript

<div id="quiz-app">
    <div class="quiz-header">
        <h2>แบบทดสอบ JavaScript</h2>
        <p>ทดสอบความเข้าใจของคุณเกี่ยวกับ JavaScript</p>
    </div>

    <div class="quiz-progress">
        <div class="quiz-progress-bar">
            <div class="quiz-progress-fill" id="quiz-progress"></div>
        </div>
        <p class="quiz-progress-text">คำถามที่ <span id="current-question">1</span> / <span id="total-questions">10</span></p>
    </div>

    <div id="quiz-container"></div>

    <div class="quiz-controls">
        <button id="prev-btn" class="btn-secondary" disabled>← ก่อนหน้า</button>
        <button id="next-btn" class="btn-primary">ถัดไป →</button>
        <button id="submit-btn" class="btn-success" style="display: none;">ส่งคำตอบ</button>
    </div>

    <div id="quiz-result" class="quiz-result" style="display: none;"></div>
</div>

<script>
  window.addEventListener('DOMContentLoaded', function() {
    // Initialize Quiz
    new QuizApp('../docs/3quiz/javascript-questions.json', {
        passingScore: 70,
        progressKey: 'quiz_css',
        lessonLink: '../2lesson/3javascript'
    });
  });
</script>

---

## 💡 เคล็ดลับ

- อ่านคำถามให้ละเอียด
- ถ้าไม่แน่ใจ ให้ข้ามไปทำข้อถัดไปก่อน
- ต้องได้คะแนน 70% ขึ้นไปถึงจะผ่าน
- สามารถทำซ้ำได้ไม่จำกัด

**พร้อมทดสอบความรู้เพิ่มเติม?** ลองทำ[แบบทดสอบ JavaScript](../2lesson/3javascript) หรือกลับไปที่[หน้าแรก](../index)

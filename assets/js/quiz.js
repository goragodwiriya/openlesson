// Quiz System - Reusable Quiz Engine
(function() {
  class QuizApp {
    constructor(questionsUrl, options = {}) {
      this.questionsUrl = questionsUrl;
      this.options = {
        passingScore: options.passingScore || 70,
        progressKey: options.progressKey || 'quiz',
        lessonLink: options.lessonLink || '#',
        ...options
      };

      this.questions = [];
      this.currentQuestion = 0;
      this.userAnswers = [];
      this.showingResults = false;

      this.initElements();
      this.loadQuestions();
    }

    initElements() {
      this.quizContainer = document.getElementById('quiz-container');
      this.prevBtn = document.getElementById('prev-btn');
      this.nextBtn = document.getElementById('next-btn');
      this.submitBtn = document.getElementById('submit-btn');
      this.resultDiv = document.getElementById('quiz-result');
      this.progressFill = document.getElementById('quiz-progress');
      this.currentQuestionSpan = document.getElementById('current-question');
      this.totalQuestionsSpan = document.getElementById('total-questions');

      this.setupEventListeners();
    }

    setupEventListeners() {
      this.prevBtn.addEventListener('click', () => this.previousQuestion());
      this.nextBtn.addEventListener('click', () => this.nextQuestion());
      this.submitBtn.addEventListener('click', () => this.handleSubmit());

      // Event delegation for quiz options
      this.quizContainer.addEventListener('click', (e) => {
        const option = e.target.closest('.quiz-option');
        if (option && !this.showingResults) {
          const index = parseInt(option.dataset.index);
          this.selectAnswer(index);
        }
      });
    }

    async loadQuestions() {
      try {
        const response = await fetch(this.questionsUrl);
        if (!response.ok) throw new Error('Failed to load questions');

        this.questions = await response.json();
        this.totalQuestionsSpan.textContent = this.questions.length;
        this.showQuestion(0);
      } catch (error) {
        console.error('Error loading questions:', error);
        this.showToast('❌ ไม่สามารถโหลดคำถามได้ กรุณาลองใหม่อีกครั้ง', 'error');
      }
    }

    showQuestion(index) {
      this.currentQuestion = index;
      this.currentQuestionSpan.textContent = index + 1;

      const question = this.questions[index];

      this.quizContainer.innerHTML = `
                <div class="quiz-question">
                    <div class="question-number">คำถามที่ ${index + 1}</div>
                    <div class="question-text">${question.question}</div>
                    <div class="quiz-options">
                        ${question.options.map((option, i) => `
                            <div class="quiz-option ${this.userAnswers[index] === i ? 'selected' : ''}"
                                 data-index="${i}">
                                ${option}
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;

      this.updateProgress();
      this.updateButtons();
    }

    selectAnswer(optionIndex) {
      if (this.showingResults) return;

      this.userAnswers[this.currentQuestion] = optionIndex;

      // Update UI
      document.querySelectorAll('.quiz-option').forEach((opt, i) => {
        opt.classList.toggle('selected', i === optionIndex);
      });

      this.updateButtons();
    }

    updateProgress() {
      const progress = ((this.currentQuestion + 1) / this.questions.length) * 100;
      this.progressFill.style.width = progress + '%';
    }

    updateButtons() {
      this.prevBtn.disabled = this.currentQuestion === 0;

      if (this.currentQuestion === this.questions.length - 1) {
        this.nextBtn.style.display = 'none';
        this.submitBtn.style.display = 'inline-block';
      } else {
        this.nextBtn.style.display = 'inline-block';
        this.submitBtn.style.display = 'none';
      }
    }

    previousQuestion() {
      if (this.currentQuestion > 0) {
        this.showQuestion(this.currentQuestion - 1);
      }
    }

    nextQuestion() {
      if (this.currentQuestion < this.questions.length - 1) {
        this.showQuestion(this.currentQuestion + 1);
      }
    }

    handleSubmit() {
      if (this.userAnswers.length < this.questions.length) {
        this.showToast('⚠️ กรุณาตอบคำถามให้ครบทุกข้อก่อนส่งคำตอบ', 'warning');
        return;
      }
      this.showResults();
    }

    showResults() {
      this.showingResults = true;

      let correct = 0;
      this.userAnswers.forEach((answer, i) => {
        if (answer === this.questions[i].correct) {
          correct++;
        }
      });

      const percentage = Math.round((correct / this.questions.length) * 100);
      const passed = percentage >= this.options.passingScore;

      this.quizContainer.style.display = 'none';
      document.querySelector('.quiz-controls').style.display = 'none';
      document.querySelector('.quiz-progress').style.display = 'none';

      this.resultDiv.style.display = 'flex';
      this.resultDiv.innerHTML = `
                <h2>${passed ? '🎉 ยินดีด้วย!' : '💪 พยายามต่อไป!'}</h2>
                <div class="result-score">${percentage}%</div>
                <div class="result-message">
                    ${passed ?
          'คุณผ่านแบบทดสอบแล้ว! เก่งมาก!' :
          `คุณยังไม่ผ่าน (ต้องได้ ${this.options.passingScore}% ขึ้นไป) ลองทบทวนบทเรียนและทำใหม่อีกครั้ง`}
                </div>

                <div class="result-details">
                    <div class="result-stat">
                        <div class="result-stat-value">${correct}</div>
                        <div class="result-stat-label">ตอบถูก</div>
                    </div>
                    <div class="result-stat">
                        <div class="result-stat-value">${this.questions.length - correct}</div>
                        <div class="result-stat-label">ตอบผิด</div>
                    </div>
                    <div class="result-stat">
                        <div class="result-stat-value">${this.questions.length}</div>
                        <div class="result-stat-label">ทั้งหมด</div>
                    </div>
                </div>

                <button class="btn-primary btn-retry" onclick="location.reload()">
                    ทำแบบทดสอบอีกครั้ง
                </button>
                <a href="${this.options.lessonLink}" class="btn-secondary" style="display: inline-block; margin-top: 1rem; text-decoration: none; padding: 0.75rem 2rem;">
                    กลับไปบทเรียน
                </a>
            `;

      // Save to progress
      if (passed && window.progressTracker) {
        window.progressTracker.progress.completedLessons.push(this.options.progressKey);
        window.progressTracker.saveProgress();
      }
    }

    showToast(message, type = 'warning') {
      const toast = document.createElement('div');
      toast.className = `toast ${type}`;
      toast.textContent = message;
      document.body.appendChild(toast);

      setTimeout(() => {
        toast.remove();
      }, 3000);
    }
  }

  // Export to global scope
  window.QuizApp = QuizApp;
})();

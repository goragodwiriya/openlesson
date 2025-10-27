(function() {
  'use strict';

  const htmlEditor = document.getElementById('html-editor');
  const cssEditor = document.getElementById('css-editor');
  const jsEditor = document.getElementById('js-editor');
  const outputFrame = document.getElementById('output-frame');
  const consoleOutput = document.getElementById('console-output');
  const runBtn = document.getElementById('run-code');
  const clearBtn = document.getElementById('clear-code');
  const saveBtn = document.getElementById('save-code');
  const loadBtn = document.getElementById('load-code');
  const refreshBtn = document.getElementById('refresh-output');
  const clearConsoleBtn = document.getElementById('clear-console');
  const templateSelect = document.getElementById('template-select');

  if (!htmlEditor || !cssEditor || !jsEditor) {
    return; // Not on playground page
  }

  // Templates
  const templates = {
    basic: {
      html: '<!DOCTYPE html>\n<html lang="th">\n<head>\n    <meta charset="UTF-8">\n    <title>Basic Template</title>\n</head>\n<body>\n    <h1>Hello World!</h1>\n    <p>This is a basic template.</p>\n</body>\n</html>',
      css: 'body {\n    font-family: Arial, sans-serif;\n    padding: 20px;\n    background: #f0f0f0;\n}',
      js: 'console.log(\'Template loaded!\');'
    },
    flexbox: {
      html: '<!DOCTYPE html>\n<html lang="th">\n<head>\n    <meta charset="UTF-8">\n    <title>Flexbox Example</title>\n</head>\n<body>\n    <div class="container">\n        <div class="box">Box 1</div>\n        <div class="box">Box 2</div>\n        <div class="box">Box 3</div>\n    </div>\n</body>\n</html>',
      css: '.container {\n    display: flex;\n    justify-content: space-around;\n    align-items: center;\n    height: 300px;\n    background: #667eea;\n}\n\n.box {\n    width: 100px;\n    height: 100px;\n    background: white;\n    display: flex;\n    align-items: center;\n    justify-content: center;\n    border-radius: 8px;\n    box-shadow: 0 4px 6px rgba(0,0,0,0.1);\n}',
      js: 'console.log(\'Flexbox example loaded!\');'
    },
    grid: {
      html: '<!DOCTYPE html>\n<html lang="th">\n<head>\n    <meta charset="UTF-8">\n    <title>Grid Example</title>\n</head>\n<body>\n    <div class="grid">\n        <div class="item">1</div>\n        <div class="item">2</div>\n        <div class="item">3</div>\n        <div class="item">4</div>\n        <div class="item">5</div>\n        <div class="item">6</div>\n    </div>\n</body>\n</html>',
      css: '.grid {\n    display: grid;\n    grid-template-columns: repeat(3, 1fr);\n    gap: 1rem;\n    padding: 1rem;\n}\n\n.item {\n    background: #764ba2;\n    color: white;\n    padding: 2rem;\n    text-align: center;\n    border-radius: 8px;\n    font-size: 1.5rem;\n}',
      js: 'console.log(\'Grid example loaded!\');'
    },
    form: {
      html: '<!DOCTYPE html>\n<html lang="th">\n<head>\n    <meta charset="UTF-8">\n    <title>Form Example</title>\n</head>\n<body>\n    <form id="myForm">\n        <input type="text" id="name" placeholder="ชื่อ" required>\n        <input type="email" id="email" placeholder="อีเมล" required>\n        <button type="submit">ส่งข้อมูล</button>\n    </form>\n    <div id="result"></div>\n</body>\n</html>',
      css: 'body {\n    font-family: Arial, sans-serif;\n    padding: 2rem;\n    background: #f0f0f0;\n}\n\nform {\n    background: white;\n    padding: 2rem;\n    border-radius: 8px;\n    box-shadow: 0 2px 4px rgba(0,0,0,0.1);\n}\n\ninput {\n    display: block;\n    width: 100%;\n    padding: 0.75rem;\n    margin-bottom: 1rem;\n    border: 1px solid #ddd;\n    border-radius: 4px;\n}\n\nbutton {\n    background: #4CAF50;\n    color: white;\n    padding: 0.75rem 1.5rem;\n    border: none;\n    border-radius: 4px;\n    cursor: pointer;\n}',
      js: 'document.getElementById(\'myForm\').addEventListener(\'submit\', function(e) {\n    e.preventDefault();\n    const name = document.getElementById(\'name\').value;\n    const email = document.getElementById(\'email\').value;\n    document.getElementById(\'result\').innerHTML =\n        \'<p>ชื่อ: \' + name + \'<br>อีเมล: \' + email + \'</p>\';\n});'
    },
    animation: {
      html: '<!DOCTYPE html>\n<html lang="th">\n<head>\n    <meta charset="UTF-8">\n    <title>Animation Example</title>\n</head>\n<body>\n    <div class="box">Hover me!</div>\n</body>\n</html>',
      css: 'body {\n    display: flex;\n    justify-content: center;\n    align-items: center;\n    height: 100vh;\n    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);\n}\n\n.box {\n    width: 200px;\n    height: 200px;\n    background: white;\n    display: flex;\n    align-items: center;\n    justify-content: center;\n    border-radius: 8px;\n    font-size: 1.2rem;\n    cursor: pointer;\n    transition: all 0.3s ease;\n    animation: bounce 2s infinite;\n}\n\n.box:hover {\n    transform: scale(1.1) rotate(5deg);\n    box-shadow: 0 10px 20px rgba(0,0,0,0.3);\n}\n\n@keyframes bounce {\n    0%, 100% { transform: translateY(0); }\n    50% { transform: translateY(-20px); }\n}',
      js: 'console.log(\'Animation example loaded!\');'
    }
  };

  // Run code
  function runCode() {
    const html = htmlEditor.value;
    const css = '<style>' + cssEditor.value + '</style>';
    const jsCode = jsEditor.value;

    const scriptTag = '<' + 'script>\n' +
      '(function() {\n' +
      '    const originalLog = console.log;\n' +
      '    const originalError = console.error;\n' +
      '    const originalWarn = console.warn;\n' +
      '    console.log = function(...args) {\n' +
      '        window.parent.postMessage({type: "log", data: args}, "*");\n' +
      '        originalLog.apply(console, args);\n' +
      '    };\n' +
      '    console.error = function(...args) {\n' +
      '        window.parent.postMessage({type: "error", data: args}, "*");\n' +
      '        originalError.apply(console, args);\n' +
      '    };\n' +
      '    console.warn = function(...args) {\n' +
      '        window.parent.postMessage({type: "warn", data: args}, "*");\n' +
      '        originalWarn.apply(console, args);\n' +
      '    };\n' +
      '    window.onerror = function(msg) {\n' +
      '        window.parent.postMessage({type: "error", data: [msg]}, "*");\n' +
      '        return false;\n' +
      '    };\n' +
      '})();\n' +
      jsCode + '\n' +
      '<' + '/script>';

    const output = html + css + scriptTag;
    const blob = new Blob([output], {type: 'text/html'});
    const url = URL.createObjectURL(blob);
    outputFrame.src = url;
  }

  // Listen for console messages from iframe
  window.addEventListener('message', function(e) {
    if (e.data && e.data.type) {
      const className = e.data.type === 'error' ? 'console-error' :
        e.data.type === 'warn' ? 'console-warn' : '';
      const message = e.data.data.map(item =>
        typeof item === 'object' ? JSON.stringify(item) : String(item)
      ).join(' ');

      const logEntry = document.createElement('div');
      logEntry.className = 'console-log ' + className;
      logEntry.textContent = '> ' + message;
      consoleOutput.appendChild(logEntry);
      consoleOutput.scrollTop = consoleOutput.scrollHeight;
    }
  });

  // Clear code
  function clearCode() {
    if (confirm('ต้องการล้างโค้ดทั้งหมดหรือไม่?')) {
      htmlEditor.value = '';
      cssEditor.value = '';
      jsEditor.value = '';
      outputFrame.src = 'about:blank';
      consoleOutput.innerHTML = '';
    }
  }

  // Save code
  function saveCode() {
    const code = {
      html: htmlEditor.value,
      css: cssEditor.value,
      js: jsEditor.value
    };
    localStorage.setItem('playground-code', JSON.stringify(code));
    alert('บันทึกโค้ดเรียบร้อย!');
  }

  // Load code
  function loadCode() {
    const saved = localStorage.getItem('playground-code');
    if (saved) {
      const code = JSON.parse(saved);
      htmlEditor.value = code.html;
      cssEditor.value = code.css;
      jsEditor.value = code.js;
      alert('โหลดโค้ดเรียบร้อย!');
    } else {
      alert('ไม่พบโค้ดที่บันทึกไว้');
    }
  }

  // Load template
  if (templateSelect) {
    templateSelect.addEventListener('change', function() {
      const template = templates[this.value];
      if (template) {
        htmlEditor.value = template.html;
        cssEditor.value = template.css;
        jsEditor.value = template.js;
        this.value = '';
      }
    });
  }

  // Event listeners
  if (runBtn) runBtn.addEventListener('click', runCode);
  if (clearBtn) clearBtn.addEventListener('click', clearCode);
  if (saveBtn) saveBtn.addEventListener('click', saveCode);
  if (loadBtn) loadBtn.addEventListener('click', loadCode);
  if (refreshBtn) refreshBtn.addEventListener('click', runCode);
  if (clearConsoleBtn) clearConsoleBtn.addEventListener('click', function() {
    consoleOutput.innerHTML = '';
  });

  // Auto-run on load
  setTimeout(runCode, 100);

  // Keyboard shortcuts
  document.addEventListener('keydown', function(e) {
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
      e.preventDefault();
      runCode();
    }
  });
})();

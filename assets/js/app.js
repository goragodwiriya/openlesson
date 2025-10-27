(function() {
  document.addEventListener('DOMContentLoaded', function() {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');
    const storedTheme = localStorage.getItem('doc-theme');
    const root = document.body;

    function applyTheme(theme) {
      if (theme === 'dark') {
        root.setAttribute('data-theme', 'dark');
      } else {
        root.setAttribute('data-theme', 'light');
      }
    }

    const themeToggle = document.querySelector('[data-theme-toggle]');
    const initialTheme = storedTheme || (prefersDark.matches ? 'dark' : 'light');
    applyTheme(initialTheme);

    if (themeToggle) {
      themeToggle.addEventListener('click', function() {
        const current = root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        applyTheme(next);
        localStorage.setItem('doc-theme', next);
      });
    }

    prefersDark.addEventListener('change', function(event) {
      if (!storedTheme) {
        applyTheme(event.matches ? 'dark' : 'light');
      }
    });

    document.querySelectorAll('[data-sidebar-toggle]').forEach(function(toggle) {
      toggle.addEventListener('click', function() {
        const sidebar = document.querySelector('.sidebar');
        if (!sidebar) return;
        const isOpen = sidebar.getAttribute('data-open') === 'true';
        sidebar.setAttribute('data-open', (!isOpen).toString());
      });
    });

    // Initialize syntax highlighting using SyntaxHighlighterComponent (fallback safe-check)
    (function() {
      function initSyntaxHighlighter() {
        try {
          if (window.SyntaxHighlighterComponent) {
            // Initialize the component if not already
            if (typeof window.SyntaxHighlighterComponent.init === 'function') {
              window.SyntaxHighlighterComponent.init();
            } else if (typeof window.SyntaxHighlighterComponent.create === 'function') {
              // Create instances for existing code blocks
              document.querySelectorAll('pre > code').forEach(function(code) {
                if (!code.dataset.component) {
                  code.setAttribute('data-component', 'syntaxhighlighter');
                }
                try {
                  window.SyntaxHighlighterComponent.create(code, {autoDetect: true});
                } catch (e) {
                  // ignore
                }
              });
            }

            // Sync theme
            const theme = document.body.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
            document.querySelectorAll('.highlighted-code').forEach(function(el) {
              el.classList.remove('light', 'dark');
              el.classList.add(theme);
            });
          } else {
            // If component not loaded yet, try again shortly
            setTimeout(initSyntaxHighlighter, 150);
          }
        } catch (err) {
          console.error('SyntaxHighlighter init error:', err);
        }
      }

      initSyntaxHighlighter();
    })();

    // Smooth scroll for in-page anchors
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
      anchor.addEventListener('click', function(e) {
        const targetId = anchor.getAttribute('href');
        if (!targetId || targetId.length === 1) return;
        const target = document.querySelector(targetId);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({behavior: 'smooth', block: 'start'});
          history.replaceState(null, '', targetId);
        }
      });
    });
  });
})();

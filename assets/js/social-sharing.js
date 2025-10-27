/**
 * Social Sharing - ระบบแชร์บทเรียนไปยัง Social Media
 */
(function() {
  'use strict';

  // Wait for DOM to be ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  function init() {
    const socialButtons = document.querySelectorAll('[data-share]');

    if (socialButtons.length === 0) {
      return; // Not on a page with social sharing
    }

    socialButtons.forEach(button => {
      button.addEventListener('click', handleShare);
    });
  }

  function handleShare(e) {
    e.preventDefault();

    const shareType = this.getAttribute('data-share');
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    const description = encodeURIComponent(
      document.querySelector('meta[name="description"]')?.content ||
      'เรียนสร้างเว็บไซต์ด้วย HTML, CSS, JavaScript และ PHP'
    );

    let shareUrl = '';

    switch (shareType) {
      case 'facebook':
        shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
        openPopup(shareUrl, 'Facebook', 600, 400);
        trackShare('Facebook');
        break;

      case 'twitter':
        shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
        openPopup(shareUrl, 'X', 600, 400);
        trackShare('X (Twitter)');
        break;

      case 'line':
        shareUrl = `https://social-plugins.line.me/lineit/share?url=${url}`;
        openPopup(shareUrl, 'LINE', 600, 400);
        trackShare('LINE');
        break;

      case 'copy':
        copyToClipboard(window.location.href);
        trackShare('Copy Link');
        break;

      default:
        console.warn('Unknown share type:', shareType);
    }
  }

  function openPopup(url, title, width, height) {
    const left = (screen.width - width) / 2;
    const top = (screen.height - height) / 2;
    const options = `width=${width},height=${height},left=${left},top=${top},toolbar=0,location=0,menubar=0`;

    window.open(url, title, options);
  }

  function copyToClipboard(text) {
    // Modern Clipboard API
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(() => {
        showCopyNotification('คัดลอกลิงก์เรียบร้อย!');
      }).catch(err => {
        console.error('Failed to copy:', err);
        fallbackCopy(text);
      });
    } else {
      fallbackCopy(text);
    }
  }

  function fallbackCopy(text) {
    // Fallback for older browsers
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.left = '-9999px';
    document.body.appendChild(textarea);
    textarea.select();

    try {
      document.execCommand('copy');
      showCopyNotification('คัดลอกลิงก์เรียบร้อย!');
    } catch (err) {
      console.error('Failed to copy:', err);
      showCopyNotification('ไม่สามารถคัดลอกได้', true);
    }

    document.body.removeChild(textarea);
  }

  function showCopyNotification(message, isError = false) {
    // Remove existing notification
    const existing = document.querySelector('.copy-notification');
    if (existing) {
      existing.remove();
    }

    // Create notification
    const notification = document.createElement('div');
    notification.className = 'copy-notification' + (isError ? ' error' : '');
    notification.innerHTML = `
            <i class="bi bi-${isError ? 'x-circle' : 'check-circle'}"></i>
            <span>${message}</span>
        `;

    document.body.appendChild(notification);

    // Trigger animation
    setTimeout(() => {
      notification.classList.add('show');
    }, 10);

    // Remove after 3 seconds
    setTimeout(() => {
      notification.classList.remove('show');
      setTimeout(() => {
        notification.remove();
      }, 300);
    }, 3000);
  }

  function trackShare(platform) {
    // Track sharing events (can be integrated with analytics)
    console.log('Shared to:', platform);

    // If Google Analytics is available
    if (typeof gtag !== 'undefined') {
      gtag('event', 'share', {
        method: platform,
        content_type: 'article',
        item_id: window.location.pathname
      });
    }

    // If Facebook Pixel is available
    if (typeof fbq !== 'undefined') {
      fbq('track', 'Share', {
        content_name: document.title,
        content_category: 'article'
      });
    }
  }

  // Add CSS for notification
  const style = document.createElement('style');
  style.textContent = `
        .copy-notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10000;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .copy-notification.show {
            opacity: 1;
            transform: translateY(0);
        }

        .copy-notification.error {
            background: #f44336;
        }

        .copy-notification i {
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .copy-notification {
                bottom: 10px;
                right: 10px;
                left: 10px;
                justify-content: center;
            }
        }
    `;
  document.head.appendChild(style);
})();

/**
 * Public Interactivity Script
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Menu Drawer
  const menuToggle = document.getElementById('mobileMenuToggle');
  const mobileDrawer = document.getElementById('mobileDrawer');
  const closeDrawer = document.getElementById('closeDrawer');

  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener('click', () => {
      mobileDrawer.classList.add('is-open');
      menuToggle.setAttribute('aria-expanded', 'true');
      document.body.style.overflow = 'hidden';
    });

    const closeDrawerHandler = () => {
      mobileDrawer.classList.remove('is-open');
      menuToggle.setAttribute('aria-expanded', 'false');
      document.body.style.overflow = '';
    };

    if (closeDrawer) {
      closeDrawer.addEventListener('click', closeDrawerHandler);
    }

    mobileDrawer.addEventListener('click', (e) => {
      if (e.target === mobileDrawer) {
        closeDrawerHandler();
      }
    });
  }

  // 2. Accessible FAQ Accordions
  const faqButtons = document.querySelectorAll('.faq-question-btn');
  faqButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const item = button.closest('.faq-item');
      const isExpanded = button.getAttribute('aria-expanded') === 'true';

      // Close all other items for clean UX
      document.querySelectorAll('.faq-item').forEach((otherItem) => {
        if (otherItem !== item) {
          otherItem.classList.remove('is-active');
          const otherBtn = otherItem.querySelector('.faq-question-btn');
          if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
        }
      });

      // Toggle current
      if (isExpanded) {
        item.classList.remove('is-active');
        button.setAttribute('aria-expanded', 'false');
      } else {
        item.classList.add('is-active');
        button.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // 3. Image preview on file input (if any on public forms)
  const imageInputs = document.querySelectorAll('input[type="file"][data-preview]');
  imageInputs.forEach(input => {
    input.addEventListener('change', () => {
      const targetId = input.getAttribute('data-preview');
      const previewEl = document.getElementById(targetId);
      if (previewEl && input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
          previewEl.src = e.target.result;
          previewEl.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
      }
    });
  });
});

/**
 * Admin Panel Interactivity Script
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Auto-generate slug from title/name input
  const titleInput = document.querySelector('[data-slug-source]');
  const slugInput = document.querySelector('[data-slug-target]');

  if (titleInput && slugInput) {
    titleInput.addEventListener('input', () => {
      // Only auto-generate if target hasn't been manually edited or is empty
      if (!slugInput.dataset.manualEdit) {
        const text = titleInput.value.toLowerCase()
          .replace(/[^\w\s-]/g, '')
          .replace(/[\s_-]+/g, '-')
          .replace(/^-+|-+$/g, '');
        slugInput.value = text;
      }
    });

    slugInput.addEventListener('input', () => {
      slugInput.dataset.manualEdit = 'true';
    });
  }

  // 2. Image live preview
  const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
  fileInputs.forEach(input => {
    input.addEventListener('change', () => {
      const targetId = input.getAttribute('data-preview');
      const previewImg = document.getElementById(targetId);
      if (previewImg && input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
          previewImg.src = e.target.result;
          previewImg.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
      }
    });
  });

  // 3. Delete confirmation handler
  const deleteForms = document.querySelectorAll('form[data-confirm]');
  deleteForms.forEach(form => {
    form.addEventListener('submit', (e) => {
      const message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });

  // 4. Modal management for quick edit / additions
  const modalTriggers = document.querySelectorAll('[data-open-modal]');
  modalTriggers.forEach(btn => {
    btn.addEventListener('click', () => {
      const modalId = btn.getAttribute('data-open-modal');
      const modal = document.getElementById(modalId);
      if (modal) {
        modal.style.display = 'flex';
      }
    });
  });

  const modalCloses = document.querySelectorAll('[data-close-modal]');
  modalCloses.forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = btn.closest('.admin-modal-backdrop');
      if (modal) {
        modal.style.display = 'none';
      }
    });
  });
});

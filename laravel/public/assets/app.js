(() => {
  'use strict';
  const menuButton = document.querySelector('.menu-toggle');
  const navigation = document.querySelector('.nav');
  const closeMenu = () => {
    navigation?.classList.remove('is-open');
    menuButton?.setAttribute('aria-expanded', 'false');
  };
  menuButton?.addEventListener('click', () => {
    const open = navigation.classList.toggle('is-open');
    menuButton.setAttribute('aria-expanded', String(open));
  });
  document.addEventListener('click', event => {
    if (!event.target.closest('.site-header')) closeMenu();
  });
  navigation?.addEventListener('click', event => {
    if (event.target.closest('a')) closeMenu();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && navigation?.classList.contains('is-open')) {
      closeMenu();
      menuButton.focus();
    }
  });
  matchMedia('(min-width: 1101px)').addEventListener('change', closeMenu);

  // Theme đã được đặt sẵn trong <head>; nút này chỉ đổi và nhớ lựa chọn.
  const root = document.documentElement;
  const themeButton = document.querySelector('.theme-toggle');
  const applyTheme = theme => {
    root.dataset.theme = theme;
    themeButton.setAttribute('aria-pressed', String(theme === 'dark'));
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', theme === 'dark' ? '#07100b' : '#0a4a24');
  };
  if (themeButton) {
    themeButton.hidden = false;
    applyTheme(root.dataset.theme === 'dark' ? 'dark' : 'light');
    themeButton.addEventListener('click', () => {
      const theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
      applyTheme(theme);
      try { localStorage.setItem('theme', theme); } catch { /* chế độ riêng tư: chỉ đổi cho trang này */ }
    });
  }

  const filterButtons = document.querySelectorAll('[data-filter]');
  const filters = document.querySelector('.filters');
  if (filters) filters.hidden = false;
  const galleryItems = [...document.querySelectorAll('.gallery-item')];
  const status = document.querySelector('.filter-status');
  filterButtons.forEach(button => button.addEventListener('click', () => {
    filterButtons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    galleryItems.forEach(item => { item.hidden = button.dataset.filter !== 'all' && item.dataset.category !== button.dataset.filter; });
    if (status) status.textContent = `${galleryItems.filter(item => !item.hidden).length} ${status.dataset.unit} · ${button.textContent.trim()}`;
  }));

  const dialog = document.querySelector('.lightbox');
  if (dialog) {
    let current = 0;
    let opener;
    const visible = () => galleryItems.filter(item => !item.hidden);
    const show = index => {
      const items = visible();
      current = (index + items.length) % items.length;
      const source = items[current].querySelector('img');
      const target = dialog.querySelector('.lightbox-image');
      target.src = source.src;
      target.alt = source.alt;
      dialog.querySelector('.lightbox-caption').textContent = `${current + 1} / ${items.length} — ${source.alt}`;
    };
    galleryItems.forEach(item => item.querySelector('.gallery-open').addEventListener('click', event => {
      event.preventDefault();
      opener = event.currentTarget;
      show(visible().indexOf(item));
      dialog.showModal();
      document.body.classList.add('modal-open');
    }));
    dialog.querySelector('[data-prev]').addEventListener('click', () => show(current - 1));
    dialog.querySelector('[data-next]').addEventListener('click', () => show(current + 1));
    dialog.querySelector('.close-dialog').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    dialog.addEventListener('keydown', event => {
      if (event.key === 'Escape') { event.preventDefault(); dialog.close(); }
      if (event.key === 'ArrowLeft') { event.preventDefault(); show(current - 1); }
      if (event.key === 'ArrowRight') { event.preventDefault(); show(current + 1); }
    });
    dialog.addEventListener('close', () => {
      document.body.classList.remove('modal-open');
      opener?.focus();
    });
  }

  // Form liên hệ gửi thẳng lên server; sau khi gửi, đưa người dùng tới thông báo kết quả.
  document.querySelector('.contact-form .form-result')?.focus();
})();

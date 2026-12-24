// Tương tác chung của trang quản trị. Không có file này mọi form vẫn gửi được, chỉ kém tiện hơn.
(() => {
  'use strict';
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const FAILED = 'Chưa lưu được. Hãy tải lại trang rồi thử lại.';

  /* Thông báo */
  const flashTimer = flash => {
    if (flash.classList.contains('bad')) return;
    let timer;
    const start = () => { timer = setTimeout(() => flash.remove(), 7000); };
    ['mouseenter', 'focusin'].forEach(type => flash.addEventListener(type, () => clearTimeout(timer)));
    ['mouseleave', 'focusout'].forEach(type => flash.addEventListener(type, start));
    start();
  };
  const notify = (text, bad = false) => {
    $$('.flash').forEach(flash => flash.remove());
    const flash = document.createElement('div');
    flash.className = `flash${bad ? ' bad' : ''}`;
    flash.setAttribute('role', bad ? 'alert' : 'status');
    const close = document.createElement('button');
    Object.assign(close, { type: 'button', textContent: '×' });
    close.setAttribute('aria-label', 'Đóng thông báo');
    close.dataset.close = '.flash';
    document.body.append(flash);
    flash.append(text, close); // thêm chữ sau khi vùng thông báo đã có trong trang để trình đọc màn hình đọc được
    flashTimer(flash);
  };
  $$('.flash').forEach(flashTimer);
  window.adminNotify = notify;

  /* Gửi form ngầm, dùng cho công tắc hiện/ẩn và sắp xếp */
  const send = async (form, submitter) => {
    const response = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json' }, body: new FormData(form, submitter), keepalive: true }); // keepalive: rời trang ngay sau khi bấm vẫn lưu xong
    if (!response.ok) throw new Error(String(response.status));
  };

  /* Có thay đổi chưa lưu */
  let leaving = false;
  const markDirty = (form, dirty = true) => {
    form.classList.toggle('is-dirty', dirty);
    const state = form.querySelector('.save-state');
    if (state) state.textContent = dirty ? 'Có thay đổi chưa lưu' : '';
    $$('[data-discard]', form).forEach(button => { button.hidden = !dirty; });
  };
  $$('form[data-guard]').forEach(form => {
    markDirty(form, form.dataset.guard === 'dirty'); // "dirty": server trả lại form vì có lỗi
    form.addEventListener('input', ({ target }) => { if (target.name) markDirty(form); }); // ô tìm không có name nên không tính
    form.addEventListener('submit', () => { leaving = true; });
  });
  // Bấm Gọi, Gửi email không rời trang thật, đừng hỏi lại khi ghi chú còn dở.
  document.addEventListener('click', ({ target }) => {
    if (!target.closest('a[href^="tel:"], a[href^="mailto:"]')) return;
    leaving = true;
    setTimeout(() => { leaving = false; }, 1000);
  });
  addEventListener('beforeunload', event => { if (!leaving && document.querySelector('form.is-dirty')) event.preventDefault(); });

  /* Hỏi lại trước khi xóa */
  const dialog = document.getElementById('confirm');
  let pending;
  document.addEventListener('submit', event => {
    const form = event.target;
    if (dialog && form.dataset.confirm) {
      event.preventDefault();
      pending = form;
      dialog.querySelector('h2').textContent = form.dataset.confirm;
      dialog.querySelector('p').textContent = form.dataset.confirmText ?? 'Không lấy lại được sau khi xóa.';
      dialog.querySelector('[data-yes]').textContent = form.dataset.confirmYes ?? 'Xóa';
      dialog.showModal();
      return;
    }
    if (form.matches('.toggle')) {
      event.preventDefault();
      toggle(form);
    }
    if (form.id === 'order' && event.submitter?.name === 'move') {
      event.preventDefault();
      const [id, direction] = event.submitter.value.split(':');
      move(document.getElementById(`muc-${id}`), direction);
      event.submitter.focus();
    }
  });
  dialog?.querySelector('[data-yes]').addEventListener('click', () => { leaving = true; pending.submit(); });

  /* Hiện / ẩn trên website */
  const toggle = async form => {
    const button = form.querySelector('[role=switch]');
    const input = form.elements.published;
    const show = input.value === '1';
    const apply = on => {
      button.setAttribute('aria-checked', String(on));
      input.value = on ? '0' : '1';
      form.closest('.row').classList.toggle('is-off', !on);
    };
    const request = send(form);
    apply(show);
    try {
      await request;
      notify(show ? 'Đã hiện trên website.' : 'Đã ẩn khỏi website.');
    } catch { apply(!show); notify(FAILED, true); }
  };

  /* Danh sách: thẻ phân loại, ô tìm, sắp xếp */
  const list = document.querySelector('.rows');
  const plain = text => text.normalize('NFD').replace(/\p{M}/gu, '').replace(/đ/gi, 'd').toLowerCase();
  const tabs = $$('.tabs [data-tab]');
  const find = document.querySelector('[data-find]');
  let tab = new URLSearchParams(location.search).get('nhom') ?? '';
  const filter = () => {
    const words = plain(find?.value ?? '').split(/\s+/).filter(Boolean);
    let shown = 0;
    $$('.row', list).forEach(row => {
      const text = plain($$('.row-main, .row-cell, .row-meta', row).map(part => part.textContent).join(' '));
      const match = (!tab || row.dataset.tab === tab) && words.every(word => text.includes(word));
      row.hidden = !match;
      shown += match;
    });
    tabs.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.tab === tab)));
    list.closest('.list').dataset.tab = tab; // admin.css xếp thẻ ảnh thành lưới
    $$('[data-tab-note]').forEach(note => { note.hidden = note.dataset.tabNote !== tab; });
    $$('[data-add]').forEach(link => { link.href = link.dataset.add + (tab ? `?nhom=${encodeURIComponent(tab)}` : ''); });
    const none = document.querySelector('[data-none]');
    if (none) none.hidden = shown > 0;
  };
  if (list && (tabs.length || find)) {
    if (!tabs.some(button => button.dataset.tab === tab)) tab = '';
    tabs.forEach(button => button.addEventListener('click', () => {
      tab = button.dataset.tab;
      history.replaceState(null, '', tab ? `?nhom=${encodeURIComponent(tab)}` : location.pathname);
      filter();
    }));
    find?.addEventListener('input', filter);
    $$('.js-only').forEach(element => { element.hidden = false; });
    filter();
  }

  let saving = Promise.resolve();
  let waiting = 0;
  const saveOrder = () => {
    // Gửi lần lượt: hai lần bấm liền nhau không được ghi đè sai thứ tự.
    waiting++;
    saving = saving.then(() => { waiting--; return send(document.getElementById('order')); })
      .then(() => { document.querySelector('[data-order-state]').textContent = 'Đã lưu thứ tự.'; }, () => notify(FAILED, true));
  };
  // Rời trang khi lần lưu sau còn đợi lần trước: gửi luôn thứ tự cuối cùng.
  addEventListener('pagehide', () => { if (waiting) send(document.getElementById('order')).catch(() => {}); });
  const move = (row, direction) => {
    const next = direction === 'up' ? 'previousElementSibling' : 'nextElementSibling';
    let other = row[next];
    while (other?.hidden) other = other[next];
    if (!other) return;
    other[direction === 'up' ? 'before' : 'after'](row);
    saveOrder();
  };
  const sorting = on => {
    document.querySelector('.list').classList.toggle('is-sorting', on);
    $$('.row', list).forEach(row => { row.draggable = on; });
    if (on) document.querySelector('.sort-bar [data-sort]').focus();
  };
  if (document.querySelector('.list.is-sorting')) sorting(true); // mở thẳng ?sap-xep=1
  document.addEventListener('click', event => {
    const sort = event.target.closest('[data-sort]');
    if (sort) { event.preventDefault(); sorting(sort.dataset.sort === 'on'); }
  });
  let dragged;
  list?.addEventListener('dragstart', event => {
    if (!list.closest('.is-sorting')) return; // ảnh và link tự kéo được, ngoài chế độ sắp xếp không được đổi thứ tự
    dragged = event.target.closest('.row');
    dragged.classList.add('is-dragging');
  });
  list?.addEventListener('dragover', event => {
    const over = event.target.closest('.row');
    if (!dragged || !over) return;
    event.preventDefault();
    if (over === dragged) return;
    const box = over.getBoundingClientRect();
    over[event.clientY < box.top + box.height / 2 ? 'before' : 'after'](dragged);
  });
  list?.addEventListener('dragend', () => {
    if (!dragged) return;
    dragged.classList.remove('is-dragging');
    dragged = null;
    saveOrder();
  });

  /* Form: ngôn ngữ, ảnh, trường theo nhóm, nút định dạng */
  $$('form[data-lang]').forEach(form => {
    const pairs = $$('.pair', form).map(pair => [pair.querySelector(':not(.en) > :is(input, textarea)'), pair.querySelector('.en > :is(input, textarea)')]).filter(([vi, en]) => vi && en);
    const count = () => {
      const missing = pairs.filter(([vi, en]) => !en.value.trim() && /[À-ỹĐđ]/.test(vi.value) && !vi.closest('[hidden]')).length;
      $$('.miss', form).forEach(label => { label.textContent = missing ? `thiếu ${missing}` : ''; });
    };
    const show = lang => {
      form.dataset.lang = lang;
      $$('.seg [data-lang]', form).forEach(button => button.setAttribute('aria-pressed', String(button.dataset.lang === lang)));
      form.dispatchEvent(new CustomEvent('languagechange'));
    };
    $$('.seg [data-lang]', form).forEach(button => button.addEventListener('click', () => show(button.dataset.lang)));
    const group = form.elements.category;
    const byGroup = () => {
      // Ảnh thư viện và công trình đang triển khai không dùng hết các ô: chỉ hiện ô có tác dụng trên website.
      const value = ['done', 'ongoing'].includes(group.value) ? group.value : 'photo';
      $$('[data-when]', form).forEach(field => { field.hidden = !field.dataset.when.split(' ').includes(value); });
      count();
    };
    if (group && form.querySelector('[data-when]')) { group.addEventListener('change', byGroup); byGroup(); }
    form.addEventListener('input', count);
    count();
    show(form.querySelector('.en [aria-invalid]') ? 'en' : form.dataset.lang || 'vi');
  });

  document.addEventListener('change', ({ target }) => {
    if (target.type !== 'file') return;
    // Báo ngay ảnh quá 5 MB, khỏi chờ tải lên; server vẫn kiểm tra lại (ImageUpload).
    const [file] = target.files;
    target.setCustomValidity(file?.size > 5 * 1024 * 1024 ? 'Ảnh lớn hơn 5 MB. Hãy chọn ảnh nhỏ hơn.' : '');
    if (!target.reportValidity() || !file) return;
    const box = target.closest('.picture, .phrase');
    const image = box.querySelector('img');
    image.src = URL.createObjectURL(file);
    image.hidden = false;
    box.querySelector('[data-file-name]').textContent = `Ảnh mới: ${file.name}. Bấm Lưu để dùng.`;
    target.dispatchEvent(new CustomEvent('picked', { bubbles: true, detail: image.src }));
  });

  let lastArea; // nút định dạng tác động lên ô nội dung (Việt hoặc English) vừa đứng
  document.addEventListener('focusin', ({ target }) => { if (target.matches('textarea')) lastArea = target; });
  document.addEventListener('click', async event => {
    const { target } = event;
    $$('.menu[open]').forEach(menu => { if (!menu.contains(target)) menu.open = false; });
    const close = target.closest('[data-close]');
    if (close) close.closest(close.dataset.close).remove();
    const copy = target.closest('[data-copy]');
    if (copy) { await navigator.clipboard.writeText(copy.dataset.copy); notify(`Đã chép ${copy.dataset.copy}`); }
    const reveal = target.closest('[data-reveal]');
    if (reveal) {
      const input = reveal.previousElementSibling;
      input.type = input.type === 'password' ? 'text' : 'password';
      reveal.textContent = input.type === 'password' ? 'Hiện' : 'Ẩn';
      reveal.setAttribute('aria-pressed', String(input.type === 'text'));
    }
    const prefix = target.closest('[data-prefix]');
    if (prefix) {
      const area = lastArea?.id === `${prefix.dataset.for}_en` ? lastArea : document.getElementById(prefix.dataset.for);
      const start = area.value.lastIndexOf('\n', area.selectionStart - 1) + 1;
      area.focus();
      if (area.value.startsWith(prefix.dataset.prefix, start)) area.setRangeText('', start, start + prefix.dataset.prefix.length, 'end');
      else area.setRangeText(prefix.dataset.prefix, start, start, 'end');
      area.dispatchEvent(new Event('input', { bubbles: true }));
    }
    const discard = target.closest('[data-discard]');
    if (discard) { leaving = true; discard.closest('form').reset(); location.reload(); } // reset: Firefox giữ chữ đã gõ khi tải lại trang
  });
  document.addEventListener('keydown', event => {
    const menu = event.key === 'Escape' && document.querySelector('.menu[open]');
    if (menu) { menu.open = false; menu.querySelector('summary').focus(); }
  });

  // Mở một yêu cầu là tải lại trang: đưa danh sách về đúng dòng đang mở thay vì nhảy lên đầu.
  const opened = document.querySelector('.inbox-list [aria-current]');
  if (opened) {
    const box = opened.closest('.inbox-list');
    box.scrollTop = opened.offsetTop - box.clientHeight / 2; // không dùng scrollIntoView vì nó cuộn cả trang
  }
  document.querySelector('.notice.bad')?.focus();
})();

// Sửa chữ trên trang: nối các ô nhập với trang thật trong iframe cùng tên miền.
// Ở chế độ xem thử, server bọc mỗi câu của t() thành \uE000{mã}{dữ liệu thay vào}\uE001{câu}\uE002 và thêm #{mã} vào ảnh của page_image()
// (PageTexts::mark), nên biết chính xác câu nào của ô nào, kể cả câu lặp lại, câu trùng chữ với menu và câu có dữ liệu thay vào như :company.
(() => {
  'use strict';
  const form = document.querySelector('.editor');
  const frame = form.querySelector('iframe');
  const view = form.querySelector('.ed-view');
  const note = form.querySelector('.ed-panel > .ed-note');
  const list = form.querySelector('.phrases');
  const none = form.querySelector('[data-none]');
  const unseen = form.querySelector('.hidden-phrases');
  const find = form.querySelector('[data-find-phrase]');
  const previews = form.querySelector('[data-preview]');
  const phrases = [...form.querySelectorAll('.phrase')];
  const phraseOf = new Map(phrases.map(phrase => [phrase.dataset.id, phrase]));
  const sources = JSON.parse(document.getElementById('sources').textContent); // {phrases: {mã: {tên phần: link}}, items: {chữ hoặc ảnh đang hiện: {tên danh sách: link}}}
  const narrow = matchMedia('(max-width: 800px)');
  const tidy = text => text.replace(/\s+/g, ' ').trim();
  let spots = new Map(); // mã => [{element, values}]
  let phone = false;

  form.classList.add('is-live');
  form.querySelector('.ed-stage').hidden = false;

  const field = phrase => phrase.querySelector(form.dataset.lang === 'en' ? '.en textarea' : 'textarea');
  const first = phrase => spots.get(phrase.dataset.id)?.[0].element;
  const isEdited = input => input.value.trim() !== '' && input.value.trim() !== input.dataset.original.trim();

  /* Tìm vị trí từng câu trong trang */
  const scan = page => {
    const add = (id, spot) => spots.set(id, [...(spots.get(id) ?? []), spot]);
    const walker = page.createTreeWalker(page.body, NodeFilter.SHOW_TEXT);
    const nodes = [];
    while (walker.nextNode()) if (walker.currentNode.data.includes('\uE000')) nodes.push(walker.currentNode);
    nodes.forEach(node => {
      const parts = node.data.split(/\uE000([0-9a-f]{32})([^\uE001]*)\uE001([^\uE002]*)\uE002/);
      const fragment = page.createDocumentFragment();
      for (let i = 0; i < parts.length; i += 4) {
        fragment.append(parts[i]);
        if (i + 1 >= parts.length) break;
        const element = page.createElement('nh-cau');
        element.dataset.id = parts[i + 1];
        element.textContent = parts[i + 3];
        fragment.append(element);
        add(parts[i + 1], { element, values: Object.entries(JSON.parse(parts[i + 2] || '{}')) });
      }
      node.replaceWith(fragment);
    });
    page.querySelectorAll('img[src*="#"]').forEach(element => {
      element.dataset.id = element.getAttribute('src').split('#')[1];
      add(element.dataset.id, { element });
    });
  };

  const paint = phrase => {
    const image = phrase.querySelector('img');
    const input = field(phrase);
    (spots.get(phrase.dataset.id) ?? []).forEach(({ element, values }) => {
      if (image) element.src = image.src;
      else element.textContent = values.reduce((text, [name, value]) => text.replaceAll(`:${name}`, () => value), input.value.trim() || input.dataset.original);
    });
  };
  const state = phrase => {
    const input = field(phrase);
    if (input) phrase.querySelectorAll('.edited, [data-restore]').forEach(element => { element.hidden = !isEdited(input); });
  };

  /* Chọn một câu */
  const select = (phrase, from) => {
    phrases.forEach(item => item.classList.toggle('is-active', item === phrase));
    note.hidden = true;
    frame.contentDocument?.querySelectorAll('.nh-on').forEach(element => element.classList.remove('nh-on'));
    if (!phrase) return;
    const found = spots.get(phrase.dataset.id) ?? [];
    found.forEach(({ element }) => element.classList.add('nh-on'));
    if (from !== 'page') found[0]?.element.scrollIntoView({ block: 'center' });
    if (from === 'field') return;
    if (find.value) { find.value = ''; search(); }
    if (unseen?.contains(phrase)) unseen.open = true;
    phrase.scrollIntoView({ block: 'center' });
    if (from !== 'page') return;
    (field(phrase) ?? phrase.querySelector('input')).focus({ preventScroll: true });
    // Trên điện thoại ô sửa trượt lên làm trang ngắn lại: giữ câu đang sửa trong tầm nhìn.
    if (narrow.matches) requestAnimationFrame(() => found[0]?.element.scrollIntoView({ block: 'nearest' }));
  };
  const explain = (text, links = {}) => {
    select(null);
    note.replaceChildren(text);
    Object.entries(links).forEach(([label, href], i) => {
      note.append(`${i ? '. Hoặc trong ' : ''}“${label}”. `);
      if (!href) { note.append('Hãy nhờ quản trị viên sửa.'); return; }
      const link = document.createElement('a');
      Object.assign(link, { href, textContent: 'Mở để sửa' });
      note.append(link);
    });
    note.hidden = false;
  };

  const clicked = event => {
    event.preventDefault();
    event.stopPropagation();
    const id = (event.target.closest('[data-id]') ?? event.target.querySelector(':scope > nh-cau'))?.dataset.id;
    if (phraseOf.has(id)) { select(phraseOf.get(id), 'page'); return; }
    if (sources.phrases[id]) { explain('Câu này sửa ở ', sources.phrases[id]); return; }
    for (let element = event.target, i = 0; element && i < 4; element = element.parentElement, i++) {
      const own = [...element.childNodes].filter(node => node.nodeType === Node.TEXT_NODE).map(node => node.data);
      const texts = element.tagName === 'IMG' ? [new URL(element.src).pathname] : [element.textContent, ...own].map(tidy);
      const known = texts.find(text => Object.hasOwn(sources.items, text));
      if (known) { explain('Mục này nằm trong ', sources.items[known]); return; }
    }
    // Trang chi tiết: chữ không nhận ra được trong phần nội dung là của chính mục đang xem.
    const source = JSON.parse(previews?.selectedOptions[0].dataset.source ?? '{}');
    if (Object.keys(source).length && event.target.closest('main')) { explain('Mục này nằm trong ', source); return; }
    explain('Phần này cố định (menu, nút bấm, nhãn ô nhập), không sửa được ở đây.');
  };

  /* Xếp các ô theo thứ tự trên trang, dưới tiêu đề của phần chứa chúng */
  const group = () => {
    const focused = document.activeElement;
    list.querySelectorAll('.ph-group').forEach(heading => heading.remove());
    const visible = phrases.filter(phrase => !unseen?.contains(phrase));
    const found = visible.filter(first).sort((a, b) => (first(a).compareDocumentPosition(first(b)) & Node.DOCUMENT_POSITION_PRECEDING ? 1 : -1));
    let last;
    [...found, ...visible.filter(phrase => !first(phrase))].forEach(phrase => {
      const section = first(phrase) ? first(phrase).closest('section, header, footer, .topbar') ?? first(phrase).closest('main > *') : null;
      if (section !== last) {
        last = section;
        const heading = document.createElement('h2');
        heading.className = 'ph-group';
        heading.textContent = section ? tidy(section.querySelector('h1, h2')?.innerText ?? 'Đầu và cuối trang') : `Không có ở trang đang xem thử${previews ? ', hãy chọn trang khác ở phía trên' : ''}`;
        (unseen ?? none).before(heading);
      }
      (unseen ?? none).before(phrase);
    });
    if (focused !== document.activeElement) focused.focus({ preventScroll: true });
    return found;
  };

  /* Trang xem thử */
  const fit = () => {
    const width = narrow.matches ? view.clientWidth : phone ? 390 : Math.max(1280, view.clientWidth);
    const scale = Math.min(1, view.clientWidth / width);
    Object.assign(frame.style, { width: `${width}px`, height: `${view.clientHeight / scale}px`, transform: `scale(${scale})`, left: `${(view.clientWidth - width * scale) / 2}px` });
  };
  // inert: chưa nối xong thì chưa cho bấm, nếu không link trong trang sẽ chạy thật.
  const load = () => { frame.classList.remove('is-ready'); frame.inert = true; frame.src = frame.dataset[form.dataset.lang]; };
  frame.addEventListener('load', () => {
    const page = frame.contentDocument;
    if (page && !page.body?.children.length) return;
    spots = new Map();
    if (page) scan(page);
    const found = group();
    if (!spots.size) { explain('Chưa xem thử được trang này. Hãy tải lại trang; vẫn sửa được bằng danh sách câu.'); return; }
    page.documentElement.dataset.theme = 'light';
    const style = page.createElement('style');
    style.textContent = `* { cursor: default !important; scroll-behavior: auto !important; } .contact-bubbles { display: none !important; }
      nh-cau, img[data-id] { cursor: pointer !important; border-radius: 2px; } nh-cau:hover, img[data-id]:hover { outline: 2px dashed #f69223; outline-offset: 3px; }
      .nh-on { outline: 3px solid #f69223 !important; outline-offset: 3px; } nh-cau.nh-on { background: rgba(246, 146, 35, .22); }`;
    page.head.append(style);
    page.addEventListener('click', clicked, true);
    ['mousedown', 'auxclick', 'dragstart', 'submit'].forEach(type => page.addEventListener(type, event => event.preventDefault(), true));
    phrases.forEach(paint);
    fit();
    frame.inert = false;
    frame.classList.add('is-ready');
    const active = form.querySelector('.phrase.is-active') ?? phraseOf.get(location.hash.slice(5, 37)); // #cau-{mã} hoặc #cau-{mã}-en
    if (active) select(active, 'load');
    else if (found.length) first(found[0]).scrollIntoView({ block: 'center' }); // phần dùng chung có thể nằm giữa trang
  });
  new ResizeObserver(fit).observe(view);

  form.addEventListener('focusin', event => {
    const phrase = event.target.closest('.phrase');
    if (phrase && !phrase.classList.contains('is-active')) select(phrase, 'field');
  });
  form.addEventListener('input', event => {
    const phrase = event.target.closest('.phrase');
    if (phrase) { paint(phrase); state(phrase); }
  });
  form.addEventListener('picked', ({ target }) => { // admin.js đã đổi ảnh trong ô
    const phrase = target.closest('.phrase');
    const reset = phrase.querySelector('[name="reset_images[]"]');
    if (reset) reset.checked = false;
    paint(phrase);
  });
  form.addEventListener('languagechange', () => { phrases.forEach(state); load(); });
  form.addEventListener('change', ({ target }) => {
    if (target === previews) { Object.assign(frame.dataset, { vi: target.selectedOptions[0].dataset.vi, en: target.selectedOptions[0].dataset.en }); load(); }
    if (target.name === 'reset_images[]') {
      const phrase = target.closest('.phrase');
      const image = phrase.querySelector('img');
      phrase.querySelector('[type=file]').value = '';
      phrase.querySelector('[data-file-name]').textContent = target.checked ? 'Bấm Lưu để dùng lại ảnh gốc.' : 'Tối đa 5 MB';
      image.src = target.checked ? image.dataset.original : image.dataset.current;
      paint(phrase);
    }
  });
  // Trình duyệt giữ phần sau dấu # qua lần chuyển trang khi lưu: trở lại đúng câu và ngôn ngữ đang sửa.
  form.addEventListener('submit', () => {
    const active = form.querySelector('.phrase.is-active');
    if (active) form.action = `${form.action.split('#')[0]}#${active.id}${form.dataset.lang === 'en' ? '-en' : ''}`;
  });
  const switchTo = lang => { if (form.dataset.lang !== lang) form.querySelector(`.seg [data-lang="${lang}"]`).click(); };
  form.addEventListener('click', event => {
    const outdated = event.target.closest('[data-to]');
    if (outdated) {
      event.preventDefault();
      switchTo(outdated.dataset.to);
      select(phraseOf.get(outdated.hash.slice(5)), 'page');
    }
    const restore = event.target.closest('[data-restore]');
    if (restore) {
      const input = field(restore.closest('.phrase'));
      input.value = input.dataset.original;
      input.dispatchEvent(new Event('input', { bubbles: true }));
      input.focus();
    }
    const size = event.target.closest('[data-size]');
    if (size) {
      phone = size.dataset.size === 'phone';
      form.querySelectorAll('[data-size]').forEach(button => button.setAttribute('aria-pressed', String(button === size)));
      fit();
    }
    const mode = event.target.closest('[data-show]');
    if (mode) {
      form.dataset.view = mode.dataset.show;
      form.querySelectorAll('[data-show]').forEach(button => button.setAttribute('aria-pressed', String(button === mode)));
    }
  });
  const plain = text => text.normalize('NFD').replace(/\p{M}/gu, '').replace(/đ/gi, 'd').toLowerCase();
  const search = () => {
    note.hidden = true;
    const words = plain(find.value).split(/\s+/).filter(Boolean);
    phrases.forEach(phrase => {
      const text = plain([...phrase.querySelectorAll('textarea')].map(input => input.value).join(' '));
      phrase.hidden = !words.every(word => text.includes(word));
    });
    form.classList.toggle('is-finding', words.length > 0);
    if (unseen) unseen.open = words.length > 0 && phrases.some(phrase => !phrase.hidden && unseen.contains(phrase));
    none.hidden = phrases.some(phrase => !phrase.hidden);
  };
  find.addEventListener('input', search);
  find.addEventListener('keydown', event => { if (event.key === 'Enter') event.preventDefault(); });

  form.dataset.view = 'page';
  if (location.hash.endsWith('-en') && form.dataset.lang !== 'en') switchTo('en');
  else { phrases.forEach(state); load(); }
})();

// Bong bóng trợ lý (admin/assistant.blade.php). Server gửi từng sự kiện qua luồng text/event-stream: text, step, approval, result, error, done.
// Mọi chữ từ server và từ mô hình chỉ được đưa vào trang bằng textContent; link chỉ nhận đường dẫn trong website.
(() => {
  'use strict';
  const root = document.querySelector('[data-assistant]');
  if (!root) return;
  const { url, token } = root.dataset;
  const ui = Object.fromEntries([...root.querySelectorAll('[data-as]')].map(node => [node.dataset.as, node]));
  const calm = matchMedia('(prefers-reduced-motion: reduce)');
  const phone = matchMedia('(max-width: 800px)');
  const MAX_PHOTOS = 5;
  const MAX_SIDE = 1600;
  const REFUSED = 'Đã bỏ, không thay đổi gì.';

  const el = (tag, className = '', ...children) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    node.append(...children);
    return node;
  };
  const icon = name => ui.icons.content.querySelector(`[data-icon="${name}"] svg`).cloneNode(true);
  const button = (text, className, onClick) => {
    const node = el('button', className, text);
    node.type = 'button';
    node.addEventListener('click', onClick);
    return node;
  };
  const localPath = value => (/^\/(?![/\\])[^\s\\]*$/.test(value ?? '') ? value : null);
  const link = (text, href) => {
    const node = el('a', '', text);
    node.href = href;
    if (!href.startsWith('/admin')) Object.assign(node, { target: '_blank', rel: 'noopener' });
    return node;
  };
  const image = (src, alt) => Object.assign(el('img'), { src, alt });
  const animate = (node, frames, options) => (calm.matches ? null : node.animate(frames, { easing: 'cubic-bezier(.2, .8, .2, 1)', ...options }));

  /* Trạng thái */
  let live = null; // AbortController của lượt đang chạy
  let restored = false;
  let changed = false; // đã lưu gì đó mà trang bên ngoài chưa tải lại
  let reloadTimer;
  let reloading = false;
  let photos = []; // [{ blob, src }]
  let shrinking = 0;
  let answer = null; // đoạn trả lời đang hiện dần: { node, text, shown }
  let spoken = [];
  const steps = new Map();
  const cards = new Map(); // thẻ chưa có kết quả, theo id
  let decisions = {};
  let allBar = null;

  const undecided = () => [...cards.values()].filter(card => card.open);
  const say = text => { ui.voice.textContent = text; };
  const status = () => {
    const waiting = undecided().length;
    root.classList.toggle('is-working', Boolean(live));
    ui.state.textContent = live ? 'Đang làm…' : waiting ? `Chờ đồng ý ${waiting} việc` : 'Sẵn sàng';
    ui.send.setAttribute('aria-label', live ? 'Dừng' : 'Gửi');
    ui.send.title = live ? 'Dừng' : 'Gửi';
    ui.new.hidden = root.classList.contains('is-new');
    ui.badge.hidden = !waiting;
    ui.badge.replaceChildren(waiting ? String(waiting) : '');
    ui.orb.setAttribute('aria-label', `Mở trợ lý Ngân Hà${live ? ', đang làm' : waiting ? `, ${waiting} việc chờ đồng ý` : ''}`);
    spin?.updatePlaybackRate(live ? 9 : 1);
  };

  /* Nội dung trò chuyện */
  const pinned = () => ui.log.scrollHeight - ui.log.scrollTop - ui.log.clientHeight < 90;
  const toEnd = () => { ui.log.scrollTop = ui.log.scrollHeight; };
  const keepEnd = change => {
    const stay = pinned();
    change();
    if (stay) toEnd();
    ui.down.hidden = pinned();
  };
  const thinking = el('p', 'as-think', el('i'), 'Đang suy nghĩ…');
  const add = (node, replay = false) => {
    if (!replay) node.classList.add('as-enter');
    keepEnd(() => { ui.log.append(node); if (thinking.isConnected) ui.log.append(thinking); });
    return node;
  };
  const think = on => keepEnd(() => (on ? ui.log.append(thinking) : thinking.remove()));

  const inline = (node, text) => {
    let from = 0;
    // Dấu ** chưa đóng vẫn in đậm: chữ đang hiện dần.
    for (const match of text.matchAll(/\*\*(.+?)(?:\*\*|$)|\[([^\]]+)\]\(([^)\s]+)\)/g)) {
      const [all, bold, label, href] = match;
      node.append(text.slice(from, match.index), bold ? el('strong', '', bold) : localPath(href) ? link(label, href) : all);
      from = match.index + all.length;
    }
    node.append(text.slice(from));
    return node;
  };
  const format = (node, text) => {
    const blocks = [];
    let list = null;
    let paragraph = null;
    text.split('\n').forEach(line => {
      const item = line.match(/^\s*(?:[-*•]|(\d+)[.)])\s+(.*)/);
      if (item) {
        const tag = item[1] ? 'ol' : 'ul';
        if (list?.localName !== tag) {
          list = el(tag);
          if (item[1]) list.start = Number(item[1]);
          blocks.push(list);
        }
        list.append(inline(el('li'), item[2]));
        paragraph = null;
      } else if (!line.trim()) {
        paragraph = null;
      } else {
        list = null;
        const heading = line.match(/^#{1,6}\s+(.*)/);
        if (paragraph && !heading) paragraph.append(el('br'));
        else blocks.push(paragraph = el('p'));
        inline(paragraph, heading ? `**${heading[1].replaceAll('**', '')}**` : line);
        if (heading) paragraph = null;
      }
    });
    node.replaceChildren(...blocks);
  };

  // Chữ đến theo từng cục; cho chảy ra đều tay thay vì giật.
  const flow = () => {
    if (!answer || answer.shown >= answer.text.length) return;
    answer.shown += Math.ceil((answer.text.length - answer.shown) / 14);
    keepEnd(() => format(answer.node, answer.text.slice(0, answer.shown)));
    answer.frame = requestAnimationFrame(flow);
  };
  const endAnswer = () => {
    if (!answer) return;
    const { node, text, frame } = answer;
    cancelAnimationFrame(frame);
    keepEnd(() => format(node, text));
    node.classList.remove('is-live');
    spoken.push(text.replaceAll('**', ''));
    answer = null;
  };

  const addUser = (text, sources, replay = false) => {
    cards.forEach(card => finishCard(card, REFUSED)); // nhắn tiếp coi như bỏ các thẻ đang chờ
    root.classList.remove('is-new');
    const pictures = sources.filter(Boolean);
    const node = el('div');
    if (pictures.length) node.append(el('div', 'as-pics', ...pictures.map((src, index) => image(src, `Ảnh gửi kèm ${index + 1}`))));
    node.append(el('p', 'as-user', el('span', 'sr', 'Bạn: '), text));
    add(node, replay);
  };
  const problem = (text, { calm: quiet = false, login = false, replay = false } = {}) => {
    const body = el('p', '', text);
    if (login) body.append(' ', link('Đăng nhập lại', '/admin/login'));
    add(el('div', `as-error${quiet ? ' is-calm' : ''}`, icon('alert'), body), replay);
    spoken.push(text);
  };

  const setStep = ({ id, label, state }, replay) => {
    let item = steps.get(id);
    if (!item) {
      item = el('li');
      steps.set(id, item);
      const before = [...ui.log.children].filter(node => node !== thinking).at(-1);
      if (before?.matches('.as-steps')) keepEnd(() => before.append(item));
      else add(el('ol', 'as-steps', item), replay);
    }
    item.className = `is-${state}`;
    item.replaceChildren(el('i', '', ...(state === 'running' ? [] : [state === 'done' ? icon('check') : '!'])), el('span', '', label, el('span', 'sr', { done: ', xong', error: ', không được', stopped: ', đã dừng' }[state] ?? '')));
  };

  /* Thẻ chờ đồng ý */
  const KINDS = { create: ['plus', 'Thêm mới'], update: ['pencil', 'Sửa'], delete: ['trash', 'Xóa'], show: ['eye', 'Hiện'], hide: ['eye-off', 'Ẩn'], order: ['sort', 'Sắp xếp'] };
  const value = (tag, text, spokenLabel, node) => {
    const long = text.length > 200 || text.split('\n').length > 4;
    const words = el('span', 'as-words', text.trim() ? text : el('em', '', 'để trống'));
    node.append(el(tag, '', el('span', 'sr', spokenLabel), words));
    if (!long) return;
    words.classList.add('as-clamp');
    const more = button('Xem hết', 'link-btn', () => { more.textContent = words.classList.toggle('as-clamp') ? 'Xem hết' : 'Thu gọn'; });
    node.append(more);
  };
  const row = ({ label, before, after }) => {
    // Đoạn dài xếp trên dưới, có chữ Trước, Sau; đoạn ngắn nằm cùng dòng.
    const stacked = [before, after].some(text => String(text ?? '').length > 60 || String(text ?? '').includes('\n'));
    const data = el('dd');
    if (before !== null && after !== null) {
      value(before === '' ? 'span' : 'del', String(before), 'Trước: ', data);
      data.append(icon('arrow'));
      value('ins', String(after), 'Sau: ', data);
    } else {
      value('span', String(after ?? before ?? ''), '', data);
    }
    return el('div', stacked ? 'is-stacked' : '', el('dt', '', label), data);
  };
  const details = (summary, rows, open) => {
    const node = el('details', '', el('summary', '', summary), el('dl', '', ...rows.map(row)));
    node.open = open;
    return node;
  };

  const addCard = ({ id, title, about, kind, old_photo: oldPhoto, photo, rows }, replay) => {
    const [symbol, name] = KINDS[kind] ?? KINDS.update;
    const heading = el('h4', '', title);
    const node = el('article', `as-card is-waiting is-${kind === 'delete' ? 'delete' : 'change'}`, el('header', '', icon(symbol), heading, el('span', 'tag new', 'Chờ đồng ý')));
    node.setAttribute('aria-label', `${name}: ${title}`);
    if (about) node.append(el('p', 'as-about', about));
    const pictures = [[oldPhoto, kind === 'delete' ? 'Ảnh sẽ mất' : 'Ảnh đang dùng'], [photo, 'Ảnh mới']].filter(([src]) => src && localPath(src));
    if (pictures.length) node.append(el('div', 'as-swap', ...pictures.map(([src, text]) => el('figure', '', image(src, text), el('figcaption', '', text)))));
    // Bản tiếng Anh do trợ lý tự viết: gộp lại cho thẻ ngắn, vẫn mở ra xem được trước khi đồng ý.
    const english = rows.filter(({ label }) => label.endsWith('(English)'));
    const main = rows.filter(entry => !english.includes(entry));
    if (rows.length) {
      const content = details('Chi tiết', main.length ? main : english, true);
      content.className = 'as-main';
      if (main.length && english.length) content.append(details(`Xem bản English (${english.length} ô)`, english, false));
      node.append(content);
    }
    const yes = button(kind === 'delete' ? 'Đồng ý xóa' : 'Đồng ý', `btn${kind === 'delete' ? ' danger' : ''}`, () => decide(card, true));
    const no = button('Bỏ', 'btn quiet', () => decide(card, false));
    const foot = el('footer', '', yes, no);
    if (kind === 'delete') foot.prepend(el('p', '', 'Không lấy lại được sau khi xóa.'));
    node.append(foot);
    const card = { id, node, foot, yes, title, open: true, danger: kind === 'delete' };
    cards.set(id, card);
    add(node, replay);
  };
  const settle = (card, className, symbol, text, href = null) => {
    card.open = false;
    if (undecided().filter(other => !other.danger).length < 2) { allBar?.remove(); allBar = null; }
    card.node.classList.remove('is-waiting');
    card.node.querySelector('header .tag')?.remove();
    const line = el('div', `as-done ${className}`, el('i', '', symbol === 'alert' ? '!' : icon(symbol)), el('span', '', text));
    if (localPath(href)) line.append(link(href.startsWith('/admin') ? 'Mở ra xem' : 'Xem trên website', href));
    card.foot.replaceWith(line);
    card.foot = line;
    return line;
  };
  const finishCard = (card, text, className = 'is-none', symbol = 'arrow', href = null, replay = true) => {
    const line = settle(card, className, symbol, text, href);
    card.node.classList.add('is-done');
    if (replay && line.previousElementSibling.matches('details')) line.previousElementSibling.open = false;
    cards.delete(card.id);
    return line;
  };
  const showResult = ({ id, ok, refused, message, url: href }, replay) => {
    const card = cards.get(id);
    if (!card) return;
    keepEnd(() => {
      if (refused) return finishCard(card, REFUSED, 'is-none', 'arrow', null, replay);
      const line = finishCard(card, message, ok ? 'is-ok' : 'is-bad', ok ? 'check' : 'alert', href, replay);
      if (ok && !replay) celebrate(card.node, line.firstElementChild);
    });
    if (!replay) spoken.push(refused ? `Đã bỏ: ${card.title}` : message);
  };
  const addApproval = (list, replay) => {
    decisions = {};
    allBar?.remove();
    allBar = null;
    list.forEach(card => addCard(card, replay));
    const deletes = list.filter(card => card.kind === 'delete').length;
    if (list.length - deletes > 1) {
      const all = button('Đồng ý tất cả', 'btn small', () => undecided().filter(card => !card.danger).forEach(card => decide(card, true)));
      allBar = add(el('div', 'as-all', el('span', '', `${list.length - deletes} thay đổi đang chờ${deletes ? '. Mục xóa phải bấm riêng.' : ''}`), all), replay);
    }
    // Thẻ dài hơn khung thì đọc từ đầu thẻ, không nhảy xuống cuối.
    if (!replay) ui.log.scrollTop = Math.min(ui.log.scrollHeight, cards.get(list[0].id).node.offsetTop - 16);
    spoken.push(`Có ${list.length} việc chờ đồng ý: ${list.map(card => card.title).join('; ')}`);
  };
  const decide = (card, yes) => {
    if (!card.open || live) return;
    clearTimeout(reloadTimer);
    decisions[card.id] = yes;
    const focused = card.node.contains(document.activeElement) || allBar?.contains(document.activeElement);
    keepEnd(() => settle(card, 'is-none', yes ? 'check' : 'arrow', yes ? 'Đã đồng ý' : 'Đã bỏ'));
    const rest = undecided();
    if (focused) (rest[0]?.yes ?? ui.input).focus({ preventScroll: rest.length > 0 });
    status();
    if (rest.length) return;
    const sent = decisions;
    decisions = {};
    talk(`${url}/decide`, { headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ decisions: sent }) });
  };

  /* Nhận luồng sự kiện */
  const handle = (event, replay = false) => {
    if (event.type !== 'text') endAnswer();
    switch (event.type) {
      case 'user': addUser(event.text, event.photos.map(localPath), replay); break;
      case 'text':
        if (replay) { format(add(el('div', 'as-text'), true), event.text); break; }
        if (!answer) { think(false); answer = { node: add(el('div', 'as-text is-live')), text: '', shown: 0 }; }
        cancelAnimationFrame(answer.frame);
        answer.text += event.text;
        if (calm.matches) answer.shown = answer.text.length - 1;
        flow();
        break;
      case 'step': setStep(event, replay); break;
      case 'approval': think(false); addApproval(event.cards, replay); break;
      case 'result': showResult(event, replay); break;
      case 'error': problem(event.message, { replay }); break;
      case 'done': changed ||= event.changed; break;
    }
    if (live && !['text', 'approval', 'done'].includes(event.type)) think(event.state !== 'running'); // bước đang chạy đã có vòng quay riêng
  };
  const read = async body => {
    const reader = body.getReader();
    const decoder = new TextDecoder(); // stream: true giữ lại nửa ký tự ở cuối mỗi cục
    let buffer = '';
    let complete = false;
    for (;;) {
      const { done, value: bytes } = await reader.read();
      buffer += decoder.decode(bytes, { stream: !done });
      const parts = buffer.split('\n\n');
      buffer = parts.pop();
      for (const part of parts) {
        if (!part.startsWith('data: ')) continue;
        const event = JSON.parse(part.slice(6));
        complete ||= event.type === 'done';
        handle(event);
      }
      if (done) return complete;
    }
  };
  /** Trả về false khi server chưa nhận lệnh, để trả chữ lại vào ô nhắn. */
  const talk = async (address, options) => {
    clearTimeout(reloadTimer);
    live = new AbortController();
    const { signal } = live;
    let accepted = false;
    spoken = [];
    status();
    think(true);
    toEnd();
    try {
      const response = await fetch(address, { method: 'POST', ...options, signal, headers: { ...options.headers, Accept: 'application/json', 'X-CSRF-TOKEN': token } });
      if ([401, 419].includes(response.status) || response.redirected) {
        problem('Phiên đăng nhập đã hết.', { login: true });
      } else if (!response.ok) {
        const { errors, message } = response.status < 500 ? await response.json().catch(() => ({})) : {};
        problem(Object.values(errors ?? {})[0]?.[0] ?? (message || 'Chưa gửi được. Hãy thử lại sau ít phút.'));
      } else {
        accepted = true;
        if (!await read(response.body)) problem('Mất kết nối giữa chừng. Hãy xem lại nội dung trên trang rồi nhắn tiếp.');
      }
    } catch {
      endAnswer();
      if (signal.aborted) problem('Đã dừng. Việc đã đồng ý trước đó có thể vẫn được lưu xong.', { calm: true });
      else problem(accepted ? 'Mất kết nối giữa chừng. Hãy xem lại nội dung trên trang rồi nhắn tiếp.' : 'Không kết nối được. Hãy kiểm tra mạng rồi thử lại.');
      accepted ||= signal.aborted;
    }
    endAnswer();
    think(false);
    live = null;
    steps.forEach((item, id) => { if (item.matches('.is-running')) setStep({ id, label: item.lastChild.firstChild.textContent, state: 'stopped' }); });
    steps.clear();
    cards.forEach(card => { if (!card.open) finishCard(card, 'Chưa rõ đã lưu hay chưa. Hãy xem lại trên trang.', 'is-bad', 'alert'); });
    status();
    say(spoken.join('. '));
    if (changed) refresh();
    return accepted;
  };

  /* Tải lại trang bên ngoài sau khi lưu, trừ khi mất chữ đang gõ */
  const reload = async () => {
    reloading = true;
    // Mục vừa bị xóa thì trang sửa của nó không còn: về danh sách.
    const gone = location.pathname.endsWith('/edit') && (await fetch(location.href, { method: 'HEAD' }).catch(() => null))?.status === 404;
    if (gone) location.assign(location.pathname.split('/').slice(0, 3).join('/'));
    else location.reload();
  };
  const refresh = () => {
    const dirty = document.querySelector('form.is-dirty');
    if (phone.matches && !ui.panel.hidden && !dirty) return; // khung đang phủ kín màn hình: tải lại lúc thu nhỏ
    if (dirty || photos.length || undecided().length) {
      ui.stale.firstElementChild.textContent = dirty ? 'Đã lưu. Trang này còn chỗ sửa dở nên chưa tải lại.' : 'Đã lưu. Trang này chưa hiện nội dung mới.';
      ui.stale.hidden = false;
      return;
    }
    reloadTimer = setTimeout(reload, 2200); // đủ để thấy dấu đã lưu
  };

  /* Ảnh gửi kèm: thu nhỏ ngay trên máy, ảnh điện thoại 10 MB vẫn gửi được */
  const shrink = async file => {
    const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
    const scale = Math.min(1, MAX_SIDE / Math.max(bitmap.width, bitmap.height));
    const canvas = Object.assign(el('canvas'), { width: Math.max(1, Math.round(bitmap.width * scale)), height: Math.max(1, Math.round(bitmap.height * scale)) });
    const context = canvas.getContext('2d');
    context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
    bitmap.close();
    const encode = type => new Promise(resolve => { canvas.toBlob(resolve, type, .86); });
    const webp = await encode('image/webp');
    if (webp?.type === 'image/webp') return webp;
    // Safari không xuất được WebP. JPEG không có nền trong suốt nên lót trắng.
    context.globalCompositeOperation = 'destination-over';
    context.fillStyle = '#fff';
    context.fillRect(0, 0, canvas.width, canvas.height);
    return encode('image/jpeg');
  };
  const note = (text = '') => { ui.note.textContent = text; ui.note.hidden = !text; };
  const showPhotos = () => {
    ui.photos.hidden = !photos.length;
    ui.photos.replaceChildren(...photos.map((photo, index) => {
      const remove = button('×', '', () => { photos = photos.filter(other => other !== photo); showPhotos(); ui.input.focus(); });
      remove.setAttribute('aria-label', `Bỏ ảnh ${index + 1}`);
      return el('div', '', image(photo.src, `Ảnh ${index + 1} sẽ gửi`), remove);
    }));
  };
  const attach = async files => {
    note();
    shrinking++;
    for (const file of files) {
      if (photos.length >= MAX_PHOTOS) { note(`Mỗi lần gửi tối đa ${MAX_PHOTOS} ảnh.`); break; }
      try {
        const blob = await shrink(file);
        photos.push({ blob, src: URL.createObjectURL(blob) });
      } catch { note(`Không đọc được “${file.name}”. Hãy chọn ảnh JPG, PNG hoặc WebP.`); }
      showPhotos();
    }
    shrinking--;
  };

  const send = async () => {
    const text = ui.input.value.trim();
    if (live) return;
    if (shrinking) return note('Đang chuẩn bị ảnh, chờ một chút rồi gửi lại.');
    if (!text) { if (photos.length) note('Hãy viết muốn làm gì với ảnh này.'); return ui.input.focus(); }
    note();
    const sent = photos;
    const data = new FormData();
    data.append('message', text);
    data.append('page', location.pathname + location.search);
    sent.forEach(({ blob }, index) => data.append('photos[]', blob, `anh-${index + 1}.${blob.type.split('/')[1]}`));
    if (root.classList.contains('is-new')) animate(ui.sheet, [{ transform: 'translateY(160px)' }, { transform: 'none' }], { duration: 460 });
    addUser(text, sent.map(({ src }) => src));
    ui.input.value = '';
    photos = [];
    showPhotos();
    if (await talk(url, { body: data })) return;
    if (!ui.input.value) ui.input.value = text;
    if (!photos.length) { photos = sent; showPhotos(); }
  };

  /* Bầu trời Ngân Hà: vẽ một lần, sau đó chỉ xoay; quay nhanh hơn khi đang làm việc */
  let spin = null;
  const paintSky = () => {
    if (spin || ui.sky.dataset.painted) return;
    ui.sky.dataset.painted = '1';
    const canvas = ui.sky.querySelector('canvas');
    const size = 760;
    const ratio = Math.min(devicePixelRatio, 1.5);
    canvas.width = canvas.height = size * ratio;
    const context = canvas.getContext('2d');
    context.scale(ratio, ratio);
    context.translate(size / 2, size / 2);
    const glow = (radius, stops) => {
      const gradient = context.createRadialGradient(0, 0, 0, 0, 0, radius);
      stops.forEach(([at, color]) => gradient.addColorStop(at, color));
      context.fillStyle = gradient;
      context.fillRect(-radius, -radius, radius * 2, radius * 2);
    };
    glow(380, [[0, 'rgba(95, 211, 138, .3)'], [.4, 'rgba(47, 191, 99, .1)'], [1, 'rgba(47, 191, 99, 0)']]);
    // Hai nhánh xoắn ốc: bụi sáng mờ trước, sao sau.
    const noise = () => (Math.random() + Math.random() + Math.random()) / 1.5 - 1;
    const spot = (index, spread) => {
      const along = Math.random() ** .75;
      const radius = 16 + along * 350;
      const angle = (index % 2) * Math.PI + along * 5.4 + noise() * spread;
      return [along, Math.cos(angle) * radius, Math.sin(angle) * radius];
    };
    for (let index = 0; index < 420; index++) {
      const [along, x, y] = spot(index, .34);
      context.save();
      context.translate(x, y);
      glow(18 + along * 34, [[0, along < .3 ? 'rgba(255, 214, 160, .1)' : 'rgba(120, 232, 164, .1)'], [1, 'rgba(120, 232, 164, 0)']]);
      context.restore();
    }
    for (let index = 0; index < 3200; index++) {
      const [along, x, y] = spot(index, index % 5 ? .5 : 1.5);
      const bright = Math.random();
      context.globalAlpha = (.3 + bright * .7) * (1 - along * .45);
      context.fillStyle = bright > .94 ? '#ffb45e' : bright > .4 ? '#ffffff' : '#a9e6be';
      context.beginPath();
      context.ellipse(x, y, .5 + bright ** 7 * 1.6, .5 + bright ** 7 * 1.6, 0, 0, 7);
      context.fill();
    }
    context.globalAlpha = 1;
    glow(92, [[0, 'rgba(255, 244, 224, .95)'], [.16, 'rgba(255, 214, 150, .6)'], [.5, 'rgba(120, 220, 160, .18)'], [1, 'rgba(95, 211, 138, 0)']]);
    const tilt = 'rotate(-34deg) rotateX(62deg)';
    canvas.style.transform = tilt;
    spin = animate(canvas, [{ transform: `${tilt} rotate(0deg)` }, { transform: `${tilt} rotate(-360deg)` }], { duration: 200000, iterations: Infinity, easing: 'linear' });
  };
  const celebrate = (node, target) => {
    if (calm.matches) return;
    animate(target, [{ transform: 'scale(.2)' }, { transform: 'scale(1.35)', offset: .55 }, { transform: 'none' }], { duration: 520 });
    const pulse = el('i', 'as-pulse');
    node.append(pulse);
    animate(pulse, [{ transform: 'none', opacity: .9 }, { transform: 'scale(1.05, 1.1)', opacity: 0 }], { duration: 900 }).onfinish = () => pulse.remove();
    ['#f69223', '#00a040', '#ffb45e', '#00742a', '#f69223', '#5fd38a', '#f69223', '#00a040', '#ffb45e', '#00742a', '#f69223', '#5fd38a', '#f69223', '#00a040'].forEach((color, index) => {
      const star = el('span', 'as-spark');
      star.style.setProperty('--star', color);
      node.append(star);
      const angle = -Math.PI * (.05 + index * .069);
      const far = 90 + (index % 3) * 48;
      animate(star, [
        { transform: 'translate(0, 0) scale(0)', opacity: 1 },
        { transform: `translate(${Math.cos(angle) * far * .8}px, ${Math.sin(angle) * far * .8}px) scale(1) rotate(60deg)`, opacity: 1, offset: .55 },
        { transform: `translate(${Math.cos(angle) * far}px, ${Math.sin(angle) * far + 26}px) scale(0) rotate(170deg)`, opacity: 0 },
      ], { duration: 1300 + index * 40, easing: 'cubic-bezier(.2, .55, .5, 1)' }).onfinish = () => star.remove();
    });
    const width = ui.sky.clientWidth;
    animate(ui.comet, [
      { transform: 'translate(-130px, 74px) rotate(-8deg)', opacity: 0 },
      { opacity: 1, offset: .2 },
      { transform: `translate(${width}px, ${74 - (width + 130) * .14}px) rotate(-8deg)`, opacity: 1 },
    ], { duration: 900, easing: 'cubic-bezier(.4, 0, .7, 1)' });
  };

  /* Mở, thu nhỏ */
  const cover = () => { document.querySelector('.shell').inert = phone.matches && !ui.panel.hidden; };
  const restore = async () => {
    if (restored) return;
    restored = true;
    try {
      const response = await fetch(url, { headers: { Accept: 'application/json' } });
      if (response.status === 401 || response.redirected) { root.classList.remove('is-new'); return problem('Phiên đăng nhập đã hết.', { login: true }); }
      if (!response.ok) throw new Error(String(response.status));
      const { log, pending } = await response.json();
      if (live) return;
      root.classList.toggle('is-new', !log.length);
      log.forEach(event => handle(event, true));
      steps.forEach((item, id) => { if (item.matches('.is-running')) setStep({ id, label: item.lastChild.firstChild.textContent, state: 'stopped' }); });
      steps.clear();
      if (!pending) cards.forEach(card => finishCard(card, REFUSED));
      changed = false;
      status();
      toEnd();
      ui.down.hidden = true;
    } catch {
      restored = false; // lần mở sau thử lại
    }
  };
  const open = (instant = false) => {
    ui.panel.hidden = false;
    root.classList.add('is-open');
    ui.orb.setAttribute('aria-expanded', 'true');
    paintSky();
    spin?.play();
    cover();
    restore();
    if (instant) return;
    ui.input.focus({ preventScroll: true });
    const full = getComputedStyle(ui.bloom).transform;
    animate(ui.panel, [{ opacity: 0 }, { opacity: 1 }], { duration: 140 });
    animate(ui.bloom, [{ transform: 'scale(.28)' }, { transform: full }], { duration: 620, easing: 'cubic-bezier(.3, .1, .2, 1)' });
    animate(ui.sky, [{ opacity: 0 }, { opacity: 1 }], { duration: 420, delay: 170, fill: 'backwards' });
    animate(ui.sheet, [{ transform: 'translateY(100%)' }, { transform: 'none' }], { duration: 480, delay: 130, fill: 'backwards' });
    [ui.panel.querySelector('.as-head'), ui.hero, ...ui.start.children].forEach((node, index) => animate(node, [{ opacity: 0, transform: 'translateY(16px)' }, { opacity: 1, transform: 'none' }], { duration: 380, delay: 220 + index * 45, fill: 'backwards' }));
  };
  const close = () => {
    root.classList.remove('is-open');
    ui.orb.setAttribute('aria-expanded', 'false');
    const hide = () => { ui.panel.hidden = true; spin?.pause(); cover(); if (changed && !live && phone.matches) refresh(); };
    const leaving = animate(ui.panel, [{ opacity: 1, transform: 'none' }, { opacity: 0, transform: 'scale(.86)' }], { duration: 170, easing: 'ease-in' });
    if (leaving) leaving.onfinish = hide; else hide();
    ui.orb.focus({ preventScroll: true });
  };

  ui.orb.addEventListener('click', () => open());
  ui.close.addEventListener('click', close);
  ui.panel.addEventListener('keydown', event => { if (event.key === 'Escape') { event.stopPropagation(); close(); } });
  ui.new.addEventListener('click', async () => {
    live?.abort();
    ui.new.disabled = true;
    const response = await fetch(url, { method: 'DELETE', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token } }).catch(() => null);
    ui.new.disabled = false;
    if ([401, 419].includes(response?.status)) return problem('Phiên đăng nhập đã hết.', { login: true });
    // 409: server còn đang làm nốt việc trước, message nói rõ.
    if (!response?.ok) return problem((response?.status === 409 && (await response.json()).message) || 'Chưa mở được cuộc trò chuyện mới. Hãy thử lại.');
    [...ui.log.children].forEach(node => { if (node !== ui.start) node.remove(); });
    cards.clear();
    root.classList.add('is-new');
    ui.down.hidden = true;
    animate(ui.sheet, [{ transform: 'translateY(-160px)' }, { transform: 'none' }], { duration: 420 });
    status();
    ui.input.focus();
  });
  ui.start.addEventListener('click', ({ target }) => {
    const example = target.closest('[data-example]');
    if (!example) return;
    ui.input.value = example.dataset.example;
    ui.input.focus();
  });
  ui.log.addEventListener('scroll', () => { ui.down.hidden = pinned(); }, { passive: true });
  ui.down.addEventListener('click', () => ui.log.scrollTo({ top: ui.log.scrollHeight, behavior: calm.matches ? 'auto' : 'smooth' }));
  ui.reload.addEventListener('click', reload);

  ui.form.addEventListener('submit', event => {
    event.preventDefault();
    if (live) live.abort(); else send();
  });
  ui.input.addEventListener('keydown', event => {
    if (event.key !== 'Enter' || event.shiftKey || event.isComposing) return; // isComposing: đang gõ dấu tiếng Việt
    event.preventDefault();
    send();
  });
  ui.input.addEventListener('paste', event => {
    const files = [...event.clipboardData.files].filter(file => file.type.startsWith('image/'));
    if (files.length) { event.preventDefault(); attach(files); }
  });
  ui.file.addEventListener('change', event => {
    event.stopPropagation(); // admin.js nghe change của mọi ô chọn ảnh trong form
    attach([...ui.file.files]);
    ui.file.value = '';
    ui.input.focus();
  });
  ui.panel.addEventListener('dragover', event => {
    if (!event.dataTransfer.types.includes('Files')) return;
    event.preventDefault();
    ui.sheet.classList.add('is-dropping');
  });
  ui.panel.addEventListener('dragleave', event => { if (!ui.panel.contains(event.relatedTarget)) ui.sheet.classList.remove('is-dropping'); });
  ui.panel.addEventListener('drop', event => {
    if (!event.dataTransfer.files.length) return;
    event.preventDefault();
    ui.sheet.classList.remove('is-dropping');
    attach([...event.dataTransfer.files]);
  });

  // Bàn phím điện thoại che nửa dưới màn hình mà không đổi 100dvh: co khung theo phần còn nhìn thấy.
  const fit = () => {
    ui.panel.style.setProperty('--height', `${visualViewport.height}px`);
    ui.panel.style.setProperty('--top', `${visualViewport.offsetTop}px`);
  };
  ['resize', 'scroll'].forEach(type => visualViewport?.addEventListener(type, fit));
  phone.addEventListener('change', cover);
  // Sang trang khác hoặc tải lại: khung vẫn mở và chữ đang gõ còn nguyên.
  addEventListener('pagehide', () => {
    sessionStorage.setItem('tro-ly', ui.panel.hidden ? '' : reloading ? 'reload' : root.classList.contains('is-new') ? 'new' : 'chat');
    sessionStorage.setItem('tro-ly-nhap', ui.input.value);
  });

  const last = sessionStorage.getItem('tro-ly');
  root.classList.toggle('is-new', !['chat', 'reload'].includes(last));
  root.hidden = false;
  ui.input.value = sessionStorage.getItem('tro-ly-nhap') ?? '';
  status();
  if (last && !phone.matches) {
    open(true);
    if (last === 'reload') ui.input.focus({ preventScroll: true });
  }
})();

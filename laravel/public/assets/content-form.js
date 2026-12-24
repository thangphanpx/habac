// Ô "Tên | Mô tả" thành từng dòng có hai ô nhập. Chữ vẫn nằm trong textarea gốc và được gửi như cũ; không có file này thì sửa thẳng textarea.
document.querySelectorAll('textarea[data-methods]').forEach(area => {
  const field = area.closest('.field');
  const title = field.querySelector('span').textContent.replace('*', '').trim();
  const rows = document.createElement('div');
  rows.className = 'methods';
  const sync = () => {
    area.value = [...rows.children].map(row => {
      const [name, text] = [...row.querySelectorAll('input, textarea')].map(input => input.value.replace(/\s+/g, ' ').trim());
      return name || text ? `${name.replaceAll('|', '/')} | ${text}` : '';
    }).filter(Boolean).join('\n');
    area.dispatchEvent(new Event('input', { bubbles: true }));
  };
  const add = (name = '', text = '') => {
    const row = document.createElement('div');
    row.innerHTML = '<input placeholder="Tên phương pháp"><button type="button" class="btn quiet small">Bỏ</button><textarea rows="2" placeholder="Mô tả"></textarea>';
    const [input, remove, description] = row.children;
    input.setAttribute('aria-label', `${title}: tên`);
    description.setAttribute('aria-label', `${title}: mô tả`);
    [input.value, description.value] = [name, text];
    remove.addEventListener('click', () => { row.remove(); sync(); more.focus(); });
    rows.append(row);
    return input;
  };
  const box = document.createElement('div');
  box.className = field.className;
  const heading = document.createElement('span');
  heading.textContent = title;
  const more = Object.assign(document.createElement('button'), { type: 'button', className: 'btn quiet small', textContent: 'Thêm phương pháp' });
  more.addEventListener('click', () => add().focus());
  rows.addEventListener('input', event => { event.stopPropagation(); sync(); });
  area.value.split('\n').filter(line => line.trim()).forEach(line => {
    const [name, ...text] = line.split('|');
    add(name.trim(), text.join('|').trim());
  });
  box.append(heading, rows, more, ...field.querySelectorAll('.err'));
  [box.id, area.id] = [area.id, '']; // link ở thông báo lỗi trỏ tới phần đang nhìn thấy
  field.after(box);
  field.style.display = 'none';
});

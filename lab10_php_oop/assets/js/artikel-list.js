// Pagination dan pencarian artikel dengan Fetch API (Praktikum 13)
const cfg = document.getElementById('list-config').dataset;
const input = document.getElementById('keyword');
const tbody = document.getElementById('article-list');
const pager = document.getElementById('pagination');
const statusEl = document.getElementById('status');
let timer = null;
let controller = null;

// Membuat elemen; teks selalu lewat textContent sehingga aman dari XSS.
function el(tag, text, props = {}) {
  const node = Object.assign(document.createElement(tag), props);
  if (text !== undefined && text !== null) node.textContent = text;
  return node;
}

async function loadArticles(page = 1) {
  controller?.abort(); // batalkan request lama agar hasil tidak tertimpa
  controller = new AbortController();
  statusEl.textContent = 'Memuat data...';
  const params = new URLSearchParams({ q: input.value.trim(), page });
  try {
    const res = await fetch(`${cfg.base}api/artikel-list.php?${params}`, { signal: controller.signal });
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const result = await res.json();
    if (!result.success) throw new Error(result.message);
    render(result.data, result.pagination);
    renderPager(result.pagination);
    statusEl.textContent = `${result.pagination.total} data ditemukan.`;
  } catch (error) {
    if (error.name === 'AbortError') return;
    tbody.replaceChildren();
    pager.replaceChildren();
    statusEl.textContent = 'Data gagal dimuat. Silakan coba lagi.';
    console.error(error);
  }
}

function render(items, info) {
  tbody.replaceChildren();
  if (!items.length) {
    const row = el('tr');
    row.append(el('td', 'Data tidak ditemukan.', { colSpan: cfg.login === '1' ? 7 : 6 }));
    tbody.append(row);
    return;
  }
  items.forEach((item, i) => {
    const row = el('tr');
    const badge = el('td');
    badge.append(el('span', item.status, { className: `badge badge-${item.status}` }));
    row.append(
      el('td', (info.current_page - 1) * info.per_page + i + 1),
      el('td', item.judul), el('td', item.isi), el('td', item.kategori ?? '-'),
      badge, el('td', item.tag)
    );
    if (cfg.login === '1') row.append(actions(item.id));
    tbody.append(row);
  });
}

function actions(id) {
  const cell = el('td');
  cell.append(el('a', 'Ubah', { className: 'btn btn-warn btn-small', href: `${cfg.base}artikel/ubah?id=${id}` }));
  if (cfg.admin === '1') {
    const form = el('form', null, { className: 'inline', method: 'post', action: `${cfg.base}artikel/hapus` });
    form.append(
      el('input', null, { type: 'hidden', name: 'csrf_token', value: cfg.csrf }),
      el('input', null, { type: 'hidden', name: 'id', value: id }),
      el('button', 'Hapus', { type: 'submit', className: 'btn-danger btn-small' })
    );
    form.addEventListener('submit', (e) => { if (!confirm('Hapus artikel ini?')) e.preventDefault(); });
    cell.append(' ', form);
  }
  return cell;
}

function renderPager(info) {
  pager.replaceChildren();
  if (info.total_pages <= 1) return;
  const button = (text, page, disabled) => {
    const b = el('button', text, { type: 'button', disabled, className: 'btn-small' });
    b.addEventListener('click', () => loadArticles(page));
    return b;
  };
  pager.append(
    button('Sebelumnya', info.current_page - 1, info.current_page <= 1),
    ` Halaman ${info.current_page} dari ${info.total_pages} `,
    button('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages)
  );
}

input.addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(() => loadArticles(1), 350); // kata kunci baru mulai dari halaman 1
});

loadArticles(1);

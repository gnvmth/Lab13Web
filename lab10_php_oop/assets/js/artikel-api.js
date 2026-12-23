/**
 * assets/js/artikel-api.js - Praktikum 12
 * Mengambil dan mengirim data artikel ke REST API memakai Fetch (AJAX) tanpa reload halaman.
 *
 * Konfigurasi dibaca dari <div id="api-config"> pada halaman (URL, token CSRF, status login),
 * sehingga tidak ada nama folder project yang ditulis manual di JavaScript.
 * Semua data dari server ditampilkan dengan textContent (aman dari XSS), bukan innerHTML.
 */
(function () {
  'use strict';

  const cfg = document.getElementById('api-config');
  if (!cfg) return;

  const API_URL = cfg.dataset.apiUrl;
  const CSRF = cfg.dataset.csrf || '';
  const LOGGED_IN = cfg.dataset.loggedIn === '1';
  const IS_ADMIN = cfg.dataset.role === 'admin';

  const container = document.getElementById('daftar-artikel');
  const form = document.getElementById('form-artikel');
  const pesan = document.getElementById('pesan-api');
  const inputId = document.getElementById('artikel-id');
  const inputJudul = document.getElementById('judul');
  const inputIsi = document.getElementById('isi');
  const inputStatus = document.getElementById('status');
  const btnSimpan = document.getElementById('btn-simpan');
  const btnBatal = document.getElementById('btn-batal');

  /* ---------- Helper ---------- */

  function tampilPesan(teks, jenis) {
    if (!pesan) return;
    pesan.textContent = teks;
    pesan.className = 'alert ' + (jenis === 'error' ? 'alert-error' : 'alert-success');
    pesan.hidden = !teks;
  }

  /**
   * Request ke API. Selalu mengurai JSON dan melempar Error (dengan .status)
   * bila HTTP tidak OK atau success=false.
   */
  async function apiRequest(method, url, body) {
    const options = { method: method, headers: { Accept: 'application/json' } };
    if (method !== 'GET') {
      options.headers['Content-Type'] = 'application/json';
      options.headers['X-CSRF-Token'] = CSRF;
    }
    if (body !== undefined) options.body = JSON.stringify(body);

    const response = await fetch(url, options);

    let result = null;
    try {
      result = await response.json();
    } catch (e) {
      throw Object.assign(new Error('Respons server bukan JSON (HTTP ' + response.status + ')'),
        { status: response.status });
    }
    if (!response.ok || !result.success) {
      throw Object.assign(new Error(result.message || 'HTTP ' + response.status),
        { status: response.status, errors: result.errors });
    }
    return result;
  }

  function pesanError(error) {
    let teks = error.message;
    if (error.errors) teks += ' (' + Object.values(error.errors).join('; ') + ')';
    return teks;
  }

  /* ---------- Render (createElement + textContent) ---------- */

  function buatTombol(label, kelas, handler) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'btn-small ' + kelas;
    b.textContent = label;
    b.addEventListener('click', handler);
    return b;
  }

  function renderArtikel(daftar) {
    container.replaceChildren();

    if (daftar.length === 0) {                       // empty state
      const kosong = document.createElement('p');
      kosong.textContent = 'Belum ada artikel.';
      container.appendChild(kosong);
      return;
    }

    daftar.forEach(function (artikel) {
      const item = document.createElement('article');
      item.className = 'api-item';

      const judul = document.createElement('h3');
      judul.textContent = artikel.judul;

      const meta = document.createElement('p');
      meta.className = 'api-meta';
      const badge = document.createElement('span');
      badge.className = 'badge badge-' + (artikel.status === 'publish' ? 'publish' : 'draft');
      badge.textContent = artikel.status;
      meta.append('#' + artikel.id + ' \u00B7 ' + (artikel.kategori || 'Tanpa kategori') + ' \u00B7 ', badge);

      const isi = document.createElement('p');
      isi.textContent = artikel.isi;

      item.append(judul, meta, isi);

      if (LOGGED_IN) {
        const aksi = document.createElement('div');
        aksi.className = 'api-actions';
        aksi.append(
          buatTombol('Ubah', 'btn-warn', function () { mulaiUbah(artikel); }),
          buatTombol(artikel.status === 'publish' ? 'Jadikan Draft' : 'Publish', '', function () {
            ubahStatus(artikel);
          })
        );
        if (IS_ADMIN) {
          aksi.append(buatTombol('Hapus', 'btn-danger', function () { hapusArtikel(artikel); }));
        }
        item.appendChild(aksi);
      }
      container.appendChild(item);
    });
  }

  /* ---------- GET: ambil daftar ---------- */

  async function loadArtikel() {
    container.textContent = 'Memuat data...';       // loading state
    try {
      const result = await apiRequest('GET', API_URL);
      renderArtikel(result.data);
    } catch (error) {                                // error state
      container.textContent = 'Gagal memuat data: ' + error.message;
      console.error(error);
    }
  }

  /* ---------- POST / PUT: simpan dari form ---------- */

  function resetForm() {
    form.reset();
    inputId.value = '';
    btnSimpan.textContent = 'Simpan Artikel';
    btnBatal.hidden = true;
  }

  function mulaiUbah(artikel) {
    inputId.value = artikel.id;
    inputJudul.value = artikel.judul;
    inputIsi.value = artikel.isi;
    inputStatus.value = artikel.status;
    btnSimpan.textContent = 'Perbarui Artikel';
    btnBatal.hidden = false;
    tampilPesan('Mengubah artikel #' + artikel.id, 'success');
    form.scrollIntoView({ behavior: 'smooth' });
  }

  if (form) {
    form.addEventListener('submit', async function (event) {
      event.preventDefault();                        // cegah reload halaman
      const payload = {
        judul: inputJudul.value.trim(),
        isi: inputIsi.value.trim(),
        status: inputStatus.value
      };
      const sedangUbah = inputId.value !== '';
      tampilPesan('Mengirim data...', 'success');
      btnSimpan.disabled = true;
      try {
        const result = sedangUbah
          ? await apiRequest('PUT', API_URL + '?id=' + encodeURIComponent(inputId.value), payload)
          : await apiRequest('POST', API_URL, payload);
        tampilPesan(result.message, 'success');
        resetForm();
        await loadArtikel();
      } catch (error) {
        tampilPesan('Gagal: ' + pesanError(error), 'error');
      } finally {
        btnSimpan.disabled = false;
      }
    });
    btnBatal.addEventListener('click', function () {
      resetForm();
      tampilPesan('', 'success');
    });
  }

  /* ---------- PATCH & DELETE ---------- */

  async function ubahStatus(artikel) {
    const baru = artikel.status === 'publish' ? 'draft' : 'publish';
    try {
      const result = await apiRequest('PATCH', API_URL + '?id=' + artikel.id, { status: baru });
      tampilPesan(result.message, 'success');
      await loadArtikel();
    } catch (error) {
      tampilPesan('Gagal: ' + pesanError(error), 'error');
    }
  }

  async function hapusArtikel(artikel) {
    if (!window.confirm('Hapus artikel "' + artikel.judul + '"?')) return;
    try {
      const result = await apiRequest('DELETE', API_URL + '?id=' + artikel.id);
      tampilPesan(result.message, 'success');
      await loadArtikel();
    } catch (error) {
      tampilPesan('Gagal: ' + pesanError(error), 'error');
    }
  }

  document.addEventListener('DOMContentLoaded', loadArtikel);
  // Skrip dimuat dengan atribut defer, jadi DOMContentLoaded tetap terpicu setelah skrip ini jalan.
})();

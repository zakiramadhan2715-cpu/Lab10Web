/**
 * Praktikum 12 - klien Fetch/AJAX untuk api/artikel.php
 * Konfigurasi dibaca dari atribut data-* pada #artikel-app (diisi oleh module/artikel/api-demo.php),
 * sehingga tidak ada URL project yang ditulis tetap di file ini.
 */
(function () {
    'use strict';

    const app = document.getElementById('artikel-app');
    if (!app) return;

    const API_URL = app.dataset.api;
    const CSRF = app.dataset.csrf || '';
    const LOGGED_IN = app.dataset.loggedIn === '1';

    const container = document.getElementById('daftar-artikel');
    const form = document.getElementById('form-artikel');
    const inputJudul = document.getElementById('judul');
    const inputIsi = document.getElementById('isi');
    const tombolSimpan = document.getElementById('tombol-simpan');
    const tombolBatal = document.getElementById('tombol-batal');
    const pesan = document.getElementById('pesan-api');

    let editId = null; // null = mode tambah (POST), angka = mode ubah (PUT)

    /** Request JSON; melempar Error berisi pesan dari server bila status bukan 2xx. */
    async function request(method, url, payload) {
        const options = { method, headers: { 'Accept': 'application/json' }, credentials: 'same-origin' };
        if (method !== 'GET') {
            options.headers['X-CSRF-Token'] = CSRF;
        }
        if (payload !== undefined) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(payload);
        }

        let response;
        try {
            response = await fetch(url, options);
        } catch (err) {
            throw new Error('tidak dapat terhubung ke server');
        }

        let result = null;
        try {
            result = await response.json();
        } catch (err) {
            // respons bukan JSON (mis. halaman error HTML dari server)
        }

        if (!response.ok) {
            throw new Error((result && result.message) || `HTTP ${response.status}`);
        }
        if (!result || !result.success) {
            throw new Error((result && result.message) || 'Respons server tidak valid');
        }
        return result;
    }

    function setPesan(teks, tipe) {
        pesan.textContent = teks;
        pesan.className = tipe ? 'api-pesan ' + tipe : 'api-pesan';
    }

    function buatTombol(label, handler) {
        const b = document.createElement('button');
        b.type = 'button';
        b.textContent = label;
        b.addEventListener('click', handler);
        return b;
    }

    /** Menampilkan data dengan createElement + textContent (aman dari XSS, bukan innerHTML). */
    function renderArtikel(daftar) {
        container.replaceChildren();

        if (daftar.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        daftar.forEach((artikel) => {
            const item = document.createElement('article');
            const judul = document.createElement('h3');
            const isi = document.createElement('p');
            const meta = document.createElement('small');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;
            meta.textContent = `#${artikel.id} • ${artikel.status} • ${artikel.created_at}`;
            item.append(judul, isi, meta);

            if (LOGGED_IN) {
                const aksi = document.createElement('div');
                aksi.className = 'api-aksi';
                aksi.append(
                    buatTombol('Ubah', () => mulaiUbah(artikel)),
                    buatTombol('Hapus', () => hapusArtikel(artikel))
                );
                item.appendChild(aksi);
            }
            container.appendChild(item);
        });
    }

    async function loadArtikel() {
        container.textContent = 'Memuat data...';
        try {
            const result = await request('GET', API_URL);
            renderArtikel(result.data);
        } catch (error) {
            container.textContent = 'Gagal memuat data: ' + error.message;
            console.error(error);
        }
    }

    function resetForm() {
        editId = null;
        form.reset();
        tombolSimpan.textContent = 'Simpan Artikel';
        tombolBatal.hidden = true;
    }

    function mulaiUbah(artikel) {
        editId = artikel.id;
        inputJudul.value = artikel.judul;
        inputIsi.value = artikel.isi;
        tombolSimpan.textContent = 'Perbarui Artikel #' + artikel.id;
        tombolBatal.hidden = false;
        setPesan('Mengubah artikel #' + artikel.id, '');
        inputJudul.focus();
    }

    async function hapusArtikel(artikel) {
        if (!window.confirm('Hapus artikel "' + artikel.judul + '"?')) return;
        setPesan('Menghapus data...', '');
        try {
            const result = await request('DELETE', API_URL + '?id=' + encodeURIComponent(artikel.id));
            if (editId === artikel.id) resetForm();
            setPesan(result.message, 'ok');
            await loadArtikel();
        } catch (error) {
            setPesan('Gagal: ' + error.message, 'err');
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: inputJudul.value.trim(),
            isi: inputIsi.value.trim()
        };

        setPesan('Mengirim data...', '');
        tombolSimpan.disabled = true;
        try {
            const result = editId === null
                ? await request('POST', API_URL, payload)
                : await request('PUT', API_URL + '?id=' + encodeURIComponent(editId), payload);

            setPesan(result.message, 'ok');
            resetForm();
            await loadArtikel();
        } catch (error) {
            setPesan('Gagal: ' + error.message, 'err');
        } finally {
            tombolSimpan.disabled = false;
        }
    });

    tombolBatal.addEventListener('click', () => {
        resetForm();
        setPesan('', '');
    });

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadArtikel);
    } else {
        loadArtikel(); // script defer: DOM sudah siap
    }
})();

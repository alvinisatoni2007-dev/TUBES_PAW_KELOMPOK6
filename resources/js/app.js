import './bootstrap';
import './transaksi';

/* ============================================================
   1. Dialog konfirmasi
   Pakai: <form data-konfirmasi="Batalkan transaksi ini?"> ... </form>
   ============================================================ */
const dialogKonfirmasi = document.createElement('dialog');
dialogKonfirmasi.className = 'dialog-app';
dialogKonfirmasi.innerHTML = `
    <p class="mb-4 text-sm" data-pesan></p>
    <div class="flex justify-end gap-2">
        <button type="button" data-batal class="rounded border border-stone-300 bg-white px-4 py-2 text-sm">Batal</button>
        <button type="button" data-ya class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Ya, lanjutkan</button>
    </div>`;
document.body.append(dialogKonfirmasi);

let formTertunda = null;

document.addEventListener('submit', (e) => {
    const form = e.target;
    const pesan = form.dataset.konfirmasi;
    if (!pesan || form.dataset.sudahKonfirmasi) return;

    e.preventDefault(); // tahan dulu, tanya pengguna
    formTertunda = form;
    dialogKonfirmasi.querySelector('[data-pesan]').textContent = pesan;
    dialogKonfirmasi.showModal();
});

dialogKonfirmasi.querySelector('[data-batal]').addEventListener('click', () => {
    formTertunda = null;
    dialogKonfirmasi.close();
});

dialogKonfirmasi.querySelector('[data-ya]').addEventListener('click', () => {
    const form = formTertunda;
    formTertunda = null;
    dialogKonfirmasi.close();
    if (form) {
        form.dataset.sudahKonfirmasi = '1'; // supaya tidak ditanya dua kali
        form.requestSubmit();
    }
});

/* ============================================================
   2. Pintasan Ctrl+K: lompat cepat ke halaman mana saja di menu
   ============================================================ */
const tautan = [...document.querySelectorAll('.app-link')].map((a) => ({
    label: a.textContent.trim(),
    href: a.href,
}));

if (tautan.length) {
    const dialogCari = document.createElement('dialog');
    dialogCari.className = 'dialog-app';
    dialogCari.setAttribute('aria-label', 'Cari halaman');
    dialogCari.innerHTML = `
        <input type="search" data-cari placeholder="Ketik nama halaman, lalu Enter"
               class="mb-3 w-full rounded border border-stone-300 px-3 py-2 text-sm" autocomplete="off">
        <ul data-hasil class="max-h-64 overflow-y-auto"></ul>`;
    document.body.append(dialogCari);

    const input = dialogCari.querySelector('[data-cari]');
    const daftar = dialogCari.querySelector('[data-hasil]');

    const tampilkan = () => {
        const kata = input.value.trim().toLowerCase();
        const cocok = tautan.filter((t) => t.label.toLowerCase().includes(kata));
        daftar.replaceChildren(
            ...cocok.map((t) => {
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = t.href;
                a.textContent = t.label;
                a.className = 'block rounded px-3 py-2 text-sm hover:bg-stone-100';
                li.append(a);
                return li;
            }),
        );
        if (!cocok.length) {
            const li = document.createElement('li');
            li.textContent = 'Tidak ada halaman yang cocok.';
            li.className = 'px-3 py-2 text-sm text-stone-500';
            daftar.append(li);
        }
    };

    input.addEventListener('input', tampilkan);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            const pertama = daftar.querySelector('a');
            if (pertama) window.location.href = pertama.href;
        }
    });
    dialogCari.addEventListener('click', (e) => {
        if (e.target === dialogCari) dialogCari.close(); // klik di luar kotak = tutup
    });

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault(); // cegah pintasan bawaan browser
            input.value = '';
            tampilkan();
            dialogCari.showModal();
            input.focus();
        }
    });
}
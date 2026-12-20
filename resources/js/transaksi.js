/* Form transaksi: tombol +/- dan total berjalan.
   Total di sini hanya tampilan sementara. Server menghitung ulang dari harga di database. */
const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const format = (angka) => angka.toLocaleString('id-ID');

document.querySelectorAll('[data-qty-form]').forEach((form) => {
    const total = form.querySelector('[data-total]');
    const jumlahItem = form.querySelector('[data-items]');
    let terakhir = -1;

    const hitung = () => {
        let jumlah = 0;
        let item = 0;
        form.querySelectorAll('[data-qty-row]').forEach((baris) => {
            const input = baris.querySelector('input[type=number]');
            const qty = Math.max(0, parseInt(input.value || '0', 10) || 0);
            jumlah += qty * Number(baris.dataset.harga);
            item += qty;
            baris.classList.toggle('terpilih', qty > 0);
        });

        total.textContent = 'Rp ' + format(jumlah);
        jumlahItem.textContent = item;

        if (jumlah !== terakhir && terakhir !== -1 && !kurangiGerak) {
            total.classList.remove('bump');
            void total.offsetWidth; // memulai ulang animasi
            total.classList.add('bump');
        }
        terakhir = jumlah;
    };

    form.addEventListener('click', (e) => {
        const tombol = e.target.closest('[data-step]');
        if (!tombol) return;
        const input = tombol.closest('[data-qty-row]').querySelector('input[type=number]');
        const baru = (parseInt(input.value || '0', 10) || 0) + Number(tombol.dataset.step);
        input.value = Math.min(999, Math.max(0, baru));
        hitung();
    });
    form.addEventListener('input', hitung);
    hitung();
});

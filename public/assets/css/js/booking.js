document.addEventListener('DOMContentLoaded', function () {
    const formPesan = document.getElementById('formPemesanan');
    if (!formPesan) return;

    const inputMulai = document.getElementById('tgl_mulai');
    const inputSelesai = document.getElementById('tgl_selesai');
    const lamaSewaText = document.getElementById('lama_sewa_text');
    const totalBiayaText = document.getElementById('total_biaya_text');
    const hargaPerHari = parseFloat(formPesan.dataset.harga || '0');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        const tglMulai = inputMulai.value;
        const tglSelesai = inputSelesai.value;

        if (!tglMulai || !tglSelesai) {
            lamaSewaText.textContent = '0 hari';
            totalBiayaText.textContent = 'Rp 0';
            return;
        }

        const start = new Date(tglMulai);
        const end = new Date(tglSelesai);
        const selisihMs = end - start;
        const selisihHari = Math.ceil(selisihMs / (1000 * 60 * 60 * 24));

        if (selisihHari > 0) {
            const total = selisihHari * hargaPerHari;
            lamaSewaText.textContent = selisihHari + ' hari';
            totalBiayaText.textContent = formatRupiah(total);
        } else {
            lamaSewaText.textContent = '0 hari (tanggal kembali harus setelah tanggal ambil)';
            totalBiayaText.textContent = 'Rp 0';
        }
    }

    inputMulai.addEventListener('change', function () {
        if (inputMulai.value) {
            const nextDay = new Date(inputMulai.value);
            nextDay.setDate(nextDay.getDate() + 1);
            inputSelesai.min = nextDay.toISOString().split('T')[0];
        }
        hitungTotal();
    });

    inputSelesai.addEventListener('change', hitungTotal);

    // Hitung langsung jika tanggal sudah terisi dari filter katalog
    hitungTotal();
});
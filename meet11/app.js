document.addEventListener("DOMContentLoaded", function () {
    const layananSelect = document.getElementById("id_layanan");
    const beratInput = document.getElementById("berat");
    const estimasiOutput = document.getElementById("estimasi_harga");
    const transaksiForm = document.getElementById("transaksiForm");
    const tglMasuk = document.getElementById("tanggal_masuk");
    const tglSelesai = document.getElementById("tanggal_selesai");

    function updateEstimasi() {
        if (!layananSelect || !beratInput || !estimasiOutput) {
            return;
        }
        const selectedOption = layananSelect.options[layananSelect.selectedIndex];
        const harga = selectedOption ? parseFloat(selectedOption.getAttribute("data-harga") || "0") : 0;
        const berat = parseFloat(beratInput.value || "0");

        if (harga > 0 && berat > 0) {
            const total = Math.round(harga * berat);
            estimasiOutput.value = "Rp " + total.toLocaleString("id-ID");
        } else {
            estimasiOutput.value = "Rp 0";
        }
    }

    if (layananSelect && beratInput) {
        layananSelect.addEventListener("change", updateEstimasi);
        beratInput.addEventListener("input", updateEstimasi);
        updateEstimasi();
    }

    if (transaksiForm) {
        transaksiForm.addEventListener("submit", function (e) {
            const berat = parseFloat(beratInput ? beratInput.value : "0");
            if (isNaN(berat) || berat <= 0) {
                e.preventDefault();
                alert("Berat cucian harus lebih dari 0 kg.");
                return;
            }
            if (tglMasuk && tglSelesai && tglSelesai.value < tglMasuk.value) {
                e.preventDefault();
                alert("Tanggal selesai tidak boleh lebih awal dari tanggal masuk.");
            }
        });
    }

    document.querySelectorAll("[data-confirm]").forEach(function (el) {
        el.addEventListener("click", function (e) {
            if (!confirm(el.getAttribute("data-confirm"))) {
                e.preventDefault();
            }
        });
    });
});

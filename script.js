document.querySelectorAll(".hapus").forEach(function (tautan) {
    tautan.addEventListener("click", function (event) {
        if (!confirm("Yakin ingin menghapus data peserta ini?")) {
            event.preventDefault();
        }
    });
});

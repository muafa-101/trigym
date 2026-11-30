<script>
    const copyrightMode = [
        "Tempat latihan yang lengkap, bersih, dan nyaman. Alat modern, pelatih berpengalaman, dan jadwal kelas yang fleksibel untuk semua level.",
        "Liat paket dan join sekarang!"
    ];
    let copyrightFlag = 0;
    const copyrightDom = document.getElementById("copyright");

    if (copyrightDom) {
        setInterval(() => {
            copyrightFlag = copyrightFlag === 0 ? 1 : 0;
            copyrightDom.textContent = copyrightMode[copyrightFlag];
        }, 3000);
    }
</script>
<?php /**PATH D:\ADIT\MAK AKU KULIAH\SMT 5\pemweb\MATERI\trigym\resources\views/partials/scripts/home.blade.php ENDPATH**/ ?>
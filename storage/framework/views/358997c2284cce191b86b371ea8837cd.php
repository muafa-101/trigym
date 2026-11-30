<?php $__env->startSection('content'); ?>
<main class="max-w-[1072px] mx-4 min-[1120px]:mx-auto mt-8 mb-16 px-6 min-[901px]:px-9 pb-10 bg-[#F1F1F1] rounded-[20px] border-[2px] border-blue-300">

    <!-- Hero -->
    <section id="hero" class="flex flex-col min-[901px]:flex-row items-center gap-6 min-[901px]:gap-[28px] pt-[28px] pb-[40px]">
        <img src="<?php echo e(asset('assets/logo.png')); ?>" alt="TriGym" class="w-[310px] max-w-full h-auto shrink-0">
        <div class="hero-copy">
            <p id="copyright" class="max-w-[60ch] text-black text-[1.08rem] leading-[2.1] mb-1">
                Tempat latihan yang lengkap, bersih, dan nyaman. Alat modern, pelatih berpengalaman, dan jadwal kelas yang fleksibel untuk semua level.
            </p>
            <a href="#paket" class="font-display inline-block px-[24px] py-[8px] bg-black text-white text-[1.15rem] rounded-full transition-all duration-200 hover:bg-[#C42B6F] hover:-translate-y-0.5 focus-visible:outline-3 focus-visible:outline-[#C42B6F] focus-visible:outline-offset-3">
                Lihat Paket
            </a>
        </div>
    </section>

    <!-- Fasilitas -->
    <section id="fasilitas" class="grid grid-cols-1 min-[901px]:grid-cols-3 gap-[30px] min-[901px]:gap-[50px] border-t-[10px] border-[#C42B6F] mt-14 pt-2 pb-8 px-0">
        <h2 class="font-display col-span-full text-[2.6rem] leading-tight text-[#C42B6F] mt-3 mb-2">Fasilitas Kami</h2>

        <div class="bg-[#0090BE] rounded-[20px] transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_16px_30px_rgba(0,0,0,0.3)] px-[19px] py-[22px] min-h-[400px] min-[901px]:min-h-[400px]">
            <h3 class="font-display text-[2rem] leading-tight text-white mb-4 text-center">Peralatan Modern</h3>
            <p class="text-white text-base leading-[2.1]">Lebih dari 60 unit alat kardio dan beban dari merek terpercaya, dirawat rutin setiap minggu. Semua dilengkapi panduan pemakaian singkat di setiap unit.</p>
        </div>

        <div class="bg-[#0090BE] rounded-[20px] transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_16px_30px_rgba(0,0,0,0.3)] px-[19px] py-[22px] min-h-[400px]">
            <h3 class="font-display text-[2rem] leading-tight text-white mb-4 text-center">Personal Trainer</h3>
            <p class="text-white text-base leading-[2.1]">Pelatih bersertifikat yang menyusun program sesuai kondisi dan target kamu, dari menurunkan berat badan sampai menambah massa otot. Sesi pertama gratis untuk semua anggota baru.</p>
        </div>

        <div class="bg-[#0090BE] rounded-[20px] transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_16px_30px_rgba(0,0,0,0.3)] px-[19px] py-[22px] min-h-[400px]">
            <h3 class="font-display text-[2rem] leading-tight text-white mb-4 text-center">Area Luas &amp; Nyaman</h3>
            <p class="text-white text-base leading-[2.1]">Ruang latihan 800&nbsp;m² dengan pendingin udara, loker, dan kamar bilas air panas. Buka setiap hari pukul 06.00–22.00.</p>
        </div>
    </section>

    <!-- Kelas -->
    <section id="kelas" class="border-t-[10px] border-[#C42B6F] mt-14 pt-2 pb-8">
        <h2 class="font-display text-[2.6rem] leading-tight text-[#C42B6F] mt-3 mb-3">Pilihan Kelas</h2>
        <div class="grid grid-cols-1 min-[701px]:grid-cols-2 gap-x-[46px] gap-y-[22px] items-start">

            <details class="group bg-[#5CB300] rounded-[16px] overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_rgba(0,0,0,0.3)]">
                <summary class="font-display list-none cursor-pointer px-6 py-[10px] text-[2rem] leading-tight text-white text-center focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                    Yoga &amp; Pilates
                </summary>
                <p class="px-[16px] pt-[12px] pb-[18px] bg-[#A3DE68] text-white text-[0.95rem] leading-[2.1]">
                    Latihan fokus pernapasan dan fleksibilitas, cocok untuk meredakan stres sekaligus memperkuat otot inti.
                </p>
            </details>

            <details class="group bg-[#5CB300] rounded-[16px] overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_rgba(0,0,0,0.3)]">
                <summary class="font-display list-none cursor-pointer px-6 py-[10px] text-[2rem] leading-tight text-white text-center focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                    Weight Training
                </summary>
                <p class="px-[16px] pt-[12px] pb-[18px] bg-[#A3DE68] text-white text-[0.95rem] leading-[2.1]">
                    Program angkat beban terstruktur untuk membangun massa otot dan kekuatan secara bertahap.
                </p>
            </details>

            <details class="group bg-[#5CB300] rounded-[16px] overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_rgba(0,0,0,0.3)]">
                <summary class="font-display list-none cursor-pointer px-6 py-[10px] text-[2rem] leading-tight text-white text-center focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                    Cardio &amp; HIIT
                </summary>
                <p class="px-[16px] pt-[12px] pb-[18px] bg-[#A3DE68] text-white text-[0.95rem] leading-[2.1]">
                    Sesi interval intensitas tinggi yang membakar kalori maksimal dalam waktu singkat.
                </p>
            </details>

            <details class="group bg-[#5CB300] rounded-[16px] overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_rgba(0,0,0,0.3)]">
                <summary class="font-display list-none cursor-pointer px-6 py-[10px] text-[2rem] leading-tight text-white text-center focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                    Zumba
                </summary>
                <p class="px-[16px] pt-[12px] pb-[18px] bg-[#A3DE68] text-white text-[0.95rem] leading-[2.1]">
                    Kelas dansa berenergi diiringi musik, cara seru membakar kalori tanpa terasa seperti olahraga.
                </p>
            </details>

        </div>
    </section>

    <!-- Membership -->
    <section id="paket" class="grid grid-cols-1 min-[901px]:grid-cols-2 gap-[40px] border-t-[10px] border-[#C42B6F] mt-14 pt-2">
        <h2 class="font-display col-span-full text-[2.6rem] leading-tight text-[#C42B6F] mt-3 mb-1">Paket Membership</h2>

        <div class="flex flex-col items-start gap-1 bg-[#FF7070] rounded-[20px] transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_16px_30px_rgba(0,0,0,0.3)] px-[30px] py-[24px] min-h-[400px] text-white">
            <h3 class="font-display text-[3rem] leading-tight">Paket Bulanan</h3>
            <p class="text-base leading-[2.1]">Rp250.000/bulan.<br>Akses penuh ke semua alat dan kelas grup, fleksibel tanpa kontrak jangka panjang.</p>
            <a id="paket-1" href="<?php echo e(route('register', ['paket' => 1])); ?>" class="font-display mt-auto inline-block px-[28px] py-[10px] text-[1.1rem] uppercase text-[#FF7070] bg-white border-2 border-white rounded-full cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:bg-transparent hover:text-white focus-visible:outline-3 focus-visible:outline-[#C42B6F] focus-visible:outline-offset-3">
                Pilih Paket
            </a>
        </div>

        <div class="flex flex-col items-start gap-1 bg-[#FF7070] rounded-[20px] transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_16px_30px_rgba(0,0,0,0.3)] px-[30px] py-[24px] min-h-[400px] text-white">
            <h3 class="font-display text-[3rem] leading-tight">Paket Tahunan</h3>
            <p class="text-base leading-[2.1]">Rp2.400.000/tahun (hemat 2 bulan).<br>Semua benefit paket bulanan, plus 1x sesi konsultasi personal trainer gratis tiap bulan.</p>
            <a id="paket-2" href="<?php echo e(route('register', ['paket' => 2])); ?>" class="font-display mt-auto inline-block px-[28px] py-[10px] text-[1.1rem] uppercase text-[#FF7070] bg-white border-2 border-white rounded-full cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:bg-transparent hover:text-white focus-visible:outline-3 focus-visible:outline-[#C42B6F] focus-visible:outline-offset-3">
                Pilih Paket
            </a>
        </div>
    </section>

</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\ADIT\MAK AKU KULIAH\SMT 5\pemweb\MATERI\trigym\resources\views/home/index.blade.php ENDPATH**/ ?>
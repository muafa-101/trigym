@extends('layouts.main')

@section('content')
<main class="max-w-[1072px] mx-4 min-[1120px]:mx-auto mt-8 mb-16 px-6 min-[901px]:px-9 pb-10 bg-[#F1F1F1] rounded-[20px] border-[2px] border-blue-300">

    <!-- Hero -->
    <section id="hero" aria-labelledby="hero-heading" class="flex flex-col min-[901px]:flex-row items-center gap-6 min-[901px]:gap-[28px] pt-[28px] pb-[40px]">
        <picture class="shrink-0">
            <source srcset="{{ asset('assets/logo.webp') }}" type="image/webp">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo TriGym - Pusat Kebugaran dan Fitness" width="310" height="219" fetchpriority="high" decoding="async" class="w-[310px] max-w-full h-auto shrink-0">
        </picture>
        <div class="hero-copy">
            <h1 id="hero-heading" class="font-display text-[2.2rem] min-[901px]:text-[2.8rem] leading-tight text-[#C42B6F] mb-2">Solusi Kebugaran Lengkap di TriGym</h1>
            <p id="copyright" class="max-w-[60ch] text-black text-[1.08rem] leading-[2.1] mb-2">
                Tempat latihan yang lengkap, bersih, dan nyaman. Alat modern, pelatih berpengalaman, dan jadwal kelas yang fleksibel untuk semua level.
            </p>
            <a href="#paket" class="font-display inline-block px-[24px] py-[8px] bg-black text-white text-[1.15rem] rounded-full transition-all duration-200 hover:bg-[#C42B6F] hover:-translate-y-0.5 focus-visible:outline-3 focus-visible:outline-[#C42B6F] focus-visible:outline-offset-3">
                Lihat Paket
            </a>
        </div>
    </section>

    <!-- Fasilitas -->
    <section id="fasilitas" aria-labelledby="heading-fasilitas" class="grid grid-cols-1 min-[901px]:grid-cols-3 gap-[30px] min-[901px]:gap-[50px] border-t-[10px] border-[#C42B6F] mt-14 pt-2 pb-8 px-0">
        <h2 id="heading-fasilitas" class="font-display col-span-full text-[2.6rem] leading-tight text-[#C42B6F] mt-3 mb-2">Fasilitas Kami</h2>

        @foreach ($facilities as $facility)
            <article class="bg-[#0090BE] rounded-[20px] transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_16px_30px_rgba(0,0,0,0.3)] px-[19px] py-[22px] min-h-[400px]">
                <h3 class="font-display text-[2rem] leading-tight text-white mb-4 text-center">{{ $facility->title }}</h3>
                <p class="text-white text-base leading-[2.1]">{{ $facility->description }}</p>
            </article>
        @endforeach
    </section>

    <!-- Kelas -->
    <section id="kelas" aria-labelledby="heading-kelas" class="border-t-[10px] border-[#C42B6F] mt-14 pt-2 pb-8">
        <h2 id="heading-kelas" class="font-display text-[2.6rem] leading-tight text-[#C42B6F] mt-3 mb-3">Pilihan Kelas</h2>
        <div class="grid grid-cols-1 min-[701px]:grid-cols-2 gap-x-[46px] gap-y-[22px] items-start">

            @foreach ($classes as $class)
                <details class="group bg-[#5CB300] rounded-[16px] overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_rgba(0,0,0,0.3)]">
                    <summary class="font-display list-none cursor-pointer px-6 py-[10px] text-[2rem] leading-tight text-white text-center focus-visible:outline-3 focus-visible:outline-[#C42B6F]">
                        {{ $class->name }}
                    </summary>
                    <p class="px-[16px] pt-[12px] pb-[18px] bg-[#A3DE68] text-white text-[0.95rem] leading-[2.1]">
                        {{ $class->description }}
                    </p>
                </details>
            @endforeach

        </div>
    </section>

    <!-- Membership -->
    <section id="paket" aria-labelledby="heading-paket" class="grid grid-cols-1 min-[901px]:grid-cols-2 gap-[40px] border-t-[10px] border-[#C42B6F] mt-14 pt-2">
        <h2 id="heading-paket" class="font-display col-span-full text-[2.6rem] leading-tight text-[#C42B6F] mt-3 mb-1">Paket Membership</h2>

        @foreach ($packages as $package)
            <article class="flex flex-col items-start gap-1 bg-[#FF7070] rounded-[20px] transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_16px_30px_rgba(0,0,0,0.3)] px-[30px] py-[24px] min-h-[400px] text-white">
                <h3 class="font-display text-[3rem] leading-tight">{{ $package->name }}</h3>
                <p class="text-base leading-[2.1]">{{ $package->priceLabel() }}<br>{{ $package->description }}</p>
                <a href="{{ route('register', ['paket' => $package->id]) }}" class="font-display mt-auto inline-block px-[28px] py-[10px] text-[1.1rem] uppercase text-[#FF7070] bg-white border-2 border-white rounded-full cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:bg-transparent hover:text-white focus-visible:outline-3 focus-visible:outline-[#C42B6F] focus-visible:outline-offset-3">
                    Pilih Paket
                </a>
            </article>
        @endforeach
    </section>

</main>
@endsection

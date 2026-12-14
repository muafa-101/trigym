<header class="sticky top-0 z-50 flex h-[52px] items-center justify-between bg-[#006A8B] px-5">
    <a href="{{ route('home.index') }}" class="inline-block shrink-0" aria-label="Beranda TriGym">
        <picture>
            <source srcset="{{ asset('assets/logo.webp') }}" type="image/webp">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo TriGym" width="48" height="34" decoding="async" class="h-[34px] w-auto">
        </picture>
    </a>
    <a href="{{ route('home.index') }}" class="font-display rounded-full border-2 border-white px-5 py-[5px] text-[0.95rem] text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-white hover:text-[#006A8B] focus-visible:outline-3 focus-visible:outline-[#C42B6F]">&larr; Beranda</a>
</header>

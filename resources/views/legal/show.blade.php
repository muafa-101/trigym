@extends('layouts.main')

@section('content')
<main class="mx-4 my-10 flex-1 min-[960px]:mx-auto w-full max-w-[880px] rounded-[20px] border-2 border-blue-300 bg-[#F1F1F1] p-6 min-[901px]:p-10">
    <article aria-labelledby="legal-heading">
        <h1 id="legal-heading" class="font-display text-[2.2rem] leading-tight text-[#C42B6F] mb-3">{{ $heading }}</h1>
        <p class="text-sm text-slate-600 mb-6">{{ $intro }}</p>

        <div class="space-y-5">
            @foreach ($sections as $section)
                <section class="rounded-[16px] border-2 border-white bg-white p-5">
                    <h2 class="font-display text-[1.35rem] text-[#006A8B] mb-2">{{ $section['title'] }}</h2>
                    <p class="text-slate-700 leading-relaxed">{{ $section['body'] }}</p>
                </section>
            @endforeach
        </div>
    </article>
</main>
@endsection

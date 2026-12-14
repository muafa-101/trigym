@php
    $photoUrl = $user->photoUrl();
    $size = $size ?? 112;
    $iconSize = (int) round($size * 0.55);
@endphp

@if ($photoUrl)
    <img
        src="{{ $photoUrl }}"
        alt="Foto profil {{ $user->name }}"
        width="{{ $size }}"
        height="{{ $size }}"
        loading="lazy"
        decoding="async"
        style="width: {{ $size }}px; height: {{ $size }}px; border: 3px solid #ffffff; background-color: #006A8B;"
        class="rounded-full object-cover shrink-0"
    >
@else
    <div
        style="width: {{ $size }}px; height: {{ $size }}px; border: 3px solid #ffffff; background-color: #006A8B;"
        class="rounded-full flex items-center justify-center text-white shrink-0"
        aria-label="Foto profil default"
    >
        <svg style="width: {{ $iconSize }}px; height: {{ $iconSize }}px;" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
        </svg>
    </div>
@endif

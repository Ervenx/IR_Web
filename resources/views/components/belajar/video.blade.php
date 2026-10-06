{{--
    Pemutar video topik (Figma 87-28, 77-265, 87-29, 77-267).
    Sumber: mp4 (public/...), youtube (ID; iframe youtube-nocookie baru dimuat setelah tombol play diklik),
    atau keduanya null -> placeholder "Video segera hadir".
--}}
@props(['video', 'slug'])

@php
    $thumbnail = $video['thumbnail'] ? asset($video['thumbnail']) : null;
@endphp

<div>
    <div class="relative aspect-[692/510] overflow-hidden bg-secondary-normal">
        @if ($video['mp4'])
            <video controls preload="none" class="size-full bg-black object-contain" @if ($thumbnail) poster="{{ $thumbnail }}" @endif
                   aria-label="Video: {{ $video['title'] }}">
                <source src="{{ asset($video['mp4']) }}" type="video/mp4">
            </video>
        @elseif ($video['youtube'])
            <div x-data="{ playing: false }" class="size-full">
                <button type="button" x-show="! playing" @click="playing = true" class="group relative size-full">
                    @if ($thumbnail)
                        <img src="{{ $thumbnail }}" alt="" width="692" height="510" loading="lazy" class="size-full object-cover opacity-70">
                    @endif
                    <span class="absolute inset-0 bg-black/50" aria-hidden="true"></span>
                    <span class="absolute inset-0 flex items-center justify-center text-neutral-normal transition-transform group-hover:scale-110">
                        <svg class="size-[70px]" viewBox="0 0 70 70" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5833 8.75L55.4167 35L14.5833 61.25V8.75Z"/></svg>
                        <span class="sr-only">Putar video: {{ $video['title'] }}</span>
                    </span>
                </button>
                <template x-if="playing">
                    <iframe src="https://www.youtube-nocookie.com/embed/{{ rawurlencode($video['youtube']) }}?autoplay=1&rel=0" title="{{ $video['title'] }}"
                            class="size-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </template>
            </div>
        @else
            {{-- Placeholder sampai video motion selesai. --}}
            @if ($thumbnail)
                <img src="{{ $thumbnail }}" alt="" width="692" height="510" loading="lazy" class="absolute inset-0 size-full object-cover opacity-70">
            @else
                <div class="absolute inset-0 bg-[linear-gradient(135deg,var(--color-secondary-normal),var(--color-primary-dark))]" aria-hidden="true"></div>
            @endif
            <div class="absolute inset-0 bg-black/50" aria-hidden="true"></div>
            {{-- Play di tengah (seperti desain), label di bawah supaya judul pada thumbnail tidak tertutup. --}}
            <div class="absolute inset-0 flex items-center justify-center text-neutral-normal">
                <svg class="size-12 opacity-80 sm:size-[70px]" viewBox="0 0 70 70" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5833 8.75L55.4167 35L14.5833 61.25V8.75Z"/></svg>
            </div>
            <p class="absolute inset-x-0 bottom-4 mx-auto w-fit rounded-[5px] bg-secondary-normal/90 px-4 py-2 font-heading text-base font-medium text-neutral-normal sm:bottom-6 xl:text-nav">Video segera hadir</p>
        @endif
    </div>

    <div class="border border-accent-normal bg-neutral-normal p-5 xl:min-h-[170px] xl:p-9">
        <h3 class="font-heading text-xl leading-[1.2] font-bold text-accent-dark xl:text-button">{{ $video['title'] }}</h3>
        <p class="mt-3 font-heading text-base leading-[1.2] font-medium xl:mt-5 xl:text-nav">{{ $video['description'] }}</p>
    </div>
</div>

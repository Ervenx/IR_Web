{{--
    Gambar dashboard "Sebaran Analisis ..." + penjelasan singkat, sama di setiap topik Belajar.
    Konten di config/belajar.php kunci `dashboard`. Gambar bisa diklik untuk dibuka ukuran penuh.
--}}
@props(['dashboard'])

@php
    $image = asset($dashboard['image']);
@endphp

<div class="mt-8 border border-accent-normal bg-neutral-normal p-5 xl:mt-9 xl:p-9">
    <h3 class="font-heading text-xl leading-[1.2] font-bold text-secondary-normal xl:text-button">{{ $dashboard['title'] }}</h3>

    <a href="{{ $image }}" target="_blank" rel="noopener"
       class="group mt-5 block border border-secondary-light-active bg-secondary-light xl:mt-7">
        <img src="{{ $image }}" alt="{{ $dashboard['alt'] }}" width="{{ $dashboard['width'] }}" height="{{ $dashboard['height'] }}"
             loading="lazy" class="h-auto w-full">
        <span class="flex items-center justify-end gap-1.5 border-t border-secondary-light-active bg-neutral-normal px-3 py-2 font-heading text-sm text-primary-normal-hover group-hover:underline">
            Buka gambar ukuran penuh
            <x-icon name="external-link" class="size-4" />
            <span class="sr-only">(tab baru)</span>
        </span>
    </a>

    <div class="mt-5 space-y-3 font-heading text-base leading-[1.4] xl:mt-7 xl:text-nav">
        @foreach ($dashboard['description'] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>
</div>

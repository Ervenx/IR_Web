@php($hero = config('home.hero'))

<section id="hero" aria-labelledby="hero-judul" class="relative isolate overflow-hidden">
    {{-- Gambar latar dimuat duluan (LCP), bukan lazy. --}}
    <img src="{{ asset($hero['image']) }}" alt="" width="1536" height="1024" fetchpriority="high" decoding="async"
         class="absolute inset-0 -z-10 size-full object-cover">

    <div class="mx-auto flex w-full max-w-[1200px] flex-col items-center px-4 pt-16 pb-20 text-center sm:px-6 xl:min-h-[924px] xl:px-0 xl:pt-[149px] xl:pb-[160px]">
        <x-section-badge class="xl:px-[42px]">{{ $hero['badge'] }}</x-section-badge>

        <h1 id="hero-judul" class="mt-8 font-heading text-[34px] leading-[1.2] font-medium text-secondary-normal sm:text-[40px] xl:mt-10 xl:text-judul">
            {{ $hero['title']['before'] }} <span class="text-primary-normal">{{ $hero['title']['highlight'] }}</span>
            <br class="hidden sm:block">
            {{ $hero['title']['after'] }}
        </h1>

        <p class="mt-6 max-w-[798px] font-heading text-base leading-[1.2] xl:mt-10 xl:text-nav">{{ $hero['description'] }}</p>

        <div class="mt-8 flex flex-wrap justify-center gap-4 xl:mt-10 xl:gap-[50px]">
            <a href="#kontak" class="inline-flex h-[50px] items-center justify-center border-2 border-secondary-normal bg-primary-normal-hover px-5 font-body text-caption font-medium text-neutral-normal transition-colors hover:bg-primary-normal-active focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-dark active:bg-primary-normal-active">
                Contact Us
            </a>
            <a href="#program" class="inline-flex h-[50px] items-center justify-center border-2 border-secondary-normal bg-neutral-normal/70 px-5 font-body text-caption font-medium text-secondary-normal transition-colors hover:bg-primary-light-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-dark">
                See Our Programs
            </a>
        </div>

        <ul class="mt-12 flex flex-wrap items-center justify-center gap-x-10 gap-y-6 sm:gap-x-16 xl:mt-10 xl:gap-x-[120px]" aria-label="Institusi">
            @foreach ($hero['partners'] as $partner)
                <li>
                    <img src="{{ asset($partner['image']) }}" alt="{{ $partner['name'] }}" width="{{ $partner['width'] }}" height="{{ $partner['height'] }}"
                         loading="lazy" class="h-auto w-auto" style="max-height: {{ $partner['height'] }}px; max-width: min({{ $partner['width'] }}px, 36vw)">
                </li>
            @endforeach
        </ul>
    </div>
</section>

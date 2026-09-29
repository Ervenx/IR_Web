@php($tools = config('home.tools'))

<section id="tools" aria-labelledby="tools-judul" class="scroll-mt-4 pt-20 xl:pt-40">
    <div class="mx-auto w-full max-w-[1200px] sm:px-6 xl:px-0">
        {{-- Gradasi dari Figma (77-166): 113.27deg #4FB8D4 -> #1D5069 (bukan token). --}}
        <div class="bg-[linear-gradient(113.27deg,#4FB8D4_0.29%,#1D5069_95.55%)] px-4 py-10 text-neutral-normal sm:px-9 sm:py-9">
            <x-section-badge>{{ $tools['badge'] }}</x-section-badge>
            <h2 id="tools-judul" class="mt-4 font-heading text-[30px] leading-[1.2] font-medium md:text-[40px] xl:mt-5 xl:text-judul">{{ $tools['title'] }}</h2>
            <p class="mt-4 max-w-[488px] font-heading text-base leading-[1.2] xl:mt-5 xl:text-nav">{{ $tools['description'] }}</p>

            <ul class="mt-8 grid gap-4 md:grid-cols-2 xl:mt-[60px] xl:grid-cols-3 xl:gap-x-[66px] xl:gap-y-[30px]">
                @foreach ($tools['items'] as $tool)
                    <li class="flex h-[100px] items-center gap-5 border border-neutral-normal/40 bg-neutral-normal/10 px-[25px] shadow-[0_4px_24px_rgba(6,20,29,0.15)] xl:gap-[21px]">
                        <span class="flex size-[50px] shrink-0 items-center justify-center bg-primary-light-active">
                            <img src="{{ asset($tool['logo']) }}" alt="{{ $tool['name'] }}" width="30" height="30" loading="lazy" class="size-[30px] rounded-[5px]">
                        </span>
                        <p class="min-w-0 font-heading text-lg leading-[1.2] xl:text-nav">
                            <span class="block font-bold">{{ $tool['name'] }}</span>
                            <span class="block">{{ $tool['tags'] }}</span>
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

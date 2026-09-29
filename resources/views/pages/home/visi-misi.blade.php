@php($vm = config('home.visi_misi'))

<section id="visi-misi" aria-labelledby="visi-misi-judul" class="scroll-mt-4 bg-accent-light-hover py-16 xl:pt-[70px] xl:pb-20">
    <div class="mx-auto w-full max-w-[1200px] px-4 sm:px-6 xl:px-0">
        <div class="flex flex-col items-center text-center">
            <x-section-badge>{{ $vm['badge'] }}</x-section-badge>
            <h2 id="visi-misi-judul" class="mt-4 font-heading text-[32px] leading-[1.2] font-medium text-primary-normal md:text-[40px] xl:mt-[30px] xl:text-judul">{{ $vm['title'] }}</h2>
        </div>

        {{-- Visi --}}
        <article class="mt-10 bg-secondary-normal p-6 text-neutral-normal xl:mt-[60px] xl:p-10">
            <span class="flex size-[50px] items-center justify-center bg-accent-dark-hover" aria-hidden="true">
                <x-icon name="target" class="size-[30px]" />
            </span>
            <h3 class="mt-5 font-heading text-[28px] leading-[1.2] font-bold xl:text-judul-card">Visi</h3>
            <p class="mt-5 font-heading text-base leading-[1.2] text-neutral-normal-hover sm:text-justify xl:text-button xl:font-normal">{{ $vm['visi'] }}</p>
        </article>

        {{-- Misi: chevron di desain dipakai sebagai tombol buka/tutup daftar. --}}
        <article x-data="{ open: true }" class="mt-6 border-2 border-secondary-normal bg-neutral-normal p-6 xl:mt-10 xl:p-10">
            <div class="flex items-start justify-between">
                <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-expanded="true" aria-controls="daftar-misi"
                        class="-m-1 mt-0.5 p-1 text-secondary-normal hover:text-primary-normal focus-visible:outline-2 focus-visible:outline-primary-normal">
                    <span class="sr-only" x-text="open ? 'Sembunyikan misi' : 'Tampilkan misi'">Sembunyikan misi</span>
                    <x-icon name="chevron-down" class="size-10 transition-transform" ::class="! open && '-rotate-90'" />
                </button>
                <span class="flex size-[50px] items-center justify-center bg-accent-light-active text-secondary-normal" aria-hidden="true">
                    <x-icon name="flag" class="size-[30px]" />
                </span>
            </div>
            <h3 class="mt-5 text-right font-heading text-[28px] leading-[1.2] font-bold xl:text-judul-card">Misi</h3>

            <ol id="daftar-misi" x-show="open" x-transition.opacity class="mt-5 divide-y-2 divide-primary-light-active">
                @foreach ($vm['misi'] as $misi)
                    <li class="flex gap-3 py-4 first:pt-0 last:pb-0 xl:gap-[13px]">
                        <span class="shrink-0 font-heading text-lg leading-[1.2] font-bold text-primary-normal xl:w-[29px] xl:text-button">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <p class="font-heading text-base leading-[1.2] sm:text-justify xl:text-button">{{ $misi }}</p>
                    </li>
                @endforeach
            </ol>
        </article>
    </div>
</section>
